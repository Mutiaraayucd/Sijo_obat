@extends('main')

@section('content')

<div class="card">
    <div class="card-body">

        <h4 class="mb-3">Tambah Pembelian</h4>

        <form action="{{ route('pembelian.store') }}" method="POST">
            @csrf

            <div class="row mb-3">

                <div class="col-md-4">
                    <label>Nota</label>
                    <input type="text"
                           name="nota"
                           class="form-control"
                           value="{{ $nota }}"
                           readonly>
                </div>

                <div class="col-md-4">
                    <label>Tanggal</label>
                    <input type="date"
                           name="tgl_nota"
                           class="form-control"
                           required>
                </div>

                <div class="col-md-4">
                    <label>Supplier</label>
                    <select name="kd_supplier"
                            id="kd_supplier"
                            class="form-control"
                            required>
                        <option value="">-- pilih --</option>
                        @foreach($suppliers as $s)
                            <option value="{{ $s->kd_supplier }}">
                                {{ $s->nm_supplier }}
                            </option>
                        @endforeach
                    </select>
                </div>

            </div>

            <hr>

            <h6>Detail Obat</h6>

            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Obat</th>
                        <th width="120">Harga</th>
                        <th width="120">Jumlah</th>
                        <th width="150">Total</th>
                    </tr>
                </thead>

                <tbody id="obat-wrapper">
                    <tr>
                        <td colspan="4" class="text-center text-muted">
                            Silahkan pilih supplier terlebih dahulu
                        </td>
                    </tr>
                </tbody>
            </table>

            <div class="row mt-3">

                <div class="col-md-4">
                    <label>Diskon</label>
                    <input type="number"
                           name="diskon"
                           class="form-control"
                           value="0">
                </div>

                <div class="col-md-4">
                    <label>Total Pembayaran</label>
                    <input type="text"
                           id="total_pembayaran"
                           class="form-control"
                           value="0"
                           readonly>
                </div>

            </div>

            <div class="mt-4 text-end">
                <a href="{{ route('pembelian.index') }}" class="btn btn-secondary">
                    Kembali
                </a>
                <button type="submit" class="btn btn-success">
                    Simpan
                </button>
            </div>

        </form>

    </div>
</div>

@endsection


@push('scripts')
<script>
document.getElementById('kd_supplier').addEventListener('change', function(){

    let kd = this.value;
    let tbody = document.getElementById('obat-wrapper');

    tbody.innerHTML = '';

    if(kd === ''){
        tbody.innerHTML = `
            <tr>
                <td colspan="4" class="text-center text-muted">
                    Silahkan pilih supplier terlebih dahulu
                </td>
            </tr>
        `;
        return;
    }

    fetch('/get-obat-by-supplier/' + kd)
        .then(res => res.json())
        .then(data => {

            tbody.innerHTML = '';

            if(data.length === 0){
                tbody.innerHTML = `
                    <tr>
                        <td colspan="4" class="text-center text-muted">
                            Tidak ada obat untuk supplier ini
                        </td>
                    </tr>
                `;
                return;
            }

            data.forEach(o => {

                let row = `
                    <tr>
                        <td>
                            ${o.nm_obat}
                            <input type="hidden" name="kd_obat[]" value="${o.kd_obat}">
                            <input type="hidden" class="harga" value="${o.harga_beli}">
                        </td>
                        <td>
                            Rp ${Number(o.harga_beli).toLocaleString('id-ID')}
                        </td>
                        <td>
                            <input type="number"
                                   name="jumlah[]"
                                   class="form-control jumlah"
                                   value="0"
                                   min="0">
                        </td>
                        <td>
                            <input type="text"
                                   class="form-control subtotal"
                                   value="0"
                                   readonly>
                        </td>
                    </tr>
                `;

                tbody.insertAdjacentHTML('beforeend', row);
            });

            hitungTotal();
        });

});


document.addEventListener('input', function(e){

    if(e.target.classList.contains('jumlah')){

        let row   = e.target.closest('tr');
        let harga = row.querySelector('.harga').value;
        let qty   = e.target.value;

        let subtotal = harga * qty;

        row.querySelector('.subtotal').value =
            subtotal.toLocaleString('id-ID');

        hitungTotal();
    }

});


function hitungTotal(){

    let total = 0;

    document.querySelectorAll('.subtotal').forEach(function(el){

        let val = el.value.replace(/\./g,'').replace(/,/g,'');

        total += Number(val);
    });

    document.getElementById('total_pembayaran').value =
        total.toLocaleString('id-ID');
}
</script>
@endpush
