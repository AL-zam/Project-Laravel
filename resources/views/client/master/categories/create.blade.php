@extends('layouts.client')

@section('title', 'Tambah Kategori')

@section('content')
@include('client.master.partials.form', [
    'pageTitle' => 'Tambah Kategori',
    'description' => 'Masukkan informasi kategori barang.',
    'formTitle' => 'Informasi Kategori',
    'formDescription' => 'Nama kategori harus unik dalam client Anda.',
    'action' => route('client.master.categories.store'),
    'method' => 'POST',
    'backUrl' => route('client.master.categories.index'),
    'submitLabel' => 'Simpan Kategori',
    'values' => [],
    'fields' => [
        ['name' => 'name', 'label' => 'Nama Kategori', 'placeholder' => 'Contoh: Elektronik', 'required' => true],
        ['name' => 'description', 'label' => 'Deskripsi', 'type' => 'textarea', 'placeholder' => 'Keterangan singkat (opsional)'],
    ],
])
@endsection
