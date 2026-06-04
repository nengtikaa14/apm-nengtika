<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class KategoriPengaduan extends Model
{
    use HasFactory;

    protected $fillable = [
        'namakategori', 'deskkripsi'
    ];

    protected $table = 'kategoripengaduan'; 

    // Relasi ke tabel pengaduan
    public function pengaduan()
    {
    
        return $this->hasMany(Pengaduan::class, 'kategori_id', 'id');
    }
    
}