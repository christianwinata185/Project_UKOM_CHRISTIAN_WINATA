<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    use HasFactory;
    protected $table ="buku";
    protected $primaryKey = 'id_buku';

    protected $fillable = [
        'id_buku',
        'judul_buku',
        'penerbit',
        'penulis',
        'tahun',
        'stok_buku',
    ];

    public function detailPinjaman()
    {
        return $this->hasMany(DetailPinjaman::class, 'id_buku');
    }
}
