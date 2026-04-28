<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Seed Tabel Users (Admin, Apoteker, Pelanggan)
        for ($i = 1; $i <= 20; $i++) {
            DB::table('users')->insert([
                'name' => "User $i",
                'email' => "user$i@gmail.com",
                'password' => Hash::make('password'),
                'role' => $i == 1 ? 'admin' : ($i <= 5 ? 'apoteker' : 'pelanggan'),
                'created_at' => now(),
            ]);
        }

        // 2. Seed Tabel Suppliers
        for ($i = 1; $i <= 20; $i++) {
            DB::table('tabel_supliers')->insert([
                'kd_supplier' => 'SUP' . str_pad($i, 3, '0', STR_PAD_LEFT),
                'nm_supplier' => "Supplier $i",
                'alamat' => "Alamat Supplier $i",
                'kota' => "Kota $i",
                'telpon' => "081234567$i",
                'created_at' => now(),
            ]);
        }

        // 3. Seed Tabel Pelanggans
        for ($i = 1; $i <= 20; $i++) {
            DB::table('tabel_pelanggans')->insert([
                'kd_pelanggan' => 'CUST' . str_pad($i, 3, '0', STR_PAD_LEFT),
                'nm_pelanggan' => "Pelanggan $i",
                'alamat' => "Alamat Pelanggan $i",
                'kota' => "Kota $i",
                'telpon' => "089987654$i",
                'created_at' => now(),
            ]);
        }

        // 4. Seed Tabel Obats
        for ($i = 1; $i <= 20; $i++) {
            DB::table('tabel_obats')->insert([
                'kd_obat' => 'OBT' . str_pad($i, 3, '0', STR_PAD_LEFT),
                'nm_obat' => "Obat Nomor $i",
                'jenis' => "Tablet",
                'satuan' => "Strip",
                'harga_beli' => 10000 + ($i * 1000),
                'harga_jual' => 15000 + ($i * 1000),
                'stok' => rand(10, 100),
                'kd_supplier' => 'SUP' . str_pad(rand(1, 20), 3, '0', STR_PAD_LEFT),
                'tgl_kadaluarsa' => '2028-01-01',
                'status' => 'aktif',
                'created_at' => now(),
            ]);
        }

        // 5. Seed Transaksi Pembelian & Penjualan
        for ($i = 1; $i <= 20; $i++) {
            $nota_beli = "NB" . str_pad($i, 3, '0', STR_PAD_LEFT);
            $nota_jual = "NJ" . str_pad($i, 3, '0', STR_PAD_LEFT);

            // Pembelian
            DB::table('pembelians')->insert([
                'nota' => $nota_beli,
                'tgl_nota' => now(),
                'kd_supplier' => 'SUP' . str_pad(rand(1, 20), 3, '0', STR_PAD_LEFT),
                'diskon' => 0,
                'created_at' => now(),
            ]);

            DB::table('pembelian_details')->insert([
                'nota' => $nota_beli,
                'kd_obat' => 'OBT' . str_pad(rand(1, 20), 3, '0', STR_PAD_LEFT),
                'jumlah' => rand(1, 5),
                'created_at' => now(),
            ]);

            // Penjualan
            DB::table('penjualans')->insert([
                'nota' => $nota_jual,
                'tgl_nota' => now(),
                'kd_pelanggan' => 'CUST' . str_pad(rand(1, 20), 3, '0', STR_PAD_LEFT),
                'diskon' => 0,
                'created_at' => now(),
            ]);

            DB::table('penjualan_details')->insert([
                'nota' => $nota_jual,
                'kd_obat' => 'OBT' . str_pad(rand(1, 20), 3, '0', STR_PAD_LEFT),
                'jumlah' => rand(1, 5),
                'created_at' => now(),
            ]);
        }
    }
}