<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('auth.login');
    }

    /**
     * Login ASN, Admin OPD, Superadmin, dan Kepala OPD menggunakan NIP
     */
    public function loginNip(Request $request)
    {
        $credentials = $request->validate([
            'nip'      => ['required', 'digits:18'],
            'password' => ['required', 'string'],
        ], [
            'nip.required'      => 'NIP wajib diisi.',
            'nip.digits'        => 'NIP harus terdiri dari 18 digit angka.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $user = User::where('nip', $credentials['nip'])->first();

        if (!$user || !Hash::check($credentials['password'], $user->password)) {
            return back()
                ->withInput($request->only('nip'))
                ->with('error', 'NIP atau password tidak sesuai.');
        }

        if (!$user->is_active) {
            return back()
                ->withInput($request->only('nip'))
                ->with('error', 'Akun Anda tidak aktif. Silakan hubungi BKPSDM.');
        }

        if ($user->role === 'umum') {
            return back()
                ->withInput($request->only('nip'))
                ->with('error', 'Akun Pengguna Umum silakan masuk menggunakan tombol Google.');
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        return $this->redirectByRole($user->role);
    }

    /**
     * Redirect ke halaman autentikasi Google
     */
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    /**
     * Callback dari Google OAuth untuk Pengguna Umum
     */
    public function handleGoogleCallback(Request $request)
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (\Throwable $e) {
            return redirect()->route('login')
                ->with('error', 'Gagal autentikasi dengan Google. Silakan coba lagi.');
        }

        $user = User::where('google_id', $googleUser->getId())
            ->orWhere('email', $googleUser->getEmail())
            ->first();

        if ($user) {
            // Cegah akun ASN/Pejabat yang sudah terdaftar berubah menjadi role 'umum'
            if ($user->role !== 'umum') {
                return redirect()->route('login')
                    ->with('error', 'Email ini terdaftar pada akun ASN/Pejabat. Silakan login menggunakan NIP.');
            }

            $user->update([
                'google_id' => $googleUser->getId(),
                'avatar'    => $googleUser->getAvatar() ?? $user->avatar,
            ]);
        } else {
            $user = User::create([
                'name'      => $googleUser->getName() ?? 'Pengguna Umum',
                'email'     => $googleUser->getEmail(),
                'google_id' => $googleUser->getId(),
                'avatar'    => $googleUser->getAvatar(),
                'password'  => Hash::make(Str::random(32)),
                'role'      => 'umum',
                'is_active' => true,
            ]);
        }

        if (!$user->is_active) {
            return redirect()->route('login')
                ->with('error', 'Akun Anda sedang dinonaktifkan.');
        }

        Auth::login($user, true);
        $request->session()->regenerate();

        return $this->redirectByRole($user->role);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda telah keluar dari sistem.');
    }

    protected function redirectByRole(string $role)
    {
        return match ($role) {
            'superadmin' => redirect()->route('dashboard.superadmin'),
            'admin_opd'  => redirect()->route('dashboard.admin-opd'),
            'kepala_opd' => redirect()->route('dashboard.kepala-opd'),
            'umum'       => redirect()->route('dashboard.umum'),
            default      => redirect()->route('dashboard.asn'),
        };
    }
}