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
        return view('auth.login', [
            'modeDev' => $this->modeDev(),
            'umumDemo' => $this->modeDev() ? \App\Models\User::where('role', 'umum')->orderBy('name')->limit(10)->get(['name', 'email']) : collect(),
        ]);
    }

    private function modeDev(): bool
    {
        return app()->environment('local') && config('app.debug');
    }

    /** Hanya lingkungan lokal: masuk cepat sebagai peserta umum demo (tanpa kredensial Google). */
    public function devLogin(Request $request): RedirectResponse
    {
        abort_unless($this->modeDev(), 404);

        $user = \App\Models\User::where('role', 'umum')->where('email', (string) $request->input('email'))->firstOrFail();
        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('dashboard');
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