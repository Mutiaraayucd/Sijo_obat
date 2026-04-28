@extends('main')

@section('content')

<div class="container-fluid">

    <div class="mb-4">
        <h4 class="fw-bold">Dashboard Apoteker</h4>
        <p class="text-muted">Kelola data obat dan transaksi penjualan</p>
    </div>

{{-- tombol atas --}}
<div class="row mb-3">

    <div class="col-md-3">
        <a href="{{ route('obat.create') }}" class="btn btn-primary w-100">
            Tambah Obat
        </a>
    </div>

    <div class="col-md-3">
        <a href="{{ route('penjualan.index') }}" class="btn btn-info w-100">
            Transaksi Penjualan
        </a>
    </div>

    <div class="col-md-3">
        <a href="{{ route('obat.terjual') }}" class="btn btn-success w-100">
            Lihat Obat Terjual
        </a>
    </div>

</div>


   {{-- pencarian --}}
<div class="row mb-3">
    <div class="col-md-6">
        <form method="GET" action="{{ route('dashboard.apoteker') }}">
            <div class="input-group">
                <input type="text"
                       name="q"
                       class="form-control"
                       placeholder="Cari nama obat..."
                       value="{{ request('q') }}">

                <button type="submit" class="btn btn-secondary">
                    Search
                </button>

                {{-- <a href="{{ route('dashboard.apoteker') }}"
                   class="btn btn-outline-secondary">
                    Refresh
                </a> --}}
            </div>
        </form>
    </div>
</div>
{{-- end pencarian --}}


    <div class="card">
        <div class="card-body">

            <h5 class="mb-3">Data Obat</h5>

            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle">
                    <thead class="table-light">
                        <tr>
                            <th width="50">No</th>
                            <th>Kode</th>
                            <th>Nama Obat</th>
                            <th>Jenis</th>
                            <th>Stok</th>
                            <th>Harga Jual</th>
                            <th width="120">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($obats as $o)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $o->kd_obat }}</td>
                            <td>{{ $o->nm_obat }}</td>
                            <td>{{ $o->jenis }}</td>
                            <td>{{ $o->stok }}</td>
                            <td>
                                Rp {{ number_format($o->harga_jual,0,',','.') }}
                            </td>
                            <td>
                                <a href="{{ route('obat.edit', $o->kd_obat) }}"
                                   class="btn btn-sm btn-warning">
                                    Edit
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted">
                                Data obat belum tersedia
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>


</div>

@endsection
