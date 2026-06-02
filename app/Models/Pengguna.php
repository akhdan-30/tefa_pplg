<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengguna extends Model
{
    use HasFactory;

    protected $table = 'pengguna';

    protected $fillable = [
        'nama',
        'kelas',
        'jurusan',
        'no_hp',
    ];

    public function peminjaman()
    {
        return $this->hasMany(Peminjaman::class, 'pengguna_id');
    }
}

//Pengguna.php → mewakili tabel pengguna, berisi kolom yang bisa diisi (fillable) dan relasi ke peminjaman