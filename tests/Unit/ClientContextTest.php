<?php

namespace Tests\Unit;

use App\Models\Client;
use App\Models\User;
use App\Support\ClientContext;
use Tests\TestCase;

class ClientContextTest extends TestCase
{
    public function test_set_client_and_clear_context(): void
    {
        $context = new ClientContext();

        $client = new Client();
        $client->id = 1;

        $context->setClient($client);

        $this->assertSame(1, $context->clientId());
        $this->assertTrue($context->hasClient());

        $context->clear();

        $this->assertNull($context->client());
        $this->assertNull($context->clientId());
        $this->assertFalse($context->hasClient());
        $this->assertNull($context->user());
    }

    public function test_platform_admin_is_recognized(): void
    {
        $context = new ClientContext();

        $user = new User();
        $user->client_id = null;
        $user->role = 'Admin Platform';

        $context->setUser($user);

        $this->assertTrue($context->isPlatformAdmin());
    }
}
