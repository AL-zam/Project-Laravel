<?php

namespace Tests\Feature\Master;

use App\Enums\UserRole;
use App\Models\Category;
use App\Models\Client;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_client_dapat_crud_dan_nonaktifkan_kategori(): void
    {
        $this->withoutVite();

        [, $userA] = $this->createClientWithAdmin('CL-A', 'budi@majujaya.id');

        $this->actingAs($userA)
            ->post(route('client.master.categories.store'), [
                'name' => 'Elektronik',
                'description' => 'Perangkat elektronik kantor',
            ])
            ->assertRedirect(route('client.master.categories.index'));

        $category = Category::withoutGlobalScopes()->where('name', 'Elektronik')->first();
        $this->assertNotNull($category);
        $this->assertSame($userA->client_id, $category->client_id);
        $this->assertSame('Aktif', $category->status);

        $this->actingAs($userA)
            ->get(route('client.master.categories.index'))
            ->assertOk()
            ->assertSee('Elektronik');

        $this->actingAs($userA)
            ->put(route('client.master.categories.update', $category), [
                'name' => 'Elektronik Kantor',
                'description' => 'Diperbarui',
            ])
            ->assertRedirect(route('client.master.categories.index'));

        $this->assertSame('Elektronik Kantor', $category->fresh()->name);

        $this->actingAs($userA)
            ->patch(route('client.master.categories.status', $category))
            ->assertRedirect();

        $this->assertSame('Nonaktif', $category->fresh()->status);
    }

    public function test_nama_kategori_unik_per_client_dan_terisolasi_antar_client(): void
    {
        [, $userA] = $this->createClientWithAdmin('CL-A', 'budi@majujaya.id');
        [$clientB, $userB] = $this->createClientWithAdmin('CL-B', 'siti@sinar.id');

        $this->actingAs($userA)
            ->post(route('client.master.categories.store'), ['name' => 'ATK'])
            ->assertRedirect(route('client.master.categories.index'));

        // Duplikat di client yang sama harus ditolak.
        $this->actingAs($userA)
            ->post(route('client.master.categories.store'), ['name' => 'ATK'])
            ->assertSessionHasErrors('name');

        // Nama yang sama pada client berbeda harus diperbolehkan.
        $this->actingAs($userB)
            ->post(route('client.master.categories.store'), ['name' => 'ATK'])
            ->assertRedirect(route('client.master.categories.index'));

        $categoryB = Category::withoutGlobalScopes()
            ->where('client_id', $clientB->id)
            ->first();

        // Client A tidak dapat mengubah data milik Client B.
        $this->actingAs($userA)
            ->get(route('client.master.categories.edit', $categoryB))
            ->assertNotFound();

        $this->actingAs($userA)
            ->patch(route('client.master.categories.status', $categoryB))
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
