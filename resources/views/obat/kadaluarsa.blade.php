@extends('main')

@section('content')

<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">

                <h4 class="card-title">Obat Sudah Kadaluarsa</h4>

                <a href="{{ route('obat.index') }}" class="btn btn-secondary mb-3">
                    Kembali
                </a>

                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Nama Obat</th>
                            <th>Tanggal Kadaluarsa</th>
                            <th>Stok</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($data as $o)
                            <tr>
                                <td>{{ $o->kd_obat }}</td>
                                <td>{{ $o->nm_obat }}</td>
                                <td>{{ $o->tgl_kadaluarsa }}</td>
                                <td>{{ $o->stok }}</td>
                                {{-- hapus --}}
                                <td> 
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
                                <td colspan="4" class="text-center">
                                    Tidak ada obat kadaluarsa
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
