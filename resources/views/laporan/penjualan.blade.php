@extends('main')

@section('content')

<div class="container-fluid">

    <h4 class="fw-bold mb-3">Laporan Penjualan</h4>

    {{-- Filter Tanggal --}}
    <form method="GET" action="{{ route('laporan.penjualan') }}" class="row mb-3">

        <div class="col-md-3">
            <input type="date"
                name="from"
                value="{{ request('from') }}"
                class="form-control">
        </div>

        <div class="col-md-3">
            <input type="date"
                name="to"
                value="{{ request('to') }}"
                class="form-control">
        </div>

        <div class="col-md-2">
            <button type="submit" class="btn btn-primary">
                Filter
            </button>
        </div>

    </form>


    <div class="card">
        <div class="card-body">

            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>No Nota</th>
                        <th>Tanggal</th>
                        <th>Pelanggan</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($penjualans as $p)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $p->nota }}</td>
                        <td>{{ $p->tgl_nota }}</td>
                        <td>{{ $p->pelanggan->nm_pelanggan ?? '-' }}</td>
                        <td>Rp {{ number_format($p->total_harga,0,',','.') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center">
                            Tidak ada data
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

            <h5 class="mt-3">
                Total Penjualan :
                <strong>Rp {{ number_format($total,0,',','.') }}</strong>
            </h5>

        </div>
    </div>

</div>

@endsection
