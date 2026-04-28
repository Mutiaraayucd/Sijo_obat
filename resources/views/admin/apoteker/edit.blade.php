@extends('main')

@section('content')

<div class="row">
    <div class="col-lg-8">

        <div class="card">
            <div class="card-body">

                <h4 class="card-title">Edit Apoteker</h4>

                <form action="{{ route('apoteker.update', $data->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <h6 class="mt-2">Data Akun</h6>

                    <div class="form-group">
                        <label>Nama Akun</label>
                        <input type="text" name="name"
                               class="form-control"
                               value="{{ old('name', $data->user->name) }}" required>
                    </div>

                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email"
                               class="form-control"
                               value="{{ old('email', $data->user->email) }}" required>
                    </div>

                    <hr>

                    <h6>Data Apoteker</h6>

                    <div class="form-group">
                        <label>Nama Apoteker</label>
                        <input type="text" name="nama_apoteker"
                               class="form-control"
                               value="{{ old('nama_apoteker', $data->nama_apoteker) }}" required>
                    </div>

                    <div class="form-group">
                        <label>No Telpon</label>
                        <input type="number" name="no_telepon"
                               class="form-control"
                               value="{{ old('no_telepon', $data->no_telepon) }}"
                               maxlength="13"
                               oninput="if(this.value.length > 13) this.value = this.value.slice(0, 13)">
                    </div>

                    <div class="form-group">
                        <label>Alamat</label>
                        <textarea name="alamat"
                                  class="form-control"
                                  rows="3">{{ old('alamat', $data->alamat) }}</textarea>
                    </div>

                    <button class="btn btn-primary mt-3">Update</button>
                    <a href="{{ route('apoteker.index') }}" class="btn btn-light mt-3">
                        Kembali
                    </a>

                </form>

            </div>
        </div>

    </div>
</div>

@endsection
