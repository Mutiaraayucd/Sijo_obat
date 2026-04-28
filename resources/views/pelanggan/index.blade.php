@extends('main')

@section('content')

<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">

                <h4 class="card-title">Data Pelanggan</h4>

                    <div class="row mb-3 align-items-center">

                        <div class="col-md-6">
                            <a href="{{ route('pelanggan.create') }}" class="btn btn-primary">
                                Tambah Pelanggan
                            </a>
                        </div>

                        <div class="col-md-6">
                            <form action="{{ route('pelanggan.index') }}" method="GET" 
                                class="d-flex justify-content-end align-items-center gap-2">

                                <input type="text"
                                    name="q"
                                    class="form-control"
                                    style="max-width: 300px;"
                                    placeholder="Cari pelanggan..."
                                    value="{{ request('q') }}">

                                <button type="submit" class="btn btn-info">
                                    Cari
                                </button>

                            </form>
                        </div>

                    </div>


                @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th width="5%">No</th>
                                <th>Kode</th>
                                <th>Nama Pelanggan</th>
                                <th>No. Telepon</th>
                                <th>Alamat</th>
                                <th>Kota</th>
                                <th width="15%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($pelanggans as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item->kd_pelanggan }}</td>
                                <td>{{ $item->nm_pelanggan }}</td>
                                <td>{{ $item->telpon }}</td>
                                <td>{{ $item->alamat }}</td>
                                <td>{{ $item->kota }}</td>
                                <td class="text-center">
                                    <a href="{{ route('pelanggan.edit', $item->kd_pelanggan) }}"
                                       class="btn btn-warning btn-sm">
                                        Edit
                                    </a>

                                    <form action="{{ route('pelanggan.destroy', $item->kd_pelanggan) }}"
                                          method="POST"
                                          class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                onclick="return confirm('Yakin ingin menghapus data ini?')"
                                                class="btn btn-danger btn-sm">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center">
                                    Data pelanggan belum tersedia.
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
