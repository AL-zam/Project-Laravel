@extends('layouts.client')

@section('title', 'Edit Satuan')

@section('content')
@include('client.master.partials.form', [
    'pageTitle' => 'Edit Satuan',
    'description' => 'Perbarui informasi satuan barang.',
    'formTitle' => 'Informasi Satuan',
    'formDescription' => 'Ubah data satuan berikut.',
    'action' => route('client.master.units.update', $unit),
    'method' => 'PUT',
    'backUrl' => route('client.master.units.index'),
    'submitLabel' => 'Simpan Perubahan',
    'values' => [
        'name' => $unit->name,
        'symbol' => $unit->symbol,
    ],
    'fields' => [
        ['name' => 'name', 'label' => 'Nama Satuan', 'required' => true],
        ['name' => 'symbol', 'label' => 'Simbol', 'required' => true],
    ],
])
@endsection
