
@extends('layouts.client')
@section('title', 'Tambah Merek')
@section('content')
@include('client.master.partials.form', [
    'pageTitle' => 'Tambah Merek',
    'description' => 'Masukkan informasi merek barang.',
    'formTitle' => 'Informasi Merek',
    'formDescription' => 'Lengkapi data merek berikut.',
    'backUrl' => url('/preview/client/menu/merek'),
    'submitLabel' => 'Simpan Merek',
    'values' => [],
    'fields' => [
        ['name' => 'kode', 'label' => 'Kode Merek', 'placeholder' => 'MRK-004'],
        ['name' => 'nama', 'label' => 'Nama Merek', 'placeholder' => 'Masukkan nama merek'],
        ['name' => 'deskripsi', 'label' => 'Deskripsi', 'type' => 'textarea'],
        ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'options' => ['aktif' => 'Aktif', 'nonaktif' => 'Nonaktif']],
    ],
])
@endsection
