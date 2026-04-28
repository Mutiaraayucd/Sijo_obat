<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator as FacadesValidator;
use RealRashid\SweetAlert\Facades\Alert;

class AuthController extends Controller
{
    public function login()
    {
        return view('login');
    }

    public function loginAction(Request $request)
    {
        $validator = FacadesValidator::make($request->all(), [
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if ($validator->fails()) {
            Alert::error('Gagal', $validator->messages());
            return redirect()->back()->withInput();
        }

        $credentials = [
            'email'    => $request->email,
            'password' => $request->password,
        ];

        try {

            if (Auth::attempt($credentials)) {

                $request->session()->regenerate();

                $user = Auth::user();

                Alert::success('Success', 'Login berhasil')->flash();

                // =========================
                // redirect sesuai role
                // =========================
                if ($user->role == 'admin') {
                    return redirect()->route('dashboard');
                }

                if ($user->role == 'apoteker') {
                    return redirect()->route('dashboard.apoteker');
                }

                // pelanggan tidak masuk dashboard
                if ($user->role == 'pelanggan') {
                    return redirect()->route('dashboard.pelanggan');
                }
                // fallback
                Auth::logout();
                return redirect()->route('login');

            } else {

                Alert::error('Gagal', 'Email atau password salah');
                return back();

            }

        } catch (\Throwable $th) {

            Alert::error('Gagal', $th->getMessage());
            return back();

        }
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        Alert::success('Success', 'Logout berhasil')->flash();

        return redirect()->route('login');
    }
}
