<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengaduan extends Model
{
    protected $fillable = ['masyarakat_id', 'kategori_id', 'tanggalpengaduan', 'isipengaduan', 'foto', 'status'];
    protected $table = 'pengaduan';

    // Nilai balik relasi ke tabel KategoriPengaduan
    public function kategoripengaduan()
    {
        return $this->belongsTo('KategoriPengaduan', 'kategori_id', 'id');
    }

    // Relasi ke tanggapan
    public function tanggapan()
    {
        return $this->hasMany('tanggapan', 'pengaduan_id', 'id');
    }

    // Nilai balik relasi ke tabel User
    public function user()
    {
        return $this->belongsTo(User::class, 'masyarakat_id', 'id');
    }
}