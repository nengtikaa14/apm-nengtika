<?php

namespace App\Http\Controllers;

use App\Models\KategoriPengaduan;
use Illuminate\Http\Request;

class KategoriPengaduanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('layouts.includes.pages.admin.kategori.index', [
            'title' => 'APM | Kategori',
            'header' => 'Kategori',
            'breadcrumb1' => 'Kategori',
            'breadcrumb2' => 'Index',
            // PERBAIKAN: Menggunakan Model ORM asli agar loop @foreach di index.blade tidak crash
            'dataKategori' => KategoriPengaduan::all()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('layouts.includes.pages.admin.kategori.create', [
            'title' => 'APM | Kategori',
            'header' => 'Kategori',
            'breadcrumb1' => 'Kategori',
            'breadcrumb2' => 'Create'
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'textNamaKategori' => 'required',
            'textDeskripsi' => 'required'
        ]);

        $kategori = new KategoriPengaduan();
        $kategori->namakategori = $request->textNamaKategori;
        $kategori->deskripsi = $request->textDeskripsi;
        $kategori->save();

        return redirect('/kategori');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return view('layouts.includes.pages.admin.kategori.detail', [
            'title' => 'APM | Detail Kategori',
            'header' => 'Kategori',
            'breadcrumb1' => 'Kategori',
            'breadcrumb2' => 'Detail',
            'dataKategori' => KategoriPengaduan::where('id', $id)->first()
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        return view('layouts.includes.pages.admin.kategori.edit', [
            'title' => 'APM | Kategori',
            'header' => 'Kategori',
            'breadcrumb1' => 'Kategori',
            'breadcrumb2' => 'Edit',
            'dataKategori' => KategoriPengaduan::where('id', $id)->first()
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'textNamaKategori' => 'required',
            'textDeskripsi' => 'required'
        ]);

        $kategori = KategoriPengaduan::find($id);
        $kategori->namakategori = $request->textNamaKategori;
        $kategori->deskripsi = $request->textDeskripsi;
        $kategori->save();

        return redirect('/kategori');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        KategoriPengaduan::where('id', $id)->delete();
        return redirect('/kategori');
    }
}
