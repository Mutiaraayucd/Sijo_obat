<?php

namespace App\Http\Controllers;

use App\Models\penjualan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use App\Models\penjualan_detail;
use App\Models\tabel_obat;
use App\Models\tabel_pelanggan;
use RealRashid\SweetAlert\Facades\Alert;

class PenjualanController extends Controller
{
    // ===============================
    // LIST
    // ===============================
    public function index()
    {
        $data = penjualan::with('pelanggan')->get();
        return view('penjualan.index', compact('data'));
    }

    // ===============================
    // FORM TAMBAH
    // ===============================
    public function create()
    {
        $pelanggan = tabel_pelanggan::all();
        $obats     = tabel_obat::where('status','aktif')->get();

        // ambil dari HEADER (penjualans)
        $last = penjualan::orderBy('nota','desc')->first();

        if(!$last){
            $nota = 'NJ001';
        }else{
            $no   = (int) substr($last->nota, 2);
            $nota = 'NJ'.str_pad($no+1,3,'0',STR_PAD_LEFT);
        }

        return view('penjualan.create', compact('pelanggan','obats','nota'));
    }

    // ===============================
    // SIMPAN
    // ===============================
        public function store(Request $request)
        {
            $request->validate([
                'nota'         => 'required|unique:penjualans,nota',
                'tgl_nota'     => 'required|date',
                'kd_pelanggan' => 'required',
                'kd_obat'      => 'required|array',
                'qty'          => 'required|array',
                'total'        => 'required|numeric'
            ]);

            try {

                DB::beginTransaction();

                $total_harga = 0;

                foreach ($request->kd_obat as $i => $kd_obat) {

                    $qty = isset($request->qty[$i]) ? (int)$request->qty[$i] : 0;

                    if (empty($kd_obat) || $qty <= 0) {
                        continue;
                    }

                    $obat = tabel_obat::where('kd_obat', $kd_obat)->first();

                    if (!$obat) {
                        continue;
                    }

                    $total_harga += $obat->harga_jual * $qty;
                }

                penjualan::create([
                    'nota'             => $request->nota,
                    'tgl_nota'         => $request->tgl_nota,
                    'kd_pelanggan'     => $request->kd_pelanggan,
                    'diskon'           => $request->diskon ?? 0,
                    'total_harga'      => $total_harga,
                    'total_pembayaran' => $request->total
                ]);

                foreach ($request->kd_obat as $i => $kd_obat) {

                    $qty = isset($request->qty[$i]) ? (int)$request->qty[$i] : 0;

                    if (empty($kd_obat) || $qty <= 0) {
                        continue;
                    }

                    $obat = tabel_obat::where('kd_obat', $kd_obat)
                                    ->lockForUpdate()
                                    ->first();

                    if (!$obat) {
                        continue;
                    }

                    $subtotal = $obat->harga_jual * $qty;

                    penjualan_detail::create([
                        'nota'     => $request->nota,
                        'kd_obat'  => $kd_obat,
                        'harga'    => $obat->harga_jual,
                        'qty'      => $qty,
                        'subtotal' => $subtotal
                    ]);

                    $obat->update([
                        'stok' => $obat->stok - $qty
                    ]);
                }

                DB::commit();

            } catch (\Throwable $e) {

                DB::rollBack();
                Alert::error('Error', 'Terjadi kesalahan: '.$e->getMessage());
                return back();
            }

            return redirect()->route('penjualan.index')
                ->with('success','Data penjualan berhasil ditambahkan');
        }


    // ===============================
    // EDIT (HEADER)
    // ===============================
    public function edit($id)
    {
        $penjualan = penjualan::findOrFail($id);
        $pelanggan = tabel_pelanggan::all();

        return view('penjualan.edit', compact('penjualan','pelanggan'));
    }

    // ===============================
    // UPDATE (HEADER)
    // ===============================
    public function update(Request $request, $id)
    {
        $penjualan = penjualan::findOrFail($id);

        $request->validate([
            'tgl_nota'           => 'required|date',
            'kd_pelanggan'       => 'required',
            'diskon'             => 'nullable|numeric',
            // 'total_pembayaran'   => 'required|numeric'
        ]);


            $diskon = $request->diskon ?? 0;

            // 🔥 hitung ulang total pembayaran
            $total_pembayaran = $penjualan->total_harga - $diskon;

            if ($total_pembayaran < 0) {
                $total_pembayaran = 0;
            }


        $penjualan->update([
            'tgl_nota'          => $request->tgl_nota,
            'kd_pelanggan'      => $request->kd_pelanggan,
            'diskon'            => $diskon,
            'total_pembayaran'  => $total_pembayaran
        ]);

        return redirect()->route('penjualan.index')
            ->with('success','Data penjualan berhasil diperbarui');
    }


    // ===============================
    // HAPUS
    // ===============================
    public function destroy($id)
    {
        DB::transaction(function () use ($id){

            $penjualan = penjualan::findOrFail($id);

            $details = penjualan_detail::where('nota',$penjualan->nota)->get();

            foreach($details as $d){

                $obat = tabel_obat::where('kd_obat',$d->kd_obat)->first();

                if($obat){
                    $obat->update([
                        'stok' => $obat->stok + $d->qty
                    ]);
                }
            }

            penjualan_detail::where('nota',$penjualan->nota)->delete();
            $penjualan->delete();
        });

        return redirect()->route('penjualan.index')
            ->with('success','Data penjualan berhasil dihapus');
    }

            public function show($id)
        {
            $penjualan = penjualan::with([
                'pelanggan',
                'detail.obat'
            ])
            ->where('nota',$id)
            ->firstOrFail();

            return view('penjualan.show', compact('penjualan'));
        }
        // ===============================
        // LAPORAN PENJUALAN
        // ===============================
        public function laporanPenjualan(Request $request)
        {
            $query = penjualan::query();

            if ($request->from && $request->to) {
                $query->whereBetween('tgl_nota', [
                    $request->from,
                    $request->to
                ]);
            }

            $penjualans = $query->orderBy('tgl_nota','desc')->get();

            $total = $penjualans->sum('total_harga');

            return view('laporan.penjualan', compact('penjualans','total'));
        }

}


