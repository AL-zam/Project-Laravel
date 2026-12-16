@extends('layouts.client')

@section('title', 'Tambah Barang')

@section('content')
@include('client.master.partials.form', [
    'pageTitle' => 'Tambah Barang',
    'description' => 'Tambahkan data barang baru untuk inventaris client Anda.',
    'formTitle' => 'Informasi Barang',
    'formDescription' => 'Kode barang harus unik dalam client Anda.',
    'action' => route('client.master.items.store'),
    'method' => 'POST',
    'backUrl' => route('client.master.items.index'),
    'submitLabel' => 'Simpan Barang',
    'values' => ['min_stock' => 0],
    'fields' => [
        ['name' => 'code', 'label' => 'Kode Barang', 'placeholder' => 'Contoh: BRG-001', 'required' => true],
        ['name' => 'name', 'label' => 'Nama Barang', 'placeholder' => 'Contoh: Mouse Wireless', 'required' => true],
        ['name' => 'category_id', 'label' => 'Kategori', 'type' => 'select', 'options' => $categories ?? [], 'required' => true],
        ['name' => 'brand_id', 'label' => 'Merek', 'type' => 'select', 'options' => $brands ?? [], 'required' => true],
        ['name' => 'unit_id', 'label' => 'Satuan', 'type' => 'select', 'options' => $units ?? [], 'required' => true],
        ['name' => 'min_stock', 'label' => 'Stok Minimum', 'type' => 'number', 'step' => '0.01', 'min' => '0', 'required' => true],
        ['name' => 'description', 'label' => 'Deskripsi', 'type' => 'textarea', 'placeholder' => 'Keterangan tambahan (opsional)'],
    ],
])
@endsection
