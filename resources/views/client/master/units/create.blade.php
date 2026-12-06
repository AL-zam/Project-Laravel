
@extends('layouts.client')
@section('title', 'Tambah Satuan')
@section('content')
@include('client.master.partials.form', [
    'pageTitle' => 'Tambah Satuan',
    'description' => 'Masukkan informasi satuan barang.',
    'formTitle' => 'Informasi Satuan',
    'formDescription' => 'Lengkapi data satuan berikut.',
    'backUrl' => url('/preview/client/menu/satuan'),
    'submitLabel' => 'Simpan Satuan',
    'values' => [],
    'fields' => [
        ['name' => 'kode', 'label' => 'Kode Satuan', 'placeholder' => 'STN-004'],
        ['name' => 'nama', 'label' => 'Nama Satuan', 'placeholder' => 'Contoh: Kilogram'],
        ['name' => 'simbol', 'label' => 'Simbol Satuan', 'placeholder' => 'Contoh: kg'],
        ['name' => 'deskripsi', 'label' => 'Deskripsi', 'type' => 'textarea'],
        ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'options' => ['aktif' => 'Aktif', 'nonaktif' => 'Nonaktif']],
    ],
])
@endsection
