@extends('main')

@section('content')

<div class="row">
    <div class="col-lg-12">

        <div class="card">
            <div class="card-body">

                <h4 class="card-title">Data Supplier</h4>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <a href="{{ route('supplier.create') }}" class="btn btn-primary">
                            Tambah Supplier
                        </a>
                    </div>

                    <div class="col-md-6">
                        <form action="{{ route('supplier.index') }}" method="GET" class="d-flex">
                            <input type="text"
                                   name="q"
                                   class="form-control me-2"
                                   placeholder="Cari supplier..."
                                   value="{{ $search ?? '' }}">
                            <button type="submit" class="btn btn-secondary">
                                Cari
                            </button>
                        </form>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Kode Supplier</th>
                                <th>Nama Supplier</th>
                                <th>Alamat</th>
                                <th>Kota</th>
                                <th>Telpon</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>

                            @forelse($data as $s)
                                <tr>
                                    <td>{{ $s->kd_supplier }}</td>
                                    <td>{{ $s->nm_supplier }}</td>
                                    <td>{{ $s->alamat }}</td>
                                    <td>{{ $s->kota }}</td>
                                    <td>{{ $s->telpon }}</td>
                                    <td>
                                        <a href="{{ route('supplier.edit', $s->kd_supplier) }}"
                                           class="btn btn-sm btn-warning">
                                            Edit
                                        </a>

                                        <form action="{{ route('supplier.destroy', $s->kd_supplier) }}"
                                              method="POST"
                                              style="display:inline;">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                class="btn btn-sm btn-danger"
                                                onclick="return confirm('Yakin hapus data ini?')">
                                                Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center">
                                        Data supplier belum ada
                                    </td>
                                </tr>
                            @endforelse

                        </tbody>
                    </table>
                </div>

                <!-- pagination -->
                <div class="mt-3">
                    {{ $data->links('pagination::bootstrap-5') }}
                </div>

            </div>
        </div>

    </div>
</div>

@endsection
