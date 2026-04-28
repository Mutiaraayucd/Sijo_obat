<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class penjualan_detail extends Model
{
    protected $table = 'penjualan_details';

    protected $fillable = [
        'nota',
        'kd_obat',
        'harga',
        'qty',
        'subtotal'
    ];

    // relasi ke header
    public function penjualan()
    {
        return $this->belongsTo(
            \App\Models\penjualan::class,
            'nota',
            'nota'
        );
    }

    public function obat()
    {
        return $this->belongsTo(
            \App\Models\tabel_obat::class,
            'kd_obat',
            'kd_obat'
        );
    }
}
