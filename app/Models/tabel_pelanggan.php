<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class tabel_pelanggan extends Model
{
    protected $table = 'tabel_pelanggans';

    protected $primaryKey = 'kd_pelanggan';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'kd_pelanggan',
        'nm_pelanggan',
        'alamat',
        'kota',
        'telpon',
        'id_user'
    ];

    public function penjualan()
    {
        return $this->hasMany(
            \App\Models\penjualan::class,
            'kd_pelanggan',
            'kd_pelanggan'
        );
    }
    public function user()
    {
        return $this->belongsTo(
            \App\Models\User::class,
            'id_user',
            'id'
        );
    }
}
