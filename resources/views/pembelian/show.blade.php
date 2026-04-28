@extends('main')

@section('content')

<div class="row">
<div class="col-lg-12">

<div class="card">
<div class="card-body">

<h4 class="mb-3">Detail Pembelian</h4>

@php
    $totalHarga = 0;

    foreach ($pembelian->detail as $d) {
        if($d->obat){
            $totalHarga += $d->obat->harga_beli * $d->jumlah;
        }
    }

    $totalBayar = $totalHarga - ($pembelian->diskon ?? 0);
@endphp

<table class="table table-bordered mb-4">
    <tr>
        <th width="200">No Nota</th>
        <td>{{ $pembelian->nota }}</td>
    </tr>
    <tr>
        <th>Supplier</th>
        <td>{{ $pembelian->supplier->nm_supplier ?? '-' }}</td>
    </tr>
    <tr>
        <th>Total Harga</th>
        <td>Rp {{ number_format($totalHarga,0,',','.') }}</td>
    </tr>
    <tr>
        <th>Total Pembayaran</th>
        <td>Rp {{ number_format($totalBayar,0,',','.') }}</td>
    </tr>
</table>

<h6>Daftar Obat</h6>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>No</th>
            <th>Obat</th>
            <th>Harga Beli</th>
            <th>Jumlah</th>
            <th>Subtotal</th>
        </tr>
    </thead>
    <tbody>

@foreach($pembelian->detail as $d)

@php
    $subtotal = 0;
    if($d->obat){
        $subtotal = $d->obat->harga_beli * $d->jumlah;
    }
@endphp

<tr>
    <td>{{ $loop->iteration }}</td>
    <td>{{ $d->obat->nm_obat ?? '-' }}</td>
    <td>
        Rp {{ number_format($d->obat->harga_beli ?? 0,0,',','.') }}
    </td>
    <td>{{ $d->jumlah }}</td>
    <td>Rp {{ number_format($subtotal,0,',','.') }}</td>
</tr>

@endforeach

    </tbody>
</table>

<a href="{{ route('pembelian.index') }}" class="btn btn-secondary">
    Kembali
</a>

</div>
</div>

</div>
</div>

@endsection
