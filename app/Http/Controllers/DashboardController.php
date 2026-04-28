<?php

namespace App\Http\Controllers;

use App\Models\tabel_obat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        return view('dashboard.index', compact('user'));
    }

    //role apoteker
        public function dashboardApoteker(Request $request)
        {
            if(Auth::user()->role != 'apoteker'){
                abort(403);
            }

            $cari = $request->input('q');

            if($cari){
                $obats = tabel_obat::where('nm_obat','like',"%".$cari."%")
                    ->orWhere('kd_obat','like',"%".$cari."%")
                    ->orWhere('jenis','like',"%".$cari."%")
                    ->orderBy('nm_obat')->get();
            }else{  
                $obats = tabel_obat::orderBy('nm_obat')->get();
            }

            $obatTerjual = DB::table('penjualan_details')
                ->join('tabel_obats', 'penjualan_details.kd_obat', '=', 'tabel_obats.kd_obat')
                ->select(
                    'tabel_obats.nm_obat',
                    DB::raw('SUM(penjualan_details.qty) as total_terjual')
                )
                ->groupBy('tabel_obats.nm_obat')
                ->orderByDesc('total_terjual')
                ->get();

            return view('dashboard.apoteker', compact('obats','obatTerjual'));
        }

        public function obatTerjual()
        {
            $obatTerjual = DB::table('penjualan_details')
                ->join('tabel_obats', 'penjualan_details.kd_obat', '=', 'tabel_obats.kd_obat')
                ->select(
                    'tabel_obats.nm_obat',
                    DB::raw('SUM(penjualan_details.qty) as total_terjual')
                )
                ->groupBy('tabel_obats.nm_obat')
                ->orderByDesc('total_terjual')
                ->get();

            return view('dashboard.obat-terjual', compact('obatTerjual'));
        }



    //role pelanggan
        public function dashboardPelanggan(Request $request)
        {
            $query = tabel_obat::query();

            if ($request->q) {
                $query->where('nm_obat', 'like', '%' . $request->q . '%');
            }

            $obats = $query->where("status","aktif")
            ->where('stok','>',0)
            ->where('tgl_kadaluarsa','>',date('Y-m-d'))
            ->orderBy('nm_obat')->get();

            return view('dashboard.pelanggan', compact('obats'));
        }

        public function detailObat($kd_obat)
        {
            $obat = \App\Models\tabel_obat::where('kd_obat', $kd_obat)->firstOrFail();

            return view('dashboard.detail-obat', compact('obat'));
        }

    }
