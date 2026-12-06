
@extends('layouts.client')
@section('title', 'Tambah Kategori')
@section('content')
@include('client.master.partials.form', [
    'pageTitle' => 'Tambah Kategori',
    'description' => 'Masukkan informasi kategori barang.',
    'formTitle' => 'Informasi Kategori',
    'formDescription' => 'Lengkapi data kategori berikut.',
    'backUrl' => url('/preview/client/menu/kategori'),
    'submitLabel' => 'Simpan Kategori',
    'values' => [],
    'fields' => [
        ['name' => 'kode', 'label' => 'Kode Kategori', 'placeholder' => 'KAT-004'],
        ['name' => 'nama', 'label' => 'Nama Kategori', 'placeholder' => 'Masukkan nama kategori'],
        ['name' => 'deskripsi', 'label' => 'Deskripsi', 'type' => 'textarea'],
        ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'options' => ['aktif' => 'Aktif', 'nonaktif' => 'Nonaktif']],
    ],
])
@endsection
