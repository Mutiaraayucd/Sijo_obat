@extends('main')

@section('content')
    <div class="row">
        <div class="col-lg-8">

            <div class="card">
                <div class="card-body">

                    <h4 class="card-title">Detail Obat</h4>

                    <table class="table table-bordered">
                        <tr>
                            <th>Kode</th>
                            <td>{{ $data->kd_obat }}</td>
                        </tr>
                        <tr>
                            <th>Nama Obat</th>
                            <td>{{ $data->nm_obat }}</td>
                        </tr>
                        <tr>
                            <th>Jenis</th>
                            <td>{{ $data->jenis }}</td>
                        </tr>
                        <tr>
                            <th>Satuan</th>
                            <td>{{ $data->satuan }}</td>
                        </tr>
                        <tr>
                            <th>Harga Beli</th>
                            <td>{{ $data->harga_beli }}</td>
                        </tr>
                        <tr>
                            <th>Harga Jual</th>
                            <td>{{ $data->harga_jual }}</td>
                        </tr>
                        <tr>
                            <th>Stok</th>
                            <td>{{ $data->stok }}</td>
                        </tr>
                        <tr>
                            <th>Supplier</th>
                            <td>{{ $data->kd_supplier }}</td>
                        </tr>
                        <tr>
                            <th>Kadaluarsa</th>
                            <td>{{ $data->tgl_kadaluarsa }}</td>
                        </tr>
                        <tr>
                            <th>Status</th>
                            <td>{{ $data->status }}</td>
                        </tr>
                    </table>
                    @if (auth()->user()->role !== 'pelanggan')
                        <a href="{{ route('obat.index') }}" class="btn btn-light">
                            Kembali
                        </a>
                    @else
                        <a href="{{ route('dashboard.pelanggan') }}" class="btn btn-light">
                            Kembali
                        </a>
                    @endif


                </div>
            </div>

        </div>
    </div>
@endsection