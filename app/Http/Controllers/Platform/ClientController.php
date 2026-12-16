<?php

namespace App\Http\Controllers\Platform;

use App\Http\Controllers\Controller;
use App\Http\Requests\Platform\UpdateClientStatusRequest;
use App\Models\Client;
use App\Services\AuditLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ClientController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $status = trim((string) $request->query('status', ''));

        $clients = Client::query()
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($sub) use ($search): void {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('code', 'like', "%{$search}%");
                });
            })
            ->when(in_array($status, ['Aktif', 'Nonaktif'], true), function ($query) use ($status): void {
                $query->where('status', $status);
            })
            ->latest('id')
            ->paginate((int) config('sipib.per_page', 15))
            ->withQueryString();

        return view('platform.clients.index', [
            'clients' => $clients,
            'filters' => [
                'search' => $search,
                'status' => $status,
            ],
        ]);
    }

    public function show(Client $client): View
    {
        $client->load(['users' => fn ($query) => $query->orderBy('id')]);

        return view('platform.clients.show', [
            'client' => $client,
        ]);
    }

    public function updateStatus(
        UpdateClientStatusRequest $request,
        Client $client,
        AuditLogService $auditLog
    ): RedirectResponse {
        $oldStatus = $client->status;
        $newStatus = $request->validated('status')
            ?? ($oldStatus === 'Aktif' ? 'Nonaktif' : 'Aktif');

        if ($oldStatus === $newStatus) {
            return back()->with('info', "Status client {$client->name} sudah {$newStatus}.");
        }

        $client->forceFill(['status' => $newStatus])->save();

        $auditLog->record(
            user: $request->user(),
            action: 'UPDATE_CLIENT_STATUS',
            entity: $client,
            description: "Mengubah status client {$client->code} dari {$oldStatus} menjadi {$newStatus}.",
            oldValue: ['status' => $oldStatus],
            newValue: ['status' => $newStatus],
        );

        return back()->with('success', "Status client {$client->name} berhasil diubah menjadi {$newStatus}.");
    }
}
