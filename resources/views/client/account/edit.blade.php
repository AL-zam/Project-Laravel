
@extends('layouts.client')

@section('title', 'Pengaturan Akun')

@section('content')
<div class="page-header">
    <div>
        <span class="eyebrow">PENGATURAN</span>
        <h1>Pengaturan Akun</h1>
        <p>Kelola informasi profil akun Admin Client.</p>
    </div>
</div>

<div class="notice notice-info">
    Halaman pratinjau. Perubahan profil belum terhubung ke database.
</div>

<div class="panel">
    <div class="panel-header">
        <div>
            <h2>Informasi Profil</h2>
            <p>Informasi akun yang digunakan untuk mengakses sistem.</p>
        </div>
    </div>

    <form>
        <div class="form-grid">
            <div class="form-group">
                <label for="company_name">Nama Perusahaan</label>
                <input class="form-control" type="text" id="company_name"
                    name="company_name" placeholder="Masukkan nama perusahaan">
            </div>

            <div class="form-group">
                <label for="name">Nama Pengguna</label>
                <input class="form-control" type="text" id="name"
                    name="name" placeholder="Masukkan nama pengguna">
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input class="form-control" type="email" id="email"
                    name="email" placeholder="Masukkan alamat email">
            </div>
        </div>

        <div class="form-actions">
            <button type="button" class="button button-primary" disabled>
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection
