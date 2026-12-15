
@extends('layouts.client')
@section('title', 'Edit Merek')
@section('content')
@include('client.master.partials.form', [
    'pageTitle' => 'Edit Merek',
    'description' => 'Perbarui informasi merek barang.',
    'formTitle' => 'Informasi Merek',
    'formDescription' => 'Ubah data merek berikut.',
    'backUrl' => url('/preview/client/menu/merek'),
    'submitLabel' => 'Simpan Perubahan',
    'values' => [
        'kode' => 'MRK-001',
        'nama' => 'Logitech',
        'deskripsi' => 'Perangkat komputer.',
        'status' => 'aktif',
    ],
    'fields' => [
        ['name' => 'kode', 'label' => 'Kode Merek'],
        ['name' => 'nama', 'label' => 'Nama Merek'],
        ['name' => 'deskripsi', 'label' => 'Deskripsi', 'type' => 'textarea'],
        ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'options' => ['aktif' => 'Aktif', 'nonaktif' => 'Nonaktif']],
    ],
])
@endsection
