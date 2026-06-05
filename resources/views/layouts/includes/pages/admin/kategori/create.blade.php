<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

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
        $request->validate([
            'selectKategori' => 'required',
            'textJudul' => 'required',
            'textIsiPengaduan' => 'required',
            'fileFoto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        // 1. Ambil nama file teks jika ada file yang diunggah
        $namaTeksFoto = null;
        if ($request->hasFile('fileFoto')) {
            $file = $request->file('fileFoto');
            $namaTeksFoto = time() . '_' . $file->getClientOriginalName();
            // Pindahkan file fisik gambar ke folder public
            $file->move(public_path('assets/img/pengaduan'), $namaTeksFoto);
        }

        // 2. PAKSA SIMPAN MURNI MENGGUNAKAN QUERY BUILDER (Menghindari gangguan mass-assignment)
        DB::table('pengaduan')->insert([
            'masyarakat_id'    => auth()->id() ?? 1,
            'kategori_id'    => $request->selectKategori,
            'judul'          => $request->textJudul,
            'tanggalpengaduan' => now()->format('Y-m-d'),
            'isipengaduan'   => $request->textIsiPengaduan,
            'foto'           => $namaTeksFoto, // Memaksa hanya menyimpan string nama teks file saja!
            'status'         => 'New',
            'created_at'     => now(),
            'updated_at'     => now()
        ]);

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
