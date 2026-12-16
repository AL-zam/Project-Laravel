<?php

namespace App\Services\Auth;

use App\Enums\UserRole;
use App\Models\Client;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ClientRegistrationService
{
    public function register(array $data): User
    {
        return DB::transaction(function () use ($data): User {
            $client = new Client;
            $client->forceFill([
                'code' => $this->generateClientCode(),
                'name' => $data['client_name'],
                'contact' => $data['contact'],
                // Kolom address di tb_clients NOT NULL, jadi input kosong disimpan string kosong.
                'address' => $data['address'] ?? '',
                'status' => 'Aktif',
            ]);
            $client->save();

            // client_id, role, dan status ditetapkan dari server agar tidak bisa dimanipulasi form.
            $user = new User;
            $user->forceFill([
                'client_id' => $client->id,
                'role' => UserRole::ADMIN_CLIENT->value,
                'name' => $data['admin_name'],
                'email' => $data['email'],
                'password' => $data['password'],
                'status' => 'Aktif',
            ]);
            $user->save();

            return $user->setRelation('client', $client);
        });
    }

    private function generateClientCode(): string
    {
        do {
            $code = 'CL-'.now()->format('ymd').'-'.Str::upper(Str::random(5));
        } while (Client::query()->where('code', $code)->exists());

        return $code;
    }
}
