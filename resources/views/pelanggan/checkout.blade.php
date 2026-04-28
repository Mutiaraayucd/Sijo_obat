@extends('main')

@section('content')

    <style>
        .qty-wrapper {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }

        .qty-input {
            width: 55px;
            text-align: center;
            border-radius: 6px;
            border: 1px solid #ccc;
        }

        .btn-qty {
            width: 36px;
            height: 36px;
            border: none;
            border-radius: 50%;
            background: #16a7d4;
            color: white;
            font-size: 18px;
            cursor: pointer;
        }

        .btn-qty:hover {
            background: #128ab0;
        }
    </style>

    <div class="container">

        <h4 class="mb-4">Keranjang Saya</h4>

        @if ($keranjang->count() > 0)
            <form action="{{ route('keranjang.checkout') }}" method="POST">
                @csrf

                <table class="table table-bordered text-center align-middle">
                    <thead>
                        <tr>
                            <th>Pilih</th>
                            <th>Nama</th>
                            <th>Harga</th>
                            <th width="150">Qty</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>

                        @foreach ($keranjang as $item)
                            <tr>
                                <td>
                                    <input type="checkbox" class="pilih-item" name="items[]" value="{{ $item->id }}"
                                        data-harga="{{ $item->obat->harga_jual }}">
                                </td>

                                <td>{{ $item->obat->nm_obat }}</td>

                                <td>
                                    Rp {{ number_format($item->obat->harga_jual, 0, ',', '.') }}
                                </td>

                                <td>
                                    <div class="qty-wrapper">

                                        <button type="button" class="btn-qty minus"
                                            data-id="{{ $item->id }}">−</button>

                                        <input type="number" class="qty-input" data-id="{{ $item->id }}"
                                            value="{{ $item->qty }}" min="1">

                                        <button type="button" class="btn-qty plus" data-id="{{ $item->id }}">+</button>
                                    </div>
                                </td>

                                <td class="subtotal">
                                    {{ number_format($item->obat->harga_jual * $item->qty, 0, ',', '.') }}
                                </td>
                            </tr>
                        @endforeach

                    </tbody>
                </table>

                <div class="text-end">
                    <h5>Total Dipilih:</h5>
                    <h4>Rp <span id="total">0</span></h4>

                    <button class="btn btn-success mt-2" type="submit">
                        Checkout
                    </button>
                </div>

            </form>
        @else
            <p>Keranjang kosong</p>
        @endif

    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {

            function hitungTotal() {
                let total = 0;

                document.querySelectorAll('.pilih-item:checked').forEach(cb => {
                    let row = cb.closest('tr');
                    let harga = parseFloat(cb.dataset.harga);
                    let qty = parseInt(row.querySelector('.qty-input').value);
                    total += harga * qty;
                });

                document.getElementById('total').innerText =
                    total.toLocaleString('id-ID');
            }


            // ================= UPDATE QTY KE DATABASE =================
            function updateQty(id, qty, row) {

                fetch("{{ route('keranjang.updateQtyAjax') }}", {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json",
                            "X-CSRF-TOKEN": "{{ csrf_token() }}"
                        },
                        body: JSON.stringify({
                            id: id,
                            qty: qty
                        })
                    })
                    .then(res => res.json())
                    .then(data => {

                        if (data.error) {
                            // alert(data.error);
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: data.error,
                                confirmButtonColor: '#16a7d4'
                            });
                            return;
                        }

                        // update subtotal
                        row.querySelector('.subtotal').innerText =
                            parseInt(data.subtotal).toLocaleString('id-ID');

                        hitungTotal();
                    });
            }


            // ================= CHECKBOX =================
            document.querySelectorAll('.pilih-item').forEach(cb => {
                cb.addEventListener('change', hitungTotal);
            });


            // ================= PLUS =================
            document.querySelectorAll('.plus').forEach(btn => {
                btn.onclick = function() {

                    let row = this.closest('tr');
                    let input = row.querySelector('.qty-input');

                    input.value = parseInt(input.value) + 1;

                    updateQty(this.dataset.id, input.value, row);
                }
            });


            // ================= MINUS =================
            document.querySelectorAll('.minus').forEach(btn => {
                btn.onclick = function() {

                    let row = this.closest('tr');
                    let input = row.querySelector('.qty-input');

                    if (input.value > 1) {
                        input.value = parseInt(input.value) - 1;
                        updateQty(this.dataset.id, input.value, row);
                    }
                }
            });


            // ================= ENTER UPDATE =================
            document.querySelectorAll('.qty-input').forEach(input => {
                input.addEventListener('keydown', function(e) {
                    if (e.key === 'Enter') {
                        e.preventDefault();

                        let row = this.closest('tr');
                        updateQty(this.dataset.id, this.value, row);
                    }
                });
            });


            // hitung saat load
            hitungTotal();

        });
    </script>

@endsection
