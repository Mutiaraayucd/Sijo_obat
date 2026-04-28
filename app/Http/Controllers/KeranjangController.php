<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Keranjang;
use App\Models\penjualan;
use App\Models\penjualan_detail;
use App\Models\tabel_obat;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;

class KeranjangController extends Controller
{
    // ==============================
    // TAMPIL KERANJANG
    // ==============================
    public function index()
    {
        $user = auth()->user();

        if (!$user->pelanggan) {
            abort(403, 'Akses hanya untuk pelanggan');
        }

        $keranjang = Keranjang::with('obat')
            ->where('kd_pelanggan', $user->pelanggan->kd_pelanggan)
            ->get();

        return view('pelanggan.checkout', compact('keranjang'));
    }

    // ==============================
    // TAMBAH KE KERANJANG
    // ==============================
    public function tambah($kd_obat)
    {
        $user = auth()->user();

        if (!$user->pelanggan) {
            abort(403, 'Akses hanya untuk pelanggan');
        }

        $pelanggan = $user->pelanggan;
        $obat = tabel_obat::where('kd_obat', $kd_obat)->first();

        if (!$obat) {
            Alert::error('Obat tidak ditemukan');
            return back();
        }

        $keranjang = Keranjang::where('kd_pelanggan', $pelanggan->kd_pelanggan)
            ->where('kd_obat', $kd_obat)
            ->first();

        if ($keranjang) {

            if ($keranjang->qty + 1 > $obat->stok) {
                Alert::error('Stok tidak mencukupi');
                return back();
            }

            $keranjang->increment('qty');

        } else {

            if ($obat->stok < 1) {
                Alert::error('Stok habis');
                return back();
            }

            Keranjang::create([
                'kd_pelanggan' => $pelanggan->kd_pelanggan,
                'kd_obat'      => $kd_obat,
                'qty'          => 1
            ]);
        }

        Alert::success('Berhasil ditambahkan ke keranjang');
        return back();
    }

    // ==============================
    // UPDATE QTY
    // ==============================
    public function updateQty(Request $request)
    {
        foreach ($request->qty as $id => $qty) {

            $item = Keranjang::find($id);

            if (!$item) continue;

            $stok = $item->obat->stok;

            if ($qty > $stok) {
                return back()->with(
                    'error',
                    'Qty melebihi stok untuk ' . $item->obat->nm_obat
                );
            }

            $item->update(['qty' => $qty]);
        }

        return back()->with('success', 'Jumlah berhasil diperbarui');
    }

    // ==============================
    // CHECKOUT
    // ==============================
    public function checkout(Request $request)
    {
        $user = auth()->user();

        if (!$user->pelanggan) {
            abort(403, 'Akses hanya untuk pelanggan');
        }

        if (!$request->items) {
            Alert::error('Pilih obat terlebih dahulu');
            return back();
        }

        $pelanggan = $user->pelanggan->kd_pelanggan;

        try {

            DB::beginTransaction();

            // Generate Nota
            $last = penjualan::orderBy('nota', 'desc')->first();

            if (!$last) {
                $nota = 'NJ001';
            } else {
                $no   = (int) substr($last->nota, 2);
                $nota = 'NJ' . str_pad($no + 1, 3, '0', STR_PAD_LEFT);
            }

            $total = 0;

            $items = Keranjang::whereIn('id', $request->items)->get();

            foreach ($items as $item) {

                $obat = tabel_obat::where('kd_obat', $item->kd_obat)
                    ->lockForUpdate()
                    ->first();

                if ($item->qty > $obat->stok) {
                    return back()->with(
                        'error',
                        'Stok ' . $obat->nm_obat . ' tidak cukup'
                    );
                }

                $total += $obat->harga_jual * $item->qty;
            }

            // Simpan header
            penjualan::create([
                'nota'              => $nota,
                'tgl_nota'          => now(),
                'kd_pelanggan'      => $pelanggan,
                'diskon'            => 0,
                'status'            => 'proses',
                'total_harga'       => $total,
                'total_pembayaran'  => $total
            ]);

            // Simpan detail + kurangi stok
            foreach ($items as $item) {

                $obat = tabel_obat::where('kd_obat', $item->kd_obat)
                    ->lockForUpdate()
                    ->first();

                penjualan_detail::create([
                    'nota'     => $nota,
                    'kd_obat'  => $item->kd_obat,
                    'harga'    => $obat->harga_jual,
                    'qty'      => $item->qty,
                    'subtotal' => $obat->harga_jual * $item->qty
                ]);

                $obat->decrement('stok', $item->qty);
            }

            Keranjang::whereIn('id', $request->items)->delete();

            DB::commit();

            Alert::success('Checkout berhasil');
            return redirect()->route('keranjang.index');

        } catch (\Throwable $e) {

            DB::rollBack();
            Alert::error('Terjadi kesalahan');
            return back();
        }
    }
}
