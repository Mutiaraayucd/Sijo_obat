@extends('main')

@section('content')

<div class="row">
    <div class="col-lg-12">

        <div class="card">
            <div class="card-body">

                <h4 class="card-title">Data Obat</h4>

                <div class="mb-3">

                    <a href="{{ route('obat.create') }}" class="btn btn-primary">
                        Tambah Obat
                    </a>

                    {{-- <a href="{{ route('obat.index') }}" class="btn btn-secondary">
                        Semua Obat
                    </a> --}}

                    <a href="{{ route('obat.hampir_kadaluarsa') }}" class="btn btn-warning">
                        Hampir Kadaluarsa (90 Hari)
                    </a>

                    <a href="{{ route('obat.kadaluarsa') }}" class="btn btn-danger">
                        Sudah Kadaluarsa
                    </a>

                </div>

                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Nama Obat</th>
                                <th>Jenis</th>
                                <th>Satuan</th>
                                <th>Harga Jual</th>
                                <th>Stok</th>
                                <th>Kadaluarsa</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>

                        @forelse($data as $o)
                            <tr>
                                <td>{{ $o->kd_obat }}</td>
                                <td>
                                    <a href="{{ route('obat.show',$o->kd_obat) }}">
                                        {{ $o->nm_obat }}
                                    </a>
                                </td>
                                <td>{{ $o->jenis }}</td>
                                <td>{{ $o->satuan }}</td>
                                <td>{{ $o->harga_jual }}</td>
                                <td>{{ $o->stok }}</td>
                                <td>{{ $o->tgl_kadaluarsa }}</td>
                                <td>{{ $o->status }}</td>
                                <td>
                                    <a href="{{ route('obat.edit',$o->kd_obat) }}" class="btn btn-sm btn-warning">
                                        Edit
                                    </a>

                                    <form action="{{ route('obat.destroy',$o->kd_obat) }}"
                                          method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger"
                                            onclick="return confirm('Hapus data?')">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center">
                                    Data tidak tersedia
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
