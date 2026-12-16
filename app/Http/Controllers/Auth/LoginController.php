<?php

namespace App\Http\Controllers\Auth;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function show(): View
    {
        return view('public.auth.login');
    }

    public function store(LoginRequest $request): RedirectResponse
    {
        $credentials = $request->validated();

        $user = User::query()
            ->with('client')
            ->where('email', $credentials['email'])
            ->first();

        // Pesan gagal sengaja seragam agar tidak membocorkan email terdaftar atau status akun.
        if (! $this->canAuthenticate($user, $credentials['password'])) {
            return back()
                ->withErrors(['email' => 'Email atau kata sandi tidak valid, atau akun sedang tidak aktif.'])
                ->onlyInput('email');
        }

        Auth::login($user);
        $request->session()->regenerate();

        $targetRoute = $user->role === UserRole::PLATFORM_ADMIN->value
            ? route('platform.dashboard')
            : route('client.dashboard');

        return redirect()->intended($targetRoute);
    }

    private function canAuthenticate(?User $user, string $password): bool
    {
        if (! $user || ! Hash::check($password, $user->password)) {
            return false;
        }

        if ($user->status !== 'Aktif') {
            return false;
        }

        if ($user->role === UserRole::PLATFORM_ADMIN->value) {
            return $user->client_id === null;
        }

        if ($user->role === UserRole::ADMIN_CLIENT->value) {
            return $user->client !== null && $user->client->status === 'Aktif';
        }

        return false;
    }
}
