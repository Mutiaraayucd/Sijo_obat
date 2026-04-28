<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class tabel_suplier extends Model
{
    protected $table = 'tabel_supliers';

    protected $primaryKey = 'kd_supplier';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'kd_supplier',
        'nm_supplier',
        'alamat',
        'kota',
        'telpon',
    ];
}
