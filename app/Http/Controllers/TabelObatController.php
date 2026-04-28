<?php

namespace App\Http\Controllers;

use App\Models\tabel_obat;
use App\Models\tabel_suplier;
use App\Models\TabelObat;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;
use Carbon\Carbon;


class TabelObatController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = tabel_obat::all();
        return view('obat.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $suppliers = tabel_suplier::orderBy('nm_supplier','asc')->get();
        // ambil kode terakhir
        $last = tabel_obat::orderBy('kd_obat','desc')->first();

        if ($last) {
            $lastNumber = (int) substr($last->kd_obat, 3);
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }

        $kode = 'OBT' . str_pad($newNumber, 3, '0', STR_PAD_LEFT);

        return view('obat.create', compact('suppliers','kode'));    
        }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'kd_obat'    => 'required|unique:tabel_obats,kd_obat',
            'nm_obat'    => 'required',
            'jenis'      => 'required',
            'satuan'     => 'required',
            'harga_beli' => 'required|numeric',
            'harga_jual' => 'required|numeric',
            'stok'       => 'required|integer',
            'kd_supplier'=> 'required',
        ]);

        tabel_obat::create($request->all());
Alert::success('Success', 'Data obat berhasil ditambahkan');
        return redirect()->route('obat.index')
            ->with('success', 'Data obat berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        // $id = kd_obat
        $data = tabel_obat::where('kd_obat', $id)->firstOrFail();
        return view('obat.show', compact('data'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $data = tabel_obat::where('kd_obat', $id)->firstOrFail();
        return view('obat.edit', compact('data'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'nm_obat'    => 'required',
            'jenis'      => 'required',
            'satuan'     => 'required',
            'harga_beli' => 'required|numeric',
            'harga_jual' => 'required|numeric',
            'stok'       => 'required|integer',
            'tgl_kadaluarsa' => 'required|date',
            'kd_supplier'=> 'required',
            'status'      => 'required|in:aktif,nonaktif',
        ]);

        tabel_obat::where('kd_obat', $id)->update([
            'nm_obat'     => $request->nm_obat,
            'jenis'       => $request->jenis,
            'satuan'      => $request->satuan,
            'harga_beli'  => $request->harga_beli,
            'harga_jual'  => $request->harga_jual,
            'stok'        => $request->stok,
            'tgl_kadaluarsa' => $request->tgl_kadaluarsa,
            'kd_supplier' => $request->kd_supplier,
            'status'      => $request->status,
        ]);
Alert::success('Success', 'Data obat berhasil diupdate');
        return redirect()->route('obat.index')
            ->with('success', 'Data obat berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        tabel_obat::where('kd_obat', $id)->delete();
Alert::success('Success', 'Data obat berhasil dihapus');
        return redirect()->route('obat.index')
            ->with('success', 'Data obat berhasil dihapus');
    }

    public function toggleStatus($id)
    {
        $obat = tabel_obat::where('kd_obat', $id)->firstOrFail();

        // Toggle status
        $obat->status = ($obat->status === 'aktif') ? 'nonaktif' : 'aktif';
        $obat->save();

        Alert::success('Success', 'Status obat berhasil diubah');
        return redirect()->route('obat.index')
            ->with('success', 'Status obat berhasil diubah');
    }

    public function hampirKadaluarsa() {
        
            $today = Carbon::today();
    $batas = Carbon::today()->addDays(90);

        $data = tabel_obat::whereBetween('tgl_kadaluarsa', [$today, $batas])->get();
        return view('obat.hampir_kadaluarsa', compact('data'));
        
    }

    public function kadaluarsa()
    {
        $data = tabel_obat::where('tgl_kadaluarsa', '<', now())
                    ->get();

        return view('obat.kadaluarsa', compact('data'));
    }

        public function indexPelanggan()
    {
        $obats = tabel_obat::where('status', 'aktif')
                    ->orderBy('nm_obat')
                    ->get();

        return view('pelanggan.dashboard', compact('obats'));
    }

}
