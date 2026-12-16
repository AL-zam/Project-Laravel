<?php

namespace App\Http\Middleware;

use App\Support\ClientContext;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetClientContext
{
    public function __construct(
        private ClientContext $context
    ) {}

    public function handle(
        Request $request,
        Closure $next,
        ?ClientContext $context = null
    ): Response {
        $context ??= $this->context;
        $context->setUser($request->user());

        try {
            return $next($request);
        } finally {
            $context->clear();
        }
    }
}
