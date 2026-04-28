<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Apoteker;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use RealRashid\SweetAlert\Facades\Alert;

class ApotekerController extends Controller
{
    
public function index()
    {
        $data = Apoteker::with('user')->get();

        return view('admin.apoteker.index', compact('data'));
    }

    public function create()
    {
        return view('admin.apoteker.create');
    }

    public function store(Request $request)
    {
        
        $validator=Validator::make($request->all(), [
            'name'          => 'required|string|max:255',
            'email'         => 'required|email|unique:users,email',
            'password'      => 'required|min:6',
            'nama_apoteker' => 'required|string|max:255',
            'no_telepon'    => 'nullable|numeric',
            'alamat'        => 'nullable|string',
        ]);
        if ($validator->fails()) {
            Alert::error('Error', 'Terjadi kesalahan saat menambahkan data apoteker: ' . $validator->errors()->first());
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // simpan user
        try {
            //code...

             $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'apoteker',
        ]);

        // simpan data apoteker
        Apoteker::create([
            'user_id'       => $user->id,
            'nama_apoteker' => $request->nama_apoteker,
            'no_telepon'    => $request->no_telepon,
            'alamat'        => $request->alamat,

        ]);

        Alert::success('Success', 'Data apoteker berhasil ditambahkan');
        return redirect()->route('apoteker.index')
            ->with('success', 'Data apoteker berhasil ditambahkan');
        } catch (\Throwable $th) {
            Alert::error('Error', 'Terjadi kesalahan saat menambahkan data apoteker: ' . $th->getMessage());
            return redirect()->back()->withInput();
        }
       
    }

    public function edit($id)
    {
        $data = Apoteker::with('user')->findOrFail($id);

        return view('admin.apoteker.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $apoteker = Apoteker::with('user')->findOrFail($id);

        $validator=Validator::make($request->all(), [
            'name'          => 'required|string|max:255',
            'email'         => 'required|email|unique:users,email,' . $apoteker->user_id,
            'nama_apoteker' => 'required|string|max:255',
            'no_telepon'    => 'nullable|numeric',
            'alamat'        => 'nullable|string',
        ]);
        if ($validator->fails()) {
            Alert::error('Error', 'Terjadi kesalahan saat memperbarui data apoteker: ' . $validator->errors()->first());
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // update user
        $apoteker->user->update([
            'name'  => $request->name,
            'email' => $request->email,
        ]);

        // update data apoteker
        $apoteker->update([
            'nama_apoteker' => $request->nama_apoteker,
            'no_telepon'    => $request->no_telepon,
            'alamat'        => $request->alamat,
        ]);
Alert::success('Success', 'Data apoteker berhasil diperbarui');
        return redirect()->route('apoteker.index')
            ->with('success', 'Data apoteker berhasil diperbarui');
    }

    public function destroy($id)
    {
        Alert::success('Success', 'Data apoteker berhasil dihapus');
        $apoteker = Apoteker::with('user')->findOrFail($id);

        // hapus user (karena FK cascade, apotekers ikut terhapus)
        $apoteker->user->delete();

        return redirect()->route('apoteker.index')
            ->with('success', 'Data apoteker berhasil dihapus');
    }

    
}
