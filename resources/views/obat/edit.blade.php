@extends('main')

@section('content')

<div class="row">
    <div class="col-lg-8">

        <div class="card">
            <div class="card-body">

                <h4 class="card-title">Edit Data Obat</h4>

                <form action="{{ route('obat.update',$data->kd_obat) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label>Kode Obat</label>
                        <input type="text" class="form-control"
                               value="{{ $data->kd_obat }}" readonly>
                    </div>

                    <div class="form-group">
                        <label>Nama Obat</label>
                        <input type="text" name="nm_obat" class="form-control"
                               value="{{ $data->nm_obat }}" required>
                    </div>

                    <div class="form-group">
                        <label>Jenis</label>
                        <input type="text" name="jenis" class="form-control"
                               value="{{ $data->jenis }}" required>
                    </div>

                    <div class="form-group">
                        <label>Satuan</label>
                        <input type="text" name="satuan" class="form-control"
                               value="{{ $data->satuan }}" required>
                    </div>

                    <div class="form-group">
                        <label>Harga Beli</label>
                        <input type="number" name="harga_beli" class="form-control"
                               value="{{ $data->harga_beli }}" required>
                    </div>

                    <div class="form-group">
                        <label>Harga Jual</label>
                        <input type="number" name="harga_jual" class="form-control"
                               value="{{ $data->harga_jual }}" required>
                    </div>

                    <div class="form-group">
                        <label>Stok</label>
                        <input type="number" name="stok" class="form-control"
                               value="{{ $data->stok }}" required>
                    </div>

                    <div class="form-group">
                        <label>Supplier</label>
                        <input type="text" name="kd_supplier" class="form-control"
                               value="{{ $data->kd_supplier }}" required>
                    </div>

                    <div class="form-group">
                        <label>Tanggal Kadaluarsa</label>
                        <input type="date" name="tgl_kadaluarsa" class="form-control"
                               value="{{ $data->tgl_kadaluarsa }}" required>
                    </div>

                    <div class="form-group">
                        <label>Status</label>
                        <select name="status" class="form-control">
                            <option value="aktif" {{ $data->status=='aktif'?'selected':'' }}>Aktif</option>
                            <option value="nonaktif" {{ $data->status=='nonaktif'?'selected':'' }}>Nonaktif</option>
                        </select>
                    </div>

                    <button class="btn btn-primary mt-3">Update</button>
                    <a href="{{ route('obat.index') }}" class="btn btn-light mt-3">Kembali</a>

                </form>

            </div>
        </div>

    </div>
</div>

@endsection
