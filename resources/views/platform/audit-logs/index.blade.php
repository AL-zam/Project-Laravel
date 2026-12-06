
{{-- SIP-IB | PIC: Anggota 1 | Riwayat Aktivitas Platform --}}
@extends('layouts.platform')

@section('title', 'Audit Log')

@section('content')
<div class="page-header">
    <div>
        <span class="eyebrow">ADMINISTRASI PLATFORM</span>
        <h1>Audit Log</h1>
        <p>Riwayat aktivitas pengguna pada sistem platform.</p>
    </div>
</div>

<div class="notice notice-info">
    Halaman pratinjau. Catatan aktivitas belum terhubung ke database.
</div>

<div class="panel">
    <div class="panel-header">
        <div>
            <h2>Riwayat Aktivitas</h2>
            <p>Catatan aktivitas pengguna dan perubahan pada sistem.</p>
        </div>
    </div>

    <div class="table-responsive">
        <table class="report-table">
            <thead>
                <tr>
                    <th>Waktu</th>
                    <th>Pengguna</th>
                    <th>Aktivitas</th>
                    <th>Modul</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td colspan="5">
                        <x-empty-state
                            title="Belum ada catatan aktivitas"
                            description="Riwayat aktivitas akan ditampilkan setelah fitur audit log terintegrasi."
                        />
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection
