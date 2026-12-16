<?php

namespace Tests\Unit;

use App\Http\Middleware\SetClientContext;
use App\Models\Client;
use App\Models\User;
use App\Support\ClientContext;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Tests\TestCase;

class SetClientContextTest extends TestCase
{
    public function test_context_is_set_during_request_and_cleared_afterward(): void
    {
        $client = new Client();
        $client->id = 1;

        $user = new User();
        $user->client_id = 1;
        $user->setRelation('client', $client);

        $request = Request::create('/test', 'GET');
        $request->setUserResolver(fn () => $user);

        $context = new ClientContext();
        $middleware = new SetClientContext($context);

        $response = $middleware->handle(
            $request,
            function () use ($context) {
                $this->assertSame(1, $context->clientId());

                return new Response('OK');
            },
            $context
        );

        $this->assertSame('OK', $response->getContent());
        $this->assertNull($context->client());
        $this->assertNull($context->user());
    }

    public function test_context_is_cleared_when_request_throws_exception(): void
    {
        $client = new Client();
        $client->id = 1;

        $user = new User();
        $user->client_id = 1;
        $user->setRelation('client', $client);

        $request = Request::create('/test', 'GET');
        $request->setUserResolver(fn () => $user);

        $context = new ClientContext();
        $middleware = new SetClientContext($context);
        $exceptionThrown = false;

        try {
            $middleware->handle(
                $request,
                function () {
                    throw new \RuntimeException('Test exception');
                },
                $context
            );
        } catch (\RuntimeException $exception) {
            $exceptionThrown = true;
        }

        $this->assertTrue($exceptionThrown);
        $this->assertNull($context->client());
        $this->assertNull($context->user());
    }
}
