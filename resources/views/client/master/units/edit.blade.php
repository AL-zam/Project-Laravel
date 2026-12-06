
@extends('layouts.client')
@section('title', 'Edit Satuan')
@section('content')
@include('client.master.partials.form', [
    'pageTitle' => 'Edit Satuan',
    'description' => 'Perbarui informasi satuan barang.',
    'formTitle' => 'Informasi Satuan',
    'formDescription' => 'Ubah data satuan berikut.',
    'backUrl' => url('/preview/client/menu/satuan'),
    'submitLabel' => 'Simpan Perubahan',
    'values' => [
        'kode' => 'STN-001',
        'nama' => 'Unit',
        'simbol' => 'unit',
        'deskripsi' => 'Satuan untuk barang per unit.',
        'status' => 'aktif',
    ],
    'fields' => [
        ['name' => 'kode', 'label' => 'Kode Satuan'],
        ['name' => 'nama', 'label' => 'Nama Satuan'],
        ['name' => 'simbol', 'label' => 'Simbol Satuan'],
        ['name' => 'deskripsi', 'label' => 'Deskripsi', 'type' => 'textarea'],
        ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'options' => ['aktif' => 'Aktif', 'nonaktif' => 'Nonaktif']],
    ],
])
@endsection
