<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class PegawaiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('layouts.includes.pages.admin.pegawai.index', [
            'title' => 'APM | Pegawai',
            'header' => 'Pegawai',
            'breadcrumb1' => 'Pegawai',
            'breadcrumb2' => 'Index',
            'dataPegawai' => User::whereIn('role', ['Admin', 'Petugas'])->get()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('layouts.includes.pages.admin.pegawai.create', [
            'title' => 'APM | Pegawai',
            'header' => 'Pegawai',
            'breadcrumb1' => 'Pegawai',
            'breadcrumb2' => 'Create'
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'textNik' => 'required|unique:users,nik',
            'textNama' => 'required',
            'selectJenisKelamin' => 'required',
            'textNoTelepon' => 'required',
            'textAlamat' => 'required',
            'textEmail' => 'required|unique:users,email',
            'textPassword' => 'required'
        ]);
        $dataSimpanPegawai = [
            'nik' => $request->textNik,
            'name' => $request->textNama,
            'jeniskelamin' => $request->selectJenisKelamin,
            'notelepon' => $request->textNoTelepon,
            'alamat' => $request->textAlamat,
            'email' => $request->textEmail,
            'password' => bcrypt($request->textPassword),
            'role' => $request->selectJabatan
        ];
        User::create($dataSimpanPegawai);
        return redirect('/pegawai');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $pegawai)
    {
        return view('layouts.includes.pages.admin.pegawai.detail', [
            'title' => 'APM | Detail Pegawai',
            'header' => 'Pegawai',
            'breadcrumb1' => 'Pegawai',
            'breadcrumb2' => 'Detail',
            'dataPegawai' => User::where('id', $pegawai)->first()
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $pegawai)
    {
        return view('layouts.includes.pages.admin.pegawai.edit', [
            'title' => 'APM | Pegawai',
            'header' => 'Pegawai',
            'breadcrumb1' => 'Pegawai',
            'breadcrumb2' => 'Edit',
            'dataPegawai' => User::where('id', $pegawai)->first()
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $pegawai)
    {
        $request->validate([
            'textNik' => 'required',
            'textNama' => 'required',
            'selectJenisKelamin' => 'required',
            'textNoTelepon' => 'required',
            'textAlamat' => 'required',
            'textEmail' => 'required',
        ]);
        
        $dataSimpanPegawai = [
            'nik' => $request->textNik,
            'name' => $request->textNama,
            'jeniskelamin' => $request->selectJenisKelamin,
            'notelepon' => $request->textNoTelepon,
            'alamat' => $request->textAlamat,
            'email' => $request->textEmail,
        ];

        // PERBAIKAN LOGIKA PASSWORD: Hanya ganti password jika diisi di form edit
        if ($request->filled('textPassword')) {
            $dataSimpanPegawai['password'] = bcrypt($request->textPassword);
        }

        User::where('id', $pegawai)->update($dataSimpanPegawai);
        return redirect('/pegawai');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $pegawai)
    {
        //
    }
}
