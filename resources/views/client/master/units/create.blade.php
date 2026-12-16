@extends('layouts.client')

@section('title', 'Tambah Satuan')

@section('content')
@include('client.master.partials.form', [
    'pageTitle' => 'Tambah Satuan',
    'description' => 'Masukkan informasi satuan barang.',
    'formTitle' => 'Informasi Satuan',
    'formDescription' => 'Nama satuan harus unik dalam client Anda.',
    'action' => route('client.master.units.store'),
    'method' => 'POST',
    'backUrl' => route('client.master.units.index'),
    'submitLabel' => 'Simpan Satuan',
    'values' => [],
    'fields' => [
        ['name' => 'name', 'label' => 'Nama Satuan', 'placeholder' => 'Contoh: Pieces', 'required' => true],
        ['name' => 'symbol', 'label' => 'Simbol', 'placeholder' => 'Contoh: pcs', 'required' => true],
    ],
])
@endsection
