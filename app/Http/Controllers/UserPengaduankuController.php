<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use App\Models\KategoriPengaduan;
use Illuminate\Http\Request;

class UserPengaduankuController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('layouts.includes.pages.users.pengaduanku.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('layouts.includes.pages.users.pengaduanku.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validasi data input dari form pengaduan user
        $request->validate([
            'selectKategori' => 'required',
            'textJudul' => 'required',
            'textIsiPengaduan' => 'required',
            'fileFoto' => 'image|mimes:jpeg,png,jpg,gif|max:2048' // Membatasi format & ukuran gambar maks 2MB
        ]);

        $pengaduan = new Pengaduan();
        
        // Membaca ID Masyarakat yang sedang login. Jika belum ada sistem auth, otomatis default ke angka 1
        $pengaduan->masyarakat_id = auth()->id() ?? 1; 
        $pengaduan->kategori_id = $request->selectKategori;
        $pengaduan->judul = $request->textJudul;
        $pengaduan->tanggalpengaduan = now()->format('Y-m-d');
        $pengaduan->isipengaduan = $request->textIsiPengaduan;
        $pengaduan->status = 'New'; // Status default awal pengaduan masuk

        // PROSES UPLOAD GAMBAR BARU:
        if ($request->hasFile('fileFoto')) {
            $file = $request->file('fileFoto');
            $namaFoto = time() . '_' . $file->getClientOriginalName();
            
            // Gambar akan otomatis masuk ke folder: public/assets/img/pengaduan/
            $file->move(public_path('assets/img/pengaduan'), $namaFoto); 
            $pengaduan->foto = $namaFoto;
        } else {
            $pengaduan->foto = null; // Diisi kosong jika user tidak mengunggah foto (Aman karena DB sudah Allow NULL)
        }

        $pengaduan->save();

        return redirect('/pengaduanku');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
