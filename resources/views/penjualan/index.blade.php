@extends('main')

@section('content')

<div class="row">
    <div class="col-lg-12">

        <div class="card">
            <div class="card-body">

                <h4 class="card-title">Data Penjualan</h4>

                <a href="{{ route('penjualan.create') }}" class="btn btn-primary mb-3">
                    Tambah Penjualan
                </a>

                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>No Nota</th>
                                <th>Tanggal</th>
                                <th>Pelanggan</th>
                                <th>Diskon</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>

                        @foreach($data as $p)
                            <tr>
                                <td>{{ $p->nota }}</td>
                                <td>{{ $p->tgl_nota }}</td>
                                <td>{{ $p->pelanggan->nm_pelanggan ?? '-' }}</td>
                                <td>{{ $p->diskon }}</td>
                                <td>
                                    <a href="{{ route('penjualan.show',$p->nota) }}"
                                       class="btn btn-sm btn-info">
                                        Detail
                                    </a>

                                    <a href="{{ route('penjualan.edit',$p->nota) }}"
                                       class="btn btn-sm btn-warning">
                                        Edit
                                    </a>

                                    <form action="{{ route('penjualan.destroy',$p->nota) }}"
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
                        @endforeach

                        </tbody>
                    </table>
                </div>

            </div>
        </div>

    </div>
</div>

@endsection
