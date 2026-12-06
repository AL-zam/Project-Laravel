
@extends('layouts.client')
@section('title', 'Edit Kategori')
@section('content')
@include('client.master.partials.form', [
    'pageTitle' => 'Edit Kategori',
    'description' => 'Perbarui informasi kategori barang.',
    'formTitle' => 'Informasi Kategori',
    'formDescription' => 'Ubah data kategori berikut.',
    'backUrl' => url('/preview/client/menu/kategori'),
    'submitLabel' => 'Simpan Perubahan',
    'values' => [
        'kode' => 'KAT-001',
        'nama' => 'Elektronik',
        'deskripsi' => 'Peralatan elektronik',
        'status' => 'aktif',
    ],
    'fields' => [
        ['name' => 'kode', 'label' => 'Kode Kategori'],
        ['name' => 'nama', 'label' => 'Nama Kategori'],
        ['name' => 'deskripsi', 'label' => 'Deskripsi', 'type' => 'textarea'],
        ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'options' => ['aktif' => 'Aktif', 'nonaktif' => 'Nonaktif']],
    ],
])
@endsection
