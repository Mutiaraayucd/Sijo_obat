@extends('main')

@section('content')

<div class="content-wrapper">

    <div class="page-header">
        <h3 class="page-title"> Edit Data Pelanggan </h3>
    </div>

    <div class="row">
        <div class="col-lg-8 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">

                    <form action="{{ route('pelanggan.update', $pelanggan->kd_pelanggan) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="form-group">
                            <label>Kode Pelanggan</label>
                            <input type="text"
                                   class="form-control"
                                   value="{{ $pelanggan->kd_pelanggan }}"
                                   readonly>
                        </div>

                        <div class="form-group">
                            <label>Nama Pelanggan</label>
                            <input type="text"
                                   name="nm_pelanggan"
                                   class="form-control"
                                   value="{{ $pelanggan->nm_pelanggan }}">
                        </div>

                        <div class="form-group">
                            <label>Alamat</label>
                            <textarea name="alamat"
                                      class="form-control"
                                      rows="3">{{ $pelanggan->alamat }}</textarea>
                        </div>

                        <div class="form-group">
                            <label>Kota</label>
                            <input type="text"
                                   name="kota"
                                   class="form-control"
                                   value="{{ $pelanggan->kota }}">
                        </div>

                        <div class="form-group">
                            <label>No. Telepon</label>
                            <input type="number"
                                   name="telpon"
                                   class="form-control"
                                   value="{{ $pelanggan->telpon }}"
                                   oninput="if(this.value.length > 13) this.value = this.value.slice(0, 13)">
                        </div>

                        <div class="form-group">
                            <label>Email</label>
                            <input type="email"
                                   name="email"
                                   class="form-control"
                                   value="{{ $pelanggan->user->email  ?? '' }}">
                        </div>

                        <div class="mt-3">
                            <button type="submit" class="btn btn-success">
                                Update
                            </button>

                            <a href="{{ route('pelanggan.index') }}"
                               class="btn btn-secondary">
                                Kembali
                            </a>
                        </div>

                    </form>

                </div>
            </div>
        </div>
    </div>

</div>

@endsection
