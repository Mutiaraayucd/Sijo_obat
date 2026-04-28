@extends('main')

@section('content')

<div class="row">
    <div class="col-lg-12">

        <div class="card">
            <div class="card-body">

                <h4 class="card-title">Data Apoteker</h4>

                <a href="{{ route('apoteker.create') }}" class="btn btn-primary mb-3">
                    Tambah Apoteker
                </a>

                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Akun</th>
                                <th>Email</th>
                                <th>Nama Apoteker</th>
                                <th>No Telpon</th>
                                <th>Alamat</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>

                            @forelse($data as $a)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $a->user->name }}</td>
                                    <td>{{ $a->user->email }}</td>
                                    <td>{{ $a->nama_apoteker }}</td>
                                    <td>{{ $a->no_telepon }}</td>
                                    <td>{{ $a->alamat }}</td>
                                    <td>
                                        <a href="{{ route('apoteker.edit', $a->id) }}"
                                           class="btn btn-sm btn-warning">
                                            Edit
                                        </a>

                                        <form action="{{ route('apoteker.destroy', $a->id) }}"
                                              method="POST"
                                              style="display:inline;">
                                            @csrf
                                            @method('DELETE')

                                            <button class="btn btn-sm btn-danger"
                                                onclick="return confirm('Hapus data apoteker ini?')">
                                                Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center">
                                        Data apoteker belum ada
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
