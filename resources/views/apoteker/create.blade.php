@extends('main')

@section('content')

<div class="row">
    <div class="col-lg-12">

        <div class="card">
            <div class="card-body">

                <h4 class="mb-4">Tambah Apoteker</h4>

                <form action="{{ route('apoteker.store') }}" method="POST">
                    @csrf

                    <div class="row">

                        {{-- =======================
                             DATA AKUN
                        ======================= --}}
                        <div class="col-md-6">

                            <h6 class="mb-3">Data Akun</h6>

                            <div class="mb-3">
                                <label>Nama Akun</label>
                                <input type="text"
                                       name="name"
                                       class="form-control"
                                       value="{{ old('name') }}"
                                       required>
                            </div>

                            <div class="mb-3">
                                <label>Email</label>
                                <input type="email"
                                       name="email"
                                       class="form-control"
                                       value="{{ old('email') }}"
                                       required>
                            </div>

                            <div class="mb-3">
                                <label>Password</label>
                                <input type="password"
                                       name="password"
                                       class="form-control"
                                       required>
                            </div>

                        </div>

                        {{-- =======================
                             DATA APOTEKER
                        ======================= --}}
                        <div class="col-md-6">

                            <h6 class="mb-3">Data Apoteker</h6>

                            <div class="mb-3">
                                <label>Nama Apoteker</label>
                                <input type="text"
                                       name="nama_apoteker"
                                       class="form-control"
                                       value="{{ old('nama_apoteker') }}"
                                       required>
                            </div>

                            <div class="mb-3">
                                <label>No. Telepon</label>
                                <input type="text"
                                       name="no_telepon"
                                       class="form-control"
                                       value="{{ old('no_telepon') }}" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 14);">
                            </div>

                            <div class="mb-3">
                                <label>Alamat</label>
                                <textarea name="alamat"
                                          class="form-control"
                                          rows="3">{{ old('alamat') }}</textarea>
                            </div>

                        </div>

                    </div>

                    <div class="text-end mt-4">
                        <a href="{{ route('apoteker.index') }}" class="btn btn-secondary">
                            Kembali
                        </a>

                        <button type="submit" class="btn btn-success">
                            Simpan
                        </button>
                    </div>

                </form>

            </div>
        </div>

    </div>
</div>

@endsection
