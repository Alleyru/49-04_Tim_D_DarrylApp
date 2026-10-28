<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kendaraan extends Model
{
    protected $table = 'kendaraan';
    protected $fillable = ['nama_kendaraan', 'jenis', 'nomor_seri', 'status'];

    public function perawatan()
    {
        return $this->hasMany(Perawatan::class);
    }
}

