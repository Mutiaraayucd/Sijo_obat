@extends('main')

@section('content')

<div class="row">
    <div class="col-lg-12">

        <div class="card">
            <div class="card-body">

                <h4 class="card-title">Obat Hampir Kadaluarsa (90 Hari)</h4>

                <a href="{{ route('obat.index') }}" class="btn btn-secondary mb-3">
                    Kembali ke Semua Obat
                </a>

                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Nama Obat</th>
                                <th>Stok</th>
                                <th>Tanggal Kadaluarsa</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>

                        @forelse($data as $o)
                            <tr>
                                <td>{{ $o->kd_obat }}</td>
                                <td>{{ $o->nm_obat }}</td>
                                <td>{{ $o->stok }}</td>
                                <td>{{ $o->tgl_kadaluarsa }}</td>
                                <td>{{ $o->status }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center">
                                    Tidak ada obat hampir kadaluarsa
                                </td>
                            </tr>
                        @endforelse

                        </tbody>
                    </table>
                </div>

            </div>
        </div>

    </div>
</div>

@endsection
