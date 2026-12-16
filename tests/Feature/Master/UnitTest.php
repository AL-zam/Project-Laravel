<?php

namespace Tests\Feature\Master;

use App\Enums\UserRole;
use App\Models\Client;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UnitTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_client_dapat_crud_dan_nonaktifkan_satuan(): void
    {
        $this->withoutVite();

        [, $userA] = $this->createClientWithAdmin('CL-A', 'budi@majujaya.id');

        $this->actingAs($userA)
            ->post(route('client.master.units.store'), [
                'name' => 'Pieces',
                'symbol' => 'pcs',
            ])
            ->assertRedirect(route('client.master.units.index'));

        $unit = Unit::withoutGlobalScopes()->where('name', 'Pieces')->first();
        $this->assertNotNull($unit);
        $this->assertSame($userA->client_id, $unit->client_id);
        $this->assertSame('pcs', $unit->symbol);

        $this->actingAs($userA)
            ->get(route('client.master.units.index'))
            ->assertOk()
            ->assertSee('Pieces');

        $this->actingAs($userA)
            ->put(route('client.master.units.update', $unit), [
                'name' => 'Buah',
                'symbol' => 'bh',
            ])
            ->assertRedirect(route('client.master.units.index'));

        $this->assertSame('Buah', $unit->fresh()->name);
        $this->assertSame('bh', $unit->fresh()->symbol);

        $this->actingAs($userA)
            ->patch(route('client.master.units.status', $unit))
            ->assertRedirect();

        $this->assertSame('Nonaktif', $unit->fresh()->status);
    }

    public function test_nama_satuan_unik_per_client_dan_terisolasi_antar_client(): void
    {
        [, $userA] = $this->createClientWithAdmin('CL-A', 'budi@majujaya.id');
        [$clientB, $userB] = $this->createClientWithAdmin('CL-B', 'siti@sinar.id');

        $this->actingAs($userA)
            ->post(route('client.master.units.store'), ['name' => 'Box', 'symbol' => 'box'])
            ->assertRedirect(route('client.master.units.index'));

        $this->actingAs($userA)
            ->post(route('client.master.units.store'), ['name' => 'Box', 'symbol' => 'bx'])
            ->assertSessionHasErrors('name');

        $this->actingAs($userB)
            ->post(route('client.master.units.store'), ['name' => 'Box', 'symbol' => 'box'])
            ->assertRedirect(route('client.master.units.index'));

        $unitB = Unit::withoutGlobalScopes()->where('client_id', $clientB->id)->first();

        $this->actingAs($userA)
            ->get(route('client.master.units.edit', $unitB))
            ->assertNotFound();
    }

    private function createClientWithAdmin(string $code, string $email): array
    {
        $client = new Client;
        $client->forceFill([
            'code' => $code,
            'name' => 'PT '.$code,
            'contact' => '081234567890',
            'address' => 'Jl. Merdeka No. 10',
            'status' => 'Aktif',
        ])->save();

        $user = new User;
        $user->forceFill([
            'client_id' => $client->id,
            'role' => UserRole::ADMIN_CLIENT->value,
            'name' => 'Admin '.$code,
            'email' => $email,
            'password' => 'rahasia123',
            'status' => 'Aktif',
        ])->save();

        return [$client, $user];
    }
}
