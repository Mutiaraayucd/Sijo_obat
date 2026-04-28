@extends('main')

@section('content')
    <div class="container-fluid">

        <div class="mb-4">
            <h4 class="fw-bold">Daftar Obat</h4>
            <p class="text-muted">Daftar obat yang tersedia</p>
        </div>

        {{-- form pencarian --}}
        <form method="GET" action="{{ url()->current() }}">
            <div class="row mb-3">
                <div class="col-md-6">
                    <input type="text" name="q" class="form-control" placeholder="Cari nama obat..."
                        value="{{ request('q') }}">
                </div>

                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">
                        Search
                    </button>
                </div>

                <div class="col-md-2">
                    <a href="{{ url()->current() }}" class="btn btn-secondary w-100">
                        Reset
                    </a>
                </div>
            </div>
        </form>


        <div class="card">
            <div class="card-body">

                <div class="table-responsive">
                    <table class="table table-bordered align-middle">
                        <thead class="table-light">
                            <tr>
                                <th width="50">No</th>
                                <th>Kode</th>
                                <th>Nama Obat</th>
                                <th>Jenis</th>
                                <th>Stok</th>
                                <th>Harga</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>

                            @forelse($obats as $o)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $o->kd_obat }}</td>

                                    {{-- klik ke detail obat --}}
                                    <td>
                                        <a href="{{ route('pelanggan.obat.detail', $o->kd_obat) }}">
                                            {{ $o->nm_obat }}
                                        </a>
                                    </td>

                                    <td>{{ $o->jenis }}</td>
                                    <td>{{ $o->stok }}</td>
                                    <td>
                                        Rp {{ number_format($o->harga_jual, 0, ',', '.') }}
                                    </td>
                                    <td>
                                        <form action="{{ route('keranjang.tambah', $o->kd_obat) }}" method="POST">
                                            @csrf
                                            <button class="btn btn-sm btn-primary">
                                                Tambah ke Keranjang
                                            </button>
                                        </form>

                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted">
                                        Data obat tidak ditemukan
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