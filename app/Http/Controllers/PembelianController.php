<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\pembelian;
use App\Models\pembelian_detail;
use App\Models\tabel_obat;
use App\Models\tabel_supplier;

class PembelianController extends Controller
{
    public function index()
    {
        $data = pembelian::with([
            'supplier',
            'detail.obat'
        ])->get();

        return view('pembelian.index', compact('data'));
    }

public function create()
{
    $suppliers = \App\Models\tabel_suplier::all();
    $obats     = \App\Models\tabel_obat::all();

    $last = pembelian::orderBy('nota','desc')->first();

    if(!$last){
        $nota = 'NB001';
    }else{
        $no   = (int) substr($last->nota, 2);
        $nota = 'NB'.str_pad($no+1,3,'0',STR_PAD_LEFT);
    }

    return view('pembelian.create', compact('suppliers','obats','nota'));
}


public function store(Request $request)
{
    $request->validate([
        'nota'        => 'required|unique:pembelians,nota',
        'tgl_nota'    => 'required|date',
        'kd_supplier' => 'required',
        'kd_obat'     => 'required|array',
        'jumlah'      => 'required|array'
    ]);

    try{

        DB::beginTransaction();

        // header
        pembelian::create([
            'nota'        => $request->nota,
            'tgl_nota'    => $request->tgl_nota,
            'kd_supplier' => $request->kd_supplier,
            'diskon'      => $request->diskon ?? 0
        ]);

        // detail
        foreach($request->kd_obat as $i => $kd_obat){

            $qty = $request->jumlah[$i];

            if($qty <= 0) continue;

            pembelian_detail::create([
                'nota'   => $request->nota,
                'kd_obat'=> $kd_obat,
                'jumlah' => $qty
            ]);

            // update stok
            $obat = \App\Models\tabel_obat::where('kd_obat',$kd_obat)
                        ->lockForUpdate()
                        ->first();

            if($obat){
                $obat->update([
                    'stok' => $obat->stok + $qty
                ]);
            }
        }

        DB::commit();

        return redirect()
            ->route('pembelian.index')
            ->with('success','Pembelian berhasil disimpan');

    }catch(\Throwable $e){

        DB::rollBack();

        return back()
            ->withInput()
            ->with('error',$e->getMessage());
    }
}

        public function show($nota)
        {
            $pembelian = pembelian::with([
                'supplier',
                'detail.obat'
            ])->findOrFail($nota);

            return view('pembelian.show', compact('pembelian'));
        }


        public function getObatBySupplier($kd_supplier)
    {
        $obat = tabel_obat::where('kd_supplier', $kd_supplier)
            ->orderBy('nm_obat')
            ->get();

        return response()->json($obat);
    }

}
