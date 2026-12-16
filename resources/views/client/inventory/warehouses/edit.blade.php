@extends('layouts.client')

@section('title', 'Edit Gudang')

@section('content')
@include('client.master.partials.form', [
    'pageTitle' => 'Edit Gudang',
    'description' => 'Perbarui informasi gudang penyimpanan.',
    'formTitle' => 'Informasi Gudang',
    'formDescription' => 'Ubah data gudang berikut.',
    'action' => route('client.inventory.warehouses.update', $warehouse),
    'method' => 'PUT',
    'backUrl' => route('client.inventory.warehouses.index'),
    'submitLabel' => 'Simpan Perubahan',
    'values' => [
        'code' => $warehouse->code,
        'name' => $warehouse->name,
        'location' => $warehouse->location,
        'description' => $warehouse->description,
    ],
    'fields' => [
        ['name' => 'code', 'label' => 'Kode Gudang', 'required' => true],
        ['name' => 'name', 'label' => 'Nama Gudang', 'required' => true],
        ['name' => 'location', 'label' => 'Lokasi'],
        ['name' => 'description', 'label' => 'Keterangan', 'type' => 'textarea'],
    ],
])
@endsection
