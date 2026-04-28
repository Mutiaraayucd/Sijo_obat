<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
 use App\Models\User;


class apoteker extends Model
{
    protected $table = 'apotekers';
    protected $fillable = [
        'user_id',
        'nama_apoteker',
        'no_telepon',
        'alamat'
    ];

        public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
}
