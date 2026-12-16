@extends('layouts.client')

@section('title', 'Tambah Gudang')

@section('content')
@include('client.master.partials.form', [
    'pageTitle' => 'Tambah Gudang',
    'description' => 'Tambahkan lokasi penyimpanan inventaris baru.',
    'formTitle' => 'Informasi Gudang',
    'formDescription' => 'Kode gudang harus unik dalam client Anda.',
    'action' => route('client.inventory.warehouses.store'),
    'method' => 'POST',
    'backUrl' => route('client.inventory.warehouses.index'),
    'submitLabel' => 'Simpan Gudang',
    'values' => [],
    'fields' => [
        ['name' => 'code', 'label' => 'Kode Gudang', 'placeholder' => 'Contoh: GDG-PUSAT', 'required' => true],
        ['name' => 'name', 'label' => 'Nama Gudang', 'placeholder' => 'Contoh: Gudang Utama', 'required' => true],
        ['name' => 'location', 'label' => 'Lokasi', 'placeholder' => 'Contoh: Lantai 1 Blok A (opsional)'],
        ['name' => 'description', 'label' => 'Keterangan', 'type' => 'textarea', 'placeholder' => 'Catatan singkat gudang (opsional)'],
    ],
])
@endsection
