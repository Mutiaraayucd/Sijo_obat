@extends('main')

@section('content')

<div class="row">
<div class="col-lg-12">

<div class="card">
<div class="card-body">

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Daftar Pembelian Obat</h4>

    <a href="{{ route('pembelian.create') }}" class="btn btn-primary">
        + Tambah Pembelian
    </a>
</div>

<div class="table-responsive">
<table class="table table-bordered">
    <thead>
        <tr>
            <th>No</th>
            <th>Nota</th>
            <th>Supplier</th>
            <th>Total Harga</th>
            <th>Total Pembayaran</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>

@foreach($data as $row)

@php
    $totalHarga = 0;

    foreach ($row->detail as $d) {
        if($d->obat){
            $totalHarga += $d->obat->harga_beli * $d->jumlah;
        }
    }

    $totalBayar = $totalHarga - ($row->diskon ?? 0);
@endphp

<tr>
    <td>{{ $loop->iteration }}</td>
    <td>{{ $row->nota }}</td>
    <td>{{ $row->supplier->nm_supplier ?? '-' }}</td>
    <td>Rp {{ number_format($totalHarga,0,',','.') }}</td>
    <td>Rp {{ number_format($totalBayar,0,',','.') }}</td>
    <td>
        <a href="{{ route('pembelian.show',$row->nota) }}"
           class="btn btn-sm btn-info">
            Detail
        </a>
    </td>
</tr>

@endforeach

    </tbody>
</table>
</div>

</div>
</div>

</div>
</div>

@endsection
