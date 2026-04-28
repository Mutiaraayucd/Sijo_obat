<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class penjualan extends Model
{
    protected $table = 'penjualans';

    protected $primaryKey = 'nota';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'nota',
        'tgl_nota',
        'kd_pelanggan',
        'diskon',
        'total_harga',
        'total_pembayaran'
    ];

    public function pelanggan()
    {
        return $this->belongsTo(
            \App\Models\tabel_pelanggan::class,
            'kd_pelanggan',
            'kd_pelanggan'
        );
    }

    public function detail()
    {
        return $this->hasMany(
            \App\Models\penjualan_detail::class,
            'nota',
            'nota'
        );
    }
}
