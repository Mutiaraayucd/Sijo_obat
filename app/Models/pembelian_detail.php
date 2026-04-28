<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class pembelian_detail extends Model
{
    protected $table = 'pembelian_details';

    protected $fillable = [
        'nota',
        'kd_obat',
        'jumlah'
    ];

    public function obat()
    {
        return $this->belongsTo(
            tabel_obat::class,
            'kd_obat',
            'kd_obat'
        );
    }
}
