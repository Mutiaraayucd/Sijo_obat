@extends('main')

@section('content')

<div class="row">
    <div class="col-lg-12">

        <div class="card">
            <div class="card-body">

                <h4 class="mb-4">Tambah Penjualan (Kasir)</h4>

                <form action="{{ route('penjualan.store') }}" method="POST">
                    @csrf

                    {{-- Header --}}
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label>No Nota</label>
                            <input type="text" name="nota" class="form-control" value="{{ $nota }}" readonly>
                        </div>

                        <div class="col-md-4">
                            <label>Tanggal</label>
                            <input type="date" name="tgl_nota" class="form-control" required>
                        </div>

                        <div class="col-md-4">
                            <label>Pelanggan</label>
                            <select name="kd_pelanggan" class="form-control" required>
                                <option value="">-- Pilih Pelanggan --</option>
                                @foreach($pelanggan as $p)
                                    <option value="{{ $p->kd_pelanggan }}">
                                        {{ $p->nm_pelanggan }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <hr>

                    {{-- Tabel Obat --}}
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle text-center" id="tabel-obat">
                            <thead class="table-light">
                                <tr>
                                    <th width="35%">Obat</th>
                                    <th width="15%">Harga</th>
                                    <th width="10%">Qty</th>
                                    <th width="15%">Subtotal</th>
                                    <th width="5%">#</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        <select name="kd_obat[]" class="form-control obat" required>
                                            <option value="">-- Pilih Obat --</option>
                                            @foreach($obats as $o)
                                                <option value="{{ $o->kd_obat }}"
                                                    data-harga="{{ $o->harga_jual }}">
                                                    {{ $o->nm_obat }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td>
                                        <input type="text" class="form-control harga text-end" readonly>
                                    </td>
                                    <td>
                                        <input type="number" name="qty[]" 
                                               class="form-control qty text-center" 
                                               min="1" step="1">
                                    </td>
                                    <td>
                                        <input type="text" class="form-control subtotal text-end" readonly>
                                    </td>
                                    <td>
                                        <button type="button" 
                                                class="btn btn-danger btn-sm hapus">
                                            x
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    {{-- Baris Diskon & Tambah Obat --}}
                    <div class="d-flex justify-content-between align-items-end mt-3">

                        <button type="button" 
                                class="btn btn-primary btn-sm" 
                                id="tambah-baris">
                            + Tambah Obat
                        </button>

                        <div class="d-flex gap-3">
                            <div>
                                <label class="mb-1">Diskon</label>
                                <input type="number" 
                                       name="diskon" 
                                       id="diskon"
                                       class="form-control text-end" 
                                       value="0">
                            </div>

                            <div>
                                <label class="mb-1">Total</label>
                                <input type="text" 
                                       name="total" 
                                       id="total"
                                       class="form-control text-end" 
                                       readonly>
                            </div>
                        </div>

                    </div>

                    <div class="text-end mt-4">
                        <button class="btn btn-success">
                            Simpan
                        </button>
                    </div>

                </form>

            </div>
        </div>

    </div>
</div>

@endsection


@push('scripts')
<script>
$(document).ready(function(){

    function hitungBaris(tr){
        let harga = parseFloat(tr.find('.harga').val()) || 0;
        let qty   = parseFloat(tr.find('.qty').val()) || 0;

        let subtotal = harga * qty;
        tr.find('.subtotal').val(subtotal);

        hitungTotal();
    }

    function hitungTotal(){
        let total = 0;

        $('#tabel-obat tbody .subtotal').each(function(){
            total += parseFloat($(this).val()) || 0;
        });

        let diskon = parseFloat($('#diskon').val()) || 0;

        total = total - diskon;
        if(total < 0) total = 0;

        $('#total').val(total);
    }

    // ============================
    // pilih obat
    // ============================
    $('#tabel-obat').on('change', '.obat', function(){

        let tr = $(this).closest('tr');

        let harga = $(this).find('option:selected').attr('data-harga');

        if(harga === undefined || harga === ''){
            harga = 0;
        }

        tr.find('.harga').val(harga);

        hitungBaris(tr);
    });


    // ============================
    // ubah qty
    // ============================
    $('#tabel-obat').on('input', '.qty', function(){
        let tr = $(this).closest('tr');
        hitungBaris(tr);
    });


    // ============================
    // diskon
    // ============================
    $('#diskon').on('keyup change', function(){
        hitungTotal();
    });


    // ============================
    // tambah baris
    // ============================
    $('#tambah-baris').on('click', function(){

        let row = $('#tabel-obat tbody tr:first').clone();

        row.find('select').val('');
        row.find('.harga').val('');
        row.find('.qty').val('');
        row.find('.subtotal').val('');

        $('#tabel-obat tbody').append(row);
    });


    // ============================
    // hapus baris
    // ============================
    $('#tabel-obat').on('click', '.hapus', function(){

        if($('#tabel-obat tbody tr').length > 1){
            $(this).closest('tr').remove();
            hitungTotal();
        }

    });

});
</script>
@endpush
