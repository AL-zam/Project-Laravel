<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureClientIsActive
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user || $user->client_id === null) {
            abort(403, 'Akses khusus Admin Client.');
        }

        $client = $user->client;

        if (!$client || $client->status !== 'Aktif') {
            auth()->logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()
                ->route('public.login')
                ->withErrors([
                    'email' => 'Client tidak aktif.',
                ]);
        }

        app(\App\Support\ClientContext::class)->setClient($client);

        return $next($request);
    }
}