@extends('main')

@section('content')

<div class="row">
    <div class="col-lg-8">

        <div class="card">
            <div class="card-body">

                <h4 class="card-title">Edit Data Supplier</h4>

                <form action="{{ route('supplier.update', $data->kd_supplier) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <!-- Kode Supplier -->
                    <div class="form-group">
                        <label for="kd_supplier">Kode Supplier</label>
                        <input type="text"
                               class="form-control"
                               id="kd_supplier"
                               name="kd_supplier"
                               value="{{ $data->kd_supplier }}"
                               readonly>
                    </div>

                    <!-- Nama Supplier -->
                    <div class="form-group">
                        <label for="nm_supplier">Nama Supplier</label>
                        <input type="text"
                               class="form-control @error('nm_supplier') is-invalid @enderror"
                               id="nm_supplier"
                               name="nm_supplier"
                               value="{{ old('nm_supplier', $data->nm_supplier) }}"
                               placeholder="Masukkan nama supplier">

                        @error('nm_supplier')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                        @enderror
                    </div>

                    <!-- Alamat -->
                    <div class="form-group">
                        <label for="alamat">Alamat</label>
                        <textarea class="form-control @error('alamat') is-invalid @enderror"
                                  id="alamat"
                                  name="alamat"
                                  rows="3"
                                  placeholder="Masukkan alamat supplier">{{ old('alamat', $data->alamat) }}</textarea>

                        @error('alamat')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                        @enderror
                    </div>

                    <!-- Kota -->
                    <div class="form-group">
                        <label for="kota">Kota</label>
                        <input type="text"
                               class="form-control @error('kota') is-invalid @enderror"
                               id="kota"
                               name="kota"
                               value="{{ old('kota', $data->kota) }}"
                               placeholder="Masukkan kota">

                        @error('kota')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                        @enderror
                    </div>

                    <!-- Telpon -->
                    <div class="form-group">
                        <label for="telpon">No. Telpon</label>
                        <input type="number"
                               class="form-control @error('telpon') is-invalid @enderror"
                               id="telpon"
                               name="telpon"
                               value="{{ old('telpon', $data->telpon) }}"
                               placeholder="Masukkan nomor telpon">

                        @error('telpon')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                        @enderror
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary">
                            Simpan
                        </button>

                        <a href="{{ route('supplier.index') }}"
                           class="btn btn-light">
                            Kembali
                        </a>
                    </div>

                </form>

            </div>
        </div>

    </div>
</div>

@endsection
