@extends('layouts.client')

@section('title', 'Edit Kategori')

@section('content')
@include('client.master.partials.form', [
    'pageTitle' => 'Edit Kategori',
    'description' => 'Perbarui informasi kategori barang.',
    'formTitle' => 'Informasi Kategori',
    'formDescription' => 'Ubah data kategori berikut.',
    'action' => route('client.master.categories.update', $category),
    'method' => 'PUT',
    'backUrl' => route('client.master.categories.index'),
    'submitLabel' => 'Simpan Perubahan',
    'values' => [
        'name' => $category->name,
        'description' => $category->description,
    ],
    'fields' => [
        ['name' => 'name', 'label' => 'Nama Kategori', 'required' => true],
        ['name' => 'description', 'label' => 'Deskripsi', 'type' => 'textarea'],
    ],
])
@endsection
