@extends('layouts.client')

@section('title', 'Edit Merek')

@section('content')
@include('client.master.partials.form', [
    'pageTitle' => 'Edit Merek',
    'description' => 'Perbarui informasi merek barang.',
    'formTitle' => 'Informasi Merek',
    'formDescription' => 'Ubah data merek berikut.',
    'action' => route('client.master.brands.update', $brand),
    'method' => 'PUT',
    'backUrl' => route('client.master.brands.index'),
    'submitLabel' => 'Simpan Perubahan',
    'values' => [
        'name' => $brand->name,
        'description' => $brand->description,
    ],
    'fields' => [
        ['name' => 'name', 'label' => 'Nama Merek', 'required' => true],
        ['name' => 'description', 'label' => 'Deskripsi', 'type' => 'textarea'],
    ],
])
@endsection
