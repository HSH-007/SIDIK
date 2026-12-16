<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class DualAuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function loginPegawai(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'identitas' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $identitas = trim($credentials['identitas']);

        $user = DB::table('users')
            ->where(function ($query) use ($identitas) {
                $query->where('email', $identitas);

                if (Schema::hasColumn('users', 'nip')) {
                    $query->orWhere('nip', $identitas);
                }

                if (Schema::hasColumn('users', 'username')) {
                    $query->orWhere('username', $identitas);
                }
            })
            ->first();

        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            throw ValidationException::withMessages([
                'identitas' => 'NIP, email, atau kata sandi kepegawaian tidak sesuai.',
            ]);
        }

        Auth::loginUsingId($user->id, $request->boolean('remember'));
        $request->session()->regenerate();

        return $this->redirectByRole($user);
    }

    public function loginGmailUmum(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'nama' => ['nullable', 'string', 'max:120'],
        ]);

        $email = Str::lower(trim($data['email']));

        if (! Str::endsWith($email, '@gmail.com')) {
            throw ValidationException::withMessages([
                'email' => 'Jalur peserta umum khusus menggunakan akun @gmail.com.',
            ]);
        }

        $user = DB::table('users')->where('email', $email)->first();

        if (! $user) {
            $insertData = [
                'name' => $data['nama'] ?? Str::headline(Str::before($email, '@')),
                'email' => $email,
                'password' => Hash::make(Str::random(32)),
                'created_at' => now(),
                'updated_at' => now(),
            ];

            if (Schema::hasColumn('users', 'role')) {
                $insertData['role'] = 'umum';
            }

            $userId = DB::table('users')->insertGetId($insertData);
            $user = DB::table('users')->where('id', $userId)->first();
        }

        Auth::loginUsingId($user->id, $request->boolean('remember'));
        $request->session()->regenerate();

        return redirect()
            ->route('kompetensi.katalog.index')
            ->with('success', 'Masuk sebagai Peserta Umum (' . $email . ').');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    private function redirectByRole(object $user): RedirectResponse
    {
        // Semua peran masuk ke dashboard masing-masing (dipilih DashboardController berdasar role)
        return redirect()->intended(route('dashboard'));
    }
}