@extends('main')

@section('content')

<div class="row">
    <div class="col-lg-12">

        <div class="card">
            <div class="card-body">

                <h4 class="mb-4">Detail Penjualan</h4>

                {{-- ================= HEADER ================= --}}
                <table class="table table-bordered mb-4">
                    <tr>
                        <th width="200">No Nota</th>
                        <td>{{ $penjualan->nota }}</td>
                    </tr>
                    <tr>
                        <th>Tanggal</th>
                        <td>{{ $penjualan->tgl_nota }}</td>
                    </tr>
                    <tr>
                        <th>Pelanggan</th>
                        <td>{{ $penjualan->pelanggan->nm_pelanggan ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Diskon</th>
                        <td>{{ $penjualan->diskon }}</td>
                    </tr>
                </table>

                {{-- ================= DETAIL OBAT ================= --}}
                <h5 class="mb-3">Detail Obat</h5>

                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Nama Obat</th>
                                <th class="text-end">Harga</th>
                                <th class="text-center">Qty</th>
                                <th class="text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $no = 1; @endphp
                            @foreach($penjualan->detail as $d)
                                <tr>
                                    <td>{{ $no++ }}</td>
                                    <td>{{ $d->obat->nm_obat ?? '-' }}</td>
                                    <td class="text-end">
                                        {{ number_format($d->harga,0,',','.') }}
                                    </td>
                                    <td class="text-center">
                                        {{ $d->qty }}
                                    </td>
                                    <td class="text-end">
                                        {{ number_format($d->subtotal,0,',','.') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="4" class="text-end">Total Harga</th>
                                <th class="text-end">
                                    {{ number_format($penjualan->total_harga,0,',','.') }}
                                </th>
                            </tr>
                            <tr>
                                <th colspan="4" class="text-end">Total Pembayaran</th>
                                <th class="text-end">
                                    {{ number_format($penjualan->total_pembayaran,0,',','.') }}
                                </th>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <a href="{{ route('penjualan.index') }}" class="btn btn-secondary mt-3">
                    Kembali
                </a>

            </div>
        </div>

    </div>
</div>

@endsection
