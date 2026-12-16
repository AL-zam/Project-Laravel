<?php

namespace App\Http\Middleware;

use App\Support\ClientContext;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetClientContext
{
    public function handle(
        Request $request,
        Closure $next,
        ?ClientContext $context = null
    ): Response {
        // Fallback ke container saat dijalankan dari pipeline HTTP Laravel,
        // sambil tetap kompatibel dengan unit test yang mengoper $context secara langsung.
        $context ??= app(ClientContext::class);
        $context->setUser($request->user());

        try {
            return $next($request);
        } finally {
            $context->clear();
        }
    }
}
