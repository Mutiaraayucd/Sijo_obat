<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class tabel_obat extends Model
{
    protected $table = 'tabel_obats';

    protected $primaryKey = 'kd_obat';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'kd_obat',
        'nm_obat',
        'jenis',
        'satuan',
        'harga_beli',
        'harga_jual',
        'stok',
        'kd_supplier',
        'tgl_kadaluarsa',
        'status',
    ];
}
