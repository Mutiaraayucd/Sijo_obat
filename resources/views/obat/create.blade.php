@extends('main')

@section('content')

<div class="row">
    <div class="col-lg-8">

        <div class="card">
            <div class="card-body">

                <h4 class="card-title">Tambah Data Obat</h4>

                <form action="{{ route('obat.store') }}" method="POST">
                    @csrf

                    <div class="form-group">
                        <label>Kode Obat</label>
                        <input type="text" name="kd_obat" class="form-control" value="{{ $kode }}" readonly>
                    </div>

                    <div class="form-group">
                        <label>Nama Obat</label>
                        <input type="text" name="nm_obat" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label>Jenis</label>
                        <input type="text" name="jenis" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label>Satuan</label>
                        <input type="text" name="satuan" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label>Harga Beli</label>
                        <input type="number" name="harga_beli" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label>Harga Jual</label>
                        <input type="number" name="harga_jual" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label>Stok</label>
                        <input type="number" name="stok" class="form-control" required>
                    </div>

                   <div class="form-group">
                        <label>Supplier</label>
                        <select name="kd_supplier"
                                id="kd_supplier"
                                class="form-control"
                                required>
                            <option value="">-- Pilih Supplier --</option>
                            @foreach($suppliers as $s)
                                <option value="{{ $s->kd_supplier }}">
                                    {{ $s->kd_supplier }} - {{ $s->nm_supplier }}
                                </option>
                            @endforeach
                        </select>
                    </div>


                    <div class="form-group">
                        <label>Tanggal Kadaluarsa</label>
                        <input type="date" name="tgl_kadaluarsa" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label>Status</label>
                        <select name="status" class="form-control" required>
                            <option value="aktif">Aktif</option>
                            <option value="nonaktif">Nonaktif</option>
                        </select>
                    </div>

                    <button class="btn btn-primary mt-3">Simpan</button>
                    <a href="{{ route('obat.index') }}" class="btn btn-light mt-3">Kembali</a>

                </form>

            </div>
        </div>

    </div>
</div>

@endsection
@push('styles')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap4-theme@1.5.2/dist/select2-bootstrap4.min.css" rel="stylesheet" />

@endpush
@push('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
$(document).ready(function () {
    $('#kd_supplier').select2({
            theme: 'bootstrap4',
        placeholder: '-- Pilih Supplier --',
        width: '100%'
    });
});
</script>
@endpush
