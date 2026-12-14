<?php

namespace App\Http\Controllers;

use Laravel\Socialite\Facades\Socialite;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use App\Models\User;

class GoogleAuthController extends Controller
{
    // Mengarahkan pengguna ke halaman login Google.
    public function redirect(): RedirectResponse
    {
        return Socialite::driver('google')->redirect();
    }

    // Menerima callback dari Google setelah login.
    public function callback()
    {
        try {
            $google = Socialite::driver('google')->user();
        } catch (\Throwable $e) {
            return redirect()->route('login')
                ->withErrors(['email' => 'Login Google gagal.']);
        }

        $user = User::where('google_id', $google->getId())
            ->orWhere('email', $google->getEmail())
            ->first();

        if ($user) {
            $user->update([
                'google_id' => $google->getId(),
                'avatar' => $google->getAvatar(),
            ]);
        } else {
            $user = User::create([
                'name' => $google->getName(),
                'email' => $google->getEmail(),
                'google_id' => $google->getId(),
                'avatar' => $google->getAvatar(),
                'password' => Str::random(32),
            ]);
            $user->assignRole('warga');
        }

        Auth::login($user, true);

        return $this->redirectSetelahLogin();
    }

    private function redirectSetelahLogin()
    {
        $user = Auth::user();

        if (! $user instanceof User) {
            return redirect()->route('login');
        }

        $default = $user->hasAnyRole(['admin', 'staff'])
            ? route('admin.dashboard')
            : route('akun');

        return redirect()->intended($default);
    }
}
