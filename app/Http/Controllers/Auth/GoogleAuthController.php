<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

/**
 * Login peserta umum dengan Google (OAuth 2.0, accounts.google.com).
 * Akun kepegawaian TIDAK dapat masuk lewat jalur ini (mencegah pengambilalihan akun berdasarkan email).
 */
class GoogleAuthController extends Controller
{
    private function gagal(string $pesan): RedirectResponse
    {
        return redirect()->route('login')->withErrors(['google' => $pesan]);
    }

    private function driver()
    {
        return Socialite::driver('google')->redirectUrl(route('auth.google.callback'));
    }

    public function redirect(): RedirectResponse
    {
        if (blank(config('services.google.client_id')) || blank(config('services.google.client_secret'))) {
            return $this->gagal('Login Google belum dikonfigurasi. Hubungi administrator.');
        }

        return $this->driver()->with(['prompt' => 'select_account'])->redirect();
    }

    public function callback(Request $request): RedirectResponse
    {
        if ($request->filled('error')) {
            return $this->gagal('Login Google dibatalkan.');
        }

        try {
            $g = $this->driver()->user();
        } catch (\Throwable $e) {
            report($e);

            return $this->gagal('Gagal masuk dengan Google. Silakan coba lagi.');
        }

        $email = Str::lower((string) $g->getEmail());
        $terverifikasi = filter_var(data_get($g->user, 'email_verified', data_get($g->user, 'verified_email', false)), FILTER_VALIDATE_BOOLEAN);

        if ($email === '' || ! $terverifikasi) {
            return $this->gagal('Email akun Google Anda belum terverifikasi.');
        }
        if (! Str::endsWith($email, '@gmail.com')) {
            return $this->gagal('Gunakan akun Gmail (@gmail.com). Pegawai masuk melalui Akun Kepegawaian.');
        }

        $user = User::where('google_id', $g->getId())->first() ?? User::where('email', $email)->first();

        if ($user && $user->role !== 'umum') {
            return $this->gagal('Email ini terdaftar sebagai akun kepegawaian. Masuklah melalui Akun Kepegawaian.');
        }
        if ($user && ! $user->is_active) {
            return $this->gagal('Akun Anda dinonaktifkan. Hubungi administrator.');
        }

        if (! $user) {
            $user = User::create([
                'name' => $g->getName() ?: Str::before($email, '@'),
                'email' => $email,
                'password' => Hash::make(Str::random(40)),
                'role' => 'umum',
                'google_id' => $g->getId(),
                'avatar' => $g->getAvatar(),
                'is_active' => true,
            ]);
        } else {
            $user->forceFill([
                'google_id' => $user->google_id ?: $g->getId(),
                'avatar' => $g->getAvatar() ?: $user->avatar,
                'name' => $user->name ?: $g->getName(),
            ])->save();
        }

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }
}
