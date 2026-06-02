<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Peralatan extends Model
{
    use HasFactory;

    protected $table = 'peralatan';

    protected $fillable = [
        'nama_peralatan',
        'kategori',
        'jumlah_stok',
        'kondisi',
    ];

    public function peminjaman()
    {
        return $this->hasMany(Peminjaman::class, 'peralatan_id');
    }
}

