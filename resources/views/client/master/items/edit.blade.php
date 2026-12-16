@extends('layouts.client')

@section('title', 'Edit Barang')

@section('content')
@include('client.master.partials.form', [
    'pageTitle' => 'Edit Barang',
    'description' => 'Perbarui informasi barang dalam inventaris.',
    'formTitle' => 'Informasi Barang',
    'formDescription' => 'Ubah detail barang berikut.',
    'action' => route('client.master.items.update', $item),
    'method' => 'PUT',
    'backUrl' => route('client.master.items.index'),
    'submitLabel' => 'Simpan Perubahan',
    'values' => [
        'code' => $item->code,
        'name' => $item->name,
        'category_id' => $item->category_id,
        'brand_id' => $item->brand_id,
        'unit_id' => $item->unit_id,
        'min_stock' => $item->min_stock,
        'description' => $item->description,
    ],
    'fields' => [
        ['name' => 'code', 'label' => 'Kode Barang', 'required' => true],
        ['name' => 'name', 'label' => 'Nama Barang', 'required' => true],
        ['name' => 'category_id', 'label' => 'Kategori', 'type' => 'select', 'options' => $categories ?? [], 'required' => true],
        ['name' => 'brand_id', 'label' => 'Merek', 'type' => 'select', 'options' => $brands ?? [], 'required' => true],
        ['name' => 'unit_id', 'label' => 'Satuan', 'type' => 'select', 'options' => $units ?? [], 'required' => true],
        ['name' => 'min_stock', 'label' => 'Stok Minimum', 'type' => 'number', 'step' => '0.01', 'min' => '0', 'required' => true],
        ['name' => 'description', 'label' => 'Deskripsi', 'type' => 'textarea'],
    ],
])
@endsection
