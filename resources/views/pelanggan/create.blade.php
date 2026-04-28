@extends('main')

@section('content')

<div class="content-wrapper">
    <div class="card">
        <div class="card-body">
            <h4>Tambah Pelanggan</h4>

            <form action="{{ route('pelanggan.store') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label>Kode Pelanggan</label>
                    <input type="text" name="kd_pelanggan" class="form-control" value="{{ $kd_pelanggan }}" readonly>
                </div>

                <div class="form-group">
                    <label>Nama Pelanggan</label>
                    <input type="text" name="nm_pelanggan" class="form-control">
                </div>

                <div class="form-group">
                    <label>Alamat</label>
                    <textarea name="alamat" class="form-control"></textarea>
                </div>

                <div class="form-group">
                    <label>Kota</label>
                    <input type="text" name="kota" class="form-control">
                </div>


                <div class="form-group">
                    <label>Telepon</label>
                    <input type="number" name="telpon" class="form-control" oninput="if(this.value.length > 13) this.value = this.value.slice(0, 13)">
                </div>

                {{-- email --}}

                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control">
                </div>

                <button class="btn btn-success">Simpan</button>
            </form>
        </div>
    </div>
</div>

@endsection
