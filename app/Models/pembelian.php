<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\tabel_suplier;
use App\Models\pembelian_detail;

class pembelian extends Model
{
    protected $table = 'pembelians';
    protected $primaryKey = 'nota';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'nota',
        'tgl_nota',
        'kd_supplier',
        'diskon'
    ];

    public function detail()
    {
        return $this->hasMany(
            pembelian_detail::class,
            'nota',
            'nota'
        );
    }

    public function supplier()
    {
        return $this->belongsTo(
            tabel_suplier::class,
            'kd_supplier',
            'kd_supplier'
        );
    }

    public function suplier()
    {
        return $this->belongsTo(
            tabel_suplier::class,
            'kd_supplier',
            'kd_supplier'
        );
    }
}
