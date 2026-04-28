@extends('main')

@section('content')

<div class="row">
    <div class="col-lg-12">

        <div class="card">
            <div class="card-body">

                <h4 class="mb-4">Edit Penjualan</h4>

                <form action="{{ route('penjualan.update', $penjualan->nota) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row mb-3">

                        <div class="col-md-4">
                            <label>No Nota</label>
                            <input type="text"
                                   class="form-control"
                                   value="{{ $penjualan->nota }}"
                                   readonly>
                        </div>

                        <div class="col-md-4">
                            <label>Tanggal</label>
                            <input type="date"
                                   name="tgl_nota"
                                   class="form-control"
                                   value="{{ $penjualan->tgl_nota }}"
                                   required>
                        </div>

                        <div class="col-md-4">
                            <label>Pelanggan</label>
                            <select name="kd_pelanggan" class="form-control" required>
                                <option value="">-- Pilih Pelanggan --</option>
                                @foreach($pelanggan as $p)
                                    <option value="{{ $p->kd_pelanggan }}"
                                        {{ $penjualan->kd_pelanggan == $p->kd_pelanggan ? 'selected' : '' }}>
                                        {{ $p->nm_pelanggan }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                    </div>

                    <div class="row">

                        <div class="col-md-4">
                            <label>Diskon</label>
                            <input type="number"
                                   name="diskon"
                                   class="form-control"
                                   value="{{ $penjualan->diskon ?? 0 }}">
                        </div>

                        <div class="col-md-4">
                            <label>Total Harga</label>
                            <input type="number"
                                   class="form-control"
                                   value="{{ $penjualan->total_harga }}"
                                   readonly>
                        </div>

                        <div class="col-md-4">
                            <label>Total Pembayaran</label>
                            <input type="number"
                                   name="total_pembayaran"
                                   class="form-control"
                                   value="{{ $penjualan->total_pembayaran }}"
                                   required>
                        </div>

                    </div>

                    <div class="text-end mt-4">
                        <a href="{{ route('penjualan.index') }}" class="btn btn-secondary">
                            Kembali
                        </a>

                        <button type="submit" class="btn btn-success">
                            Update
                        </button>
                    </div>

                </form>

            </div>
        </div>

    </div>
</div>

@endsection
