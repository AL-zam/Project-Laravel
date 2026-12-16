<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterClientRequest;
use App\Services\Auth\ClientRegistrationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class RegisterClientController extends Controller
{
    public function show(): View
    {
        return view('public.auth.register');
    }

    public function store(
        RegisterClientRequest $request,
        ClientRegistrationService $registrationService
    ): RedirectResponse {
        $user = $registrationService->register($request->validated());

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()
            ->route('client.dashboard')
            ->with('success', 'Registrasi berhasil. Client dan akun Admin Client Anda siap digunakan.');
    }
}
