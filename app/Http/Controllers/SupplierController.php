<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\tabel_suplier;
use RealRashid\SweetAlert\Facades\Alert;

class SupplierController extends Controller
{
    /**
     * Menampilkan data supplier
     */
    public function index(Request $request)
    {
        $search = $request->q;

        $data = tabel_suplier::when($search, function ($query) use ($search) {
                    $query->where('kd_supplier', 'like', "%$search%")
                        ->orWhere('nm_supplier', 'like', "%$search%")
                        ->orWhere('alamat', 'like', "%$search%")
                        ->orWhere('kota', 'like', "%$search%")
                        ->orWhere('telpon', 'like', "%$search%");
                })
                ->orderBy('kd_supplier', 'asc')
                ->paginate(5)
                ->withQueryString();

        return view('supplier.index', compact('data', 'search'));
    }

    /**
     * Form tambah supplier
     */
    public function create()
    {
           $last = tabel_suplier::orderBy('kd_supplier', 'desc')->first();

            if (!$last) {
                $kode = 'SUP001';
            } else {
                $num = (int) substr($last->kd_supplier, 3);
                $kode = 'SUP' . str_pad($num + 1, 3, '0', STR_PAD_LEFT);
            }

            return view('supplier.create', compact('kode'));
    }

    /**
     * Simpan data supplier
     */
    public function store(Request $request)
    {
        $request->validate([
            'kd_supplier' => 'required|unique:tabel_supliers,kd_supplier',
            'nm_supplier' => 'required',
            'alamat'      => 'required',
            'kota'        => 'required',
            'telpon'      => 'required|digits_between:10,13',
        ]);

        tabel_suplier::create([
            'kd_supplier' => $request->kd_supplier,
            'nm_supplier' => $request->nm_supplier,
            'alamat'      => $request->alamat,
            'kota'        => $request->kota,
            'telpon'      => $request->telpon,
        ]);

//alert success
Alert::success('Success', 'Data supplier berhasil disimpan');

        return redirect()->route('supplier.index')
            ->with('success', 'Data supplier berhasil disimpan');
    }

    /**
     * Detail supplier
     */
    public function show(string $id)
    {
        $data = tabel_suplier::where('kd_supplier', $id)->firstOrFail();
        return view('supplier.show', compact('data'));
    }

    /**
     * Form edit supplier
     */
    public function edit(string $id)
    {
        $data = tabel_suplier::where('kd_supplier', $id)->firstOrFail();
        return view('supplier.edit', compact('data'));
    }

    /**
     * Update supplier
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'nm_supplier' => 'required',
            'alamat'      => 'required',
            'kota'        => 'required',
            'telpon'      => 'required',
        ]);

        tabel_suplier::where('kd_supplier', $id)->update([
            'nm_supplier' => $request->nm_supplier,
            'alamat'      => $request->alamat,
            'kota'        => $request->kota,
            'telpon'      => $request->telpon,
        ]);
Alert::success('Success', 'Data supplier berhasil diupdate');
        return redirect()->route('supplier.index')
            ->with('success', 'Data supplier berhasil diupdate');
    }

    /**
     * Hapus supplier
     */
    public function destroy(string $id)
    {
        tabel_suplier::where('kd_supplier', $id)->delete();

        Alert::success('Success', 'Data supplier berhasil dihapus');
        return redirect()->route('supplier.index')
            ->with('success', 'Data supplier berhasil dihapus');
    }

    /**
     * Untuk kebutuhan combobox / ajax
     */
    public function getSupplier()
    {
        return tabel_suplier::select('kd_supplier', 'nm_supplier')->get();
    }
}
