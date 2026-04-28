<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Keranjang extends Model
{
    protected $table = 'keranjangs';
    protected $primaryKey = 'id';
    protected $fillable = ['kd_pelanggan', 'kd_obat', 'qty'];

    public function pelanggan()
    {
        return $this->belongsTo(tabel_pelanggan::class, 'kd_pelanggan', 'kd_pelanggan');
    }

    public function obat()
    {
        return $this->belongsTo(tabel_obat::class, 'kd_obat', 'kd_obat');
    }
}
