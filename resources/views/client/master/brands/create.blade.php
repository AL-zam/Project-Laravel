@extends('layouts.client')

@section('title', 'Tambah Merek')

@section('content')
@include('client.master.partials.form', [
    'pageTitle' => 'Tambah Merek',
    'description' => 'Masukkan informasi merek barang.',
    'formTitle' => 'Informasi Merek',
    'formDescription' => 'Nama merek harus unik dalam client Anda.',
    'action' => route('client.master.brands.store'),
    'method' => 'POST',
    'backUrl' => route('client.master.brands.index'),
    'submitLabel' => 'Simpan Merek',
    'values' => [],
    'fields' => [
        ['name' => 'name', 'label' => 'Nama Merek', 'placeholder' => 'Contoh: Logitech', 'required' => true],
        ['name' => 'description', 'label' => 'Deskripsi', 'type' => 'textarea', 'placeholder' => 'Keterangan singkat (opsional)'],
    ],
])
@endsection
