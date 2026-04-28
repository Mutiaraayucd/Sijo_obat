<?php

namespace App\Http\Controllers;

use App\Models\tabel_obat;
use Illuminate\Http\Request;
use App\Models\tabel_pelanggan;
use App\Models\User;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use RealRashid\SweetAlert\Facades\Alert;

class PelangganController extends Controller
{

    /* =========================================================
    | REGISTER PELANGGAN (dari halaman login)
    ========================================================= */
    public function register()
    {
        $last = tabel_pelanggan::orderBy('kd_pelanggan','desc')->first();

        if(!$last){
            $kd_pelanggan = 'CUST001';
        }else{
            $no = (int) substr($last->kd_pelanggan, 4);
            $kd_pelanggan = 'CUST'.str_pad($no+1,3,'0',STR_PAD_LEFT);
        }

        return view('auth.register', compact('kd_pelanggan'));
    }

    public function registerStore(Request $request)
    {
        $request->validate([
            'kd_pelanggan' => 'required|unique:tabel_pelanggans,kd_pelanggan',
            'nm_pelanggan' => 'required',
            'alamat'       => 'required',
            'kota'         => 'required',
            'telpon'       => 'required',
            'email'        => 'required|email|unique:users,email',
            'password'     => 'required|confirmed|min:6',
        ]);

        // simpan user
        $user = User::create([
            'name'     => $request->nm_pelanggan,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'pelanggan',
        ]);

        // simpan pelanggan
        tabel_pelanggan::create([
            'kd_pelanggan' => $request->kd_pelanggan,
            'nm_pelanggan' => $request->nm_pelanggan,
            'alamat'       => $request->alamat,
            'kota'         => $request->kota,
            'telpon'       => $request->telpon,
            'id_user'      => $user->id,
        ]);

        Alert::success('Berhasil','Registrasi berhasil, silakan login');

        return redirect()->route('login');
    }



    /* =========================================================
    | CRUD OLEH ADMIN
    ========================================================= */

public function index(Request $request)
{
    $query = tabel_pelanggan::with('user');

    if ($request->q) {
        $query->where(function($q) use ($request) {
            $q->where('kd_pelanggan', 'like', '%' . $request->q . '%')
              ->orWhere('nm_pelanggan', 'like', '%' . $request->q . '%')
              ->orWhere('alamat', 'like', '%' . $request->q . '%')
              ->orWhere('kota', 'like', '%' . $request->q . '%')
              ->orWhere('telpon', 'like', '%' . $request->q . '%');
        });
    }

    $pelanggans = $query->paginate(5)->withQueryString();

    return view('pelanggan.index', compact('pelanggans'));
}


    public function create()
    {
        $last = tabel_pelanggan::orderBy('kd_pelanggan','desc')->first();

        if(!$last){
            $kd_pelanggan = 'CUST001';
        }else{
            $no = (int) substr($last->kd_pelanggan, 4);
            $kd_pelanggan = 'CUST'.str_pad($no+1,3,'0',STR_PAD_LEFT);
        }

        return view('pelanggan.create', compact('kd_pelanggan'));
    }

    public function store(Request $request)
    {
        $validation = Validator::make($request->all(),[
            'kd_pelanggan' => 'required|unique:tabel_pelanggans,kd_pelanggan',
            'nm_pelanggan' => 'required',
            'alamat'       => 'required',
            'kota'         => 'required',
            'telpon'       => 'required|numeric',
            'email'        => 'required|email|unique:users,email'
        ]);

        if ($validation->fails()) {
            Alert::error('Error', $validation->errors()->first());
            return back()->withErrors($validation)->withInput();
        }

        // buat user
        $user = User::create([
            'name'     => $request->nm_pelanggan,
            'email'    => $request->email,
            'password' => Hash::make('password'), // default
            'role'     => 'pelanggan'
        ]);

        tabel_pelanggan::create([
            'kd_pelanggan' => $request->kd_pelanggan,
            'nm_pelanggan' => $request->nm_pelanggan,
            'alamat'       => $request->alamat,
            'kota'         => $request->kota,
            'telpon'       => $request->telpon,
            'id_user'      => $user->id,
        ]);

        Alert::success('Berhasil','Data pelanggan berhasil ditambahkan');

        return redirect()->route('pelanggan.index');
    }

    public function edit($id)
    {
        $pelanggan = tabel_pelanggan::with('user')->findOrFail($id);
        return view('pelanggan.edit', compact('pelanggan'));
    }

    public function update(Request $request, $id)
    {
        $pelanggan = tabel_pelanggan::with('user')->findOrFail($id);

        $validation = Validator::make($request->all(),[
            'nm_pelanggan' => 'required',
            'alamat'       => 'required',
            'kota'         => 'required',
            'telpon'       => 'required|numeric',
            'email'        => 'required|email|unique:users,email,'.$pelanggan->id_user
        ]);

        if ($validation->fails()) {
            Alert::error('Error', $validation->errors()->first());
            return back()->withErrors($validation)->withInput();
        }

        // update / buat user jika belum ada
        if($pelanggan->user == null){

            $user = User::create([
                'name'     => $request->nm_pelanggan,
                'email'    => $request->email,
                'password' => Hash::make('password'),
                'role'     => 'pelanggan'
            ]);

            $pelanggan->update([
                'id_user' => $user->id
            ]);

        }else{

            $pelanggan->user->update([
                'name'  => $request->nm_pelanggan,
                'email' => $request->email,
            ]);
        }

        $pelanggan->update([
            'nm_pelanggan' => $request->nm_pelanggan,
            'alamat'       => $request->alamat,
            'kota'         => $request->kota,
            'telpon'       => $request->telpon,
        ]);

        Alert::success('Berhasil','Data pelanggan berhasil diperbarui');

        return redirect()->route('pelanggan.index');
    }

    public function destroy($id)
    {
        $pelanggan = tabel_pelanggan::with('user')->findOrFail($id);

        if($pelanggan->user){
            $pelanggan->user->delete();
        }

        $pelanggan->delete();

        Alert::success('Berhasil','Data pelanggan berhasil dihapus');

        return redirect()->route('pelanggan.index');
    }

     public function detail_obat(string $id)
    {
        // $id = kd_obat
        $data = tabel_obat::where('kd_obat', $id)->firstOrFail();
        return view('obat.show', compact('data'));
    }
        
}
