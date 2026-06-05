<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class MasyarakatController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('layouts.includes.pages.admin.masyarakat.index', [
            'title' => 'APM | Masyarakat',
            'header' => 'Masyarakat',
            'breadcrumb1' => 'Masyarakat',
            'breadcrumb2' => 'Index',
            'dataMasyarakat' => User::where('role', 'Masyarakat')->get()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('layouts.includes.pages.admin.masyarakat.create', [
            'title' => 'APM | Masyarakat',
            'header' => 'Masyarakat',
            'breadcrumb1' => 'Masyarakat',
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
        $dataSimpanMasyarakat = [
            'nik' => $request->textNik,
            'name' => $request->textNama,
            'jeniskelamin' => $request->selectJenisKelamin,
            'notelepon' => $request->textNoTelepon,
            'alamat' => $request->textAlamat,
            'email' => $request->textEmail,
            'password' => bcrypt($request->textPassword),
            'role' => 'Masyarakat'
        ];
        User::create($dataSimpanMasyarakat);
        return redirect('/masyarakat');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $masyarakat) // PERBAIKAN: Mengubah $id menjadi $masyarakat agar sinkron dengan Resource Route
    {
        return view('layouts.includes.pages.admin.masyarakat.detail', [
            'title' => 'APM | Detail Masyarakat',
            'header' => 'Masyarakat',
            'breadcrumb1' => 'Masyarakat',
            'breadcrumb2' => 'Detail',
            'dataMasyarakat' => User::where('id', $masyarakat)->first()
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $masyarakat) // PERBAIKAN: Mengubah $id menjadi $masyarakat
    {
        return view('layouts.includes.pages.admin.masyarakat.edit', [
            'title' => 'APM | Masyarakat',
            'header' => 'Masyarakat',
            'breadcrumb1' => 'Masyarakat',
            'breadcrumb2' => 'Edit',
            'dataMasyarakat' => User::where('id', $masyarakat)->first()
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $masyarakat) // PERBAIKAN: Mengubah $id menjadi $masyarakat
    {
        $request->validate([
            'textNik' => 'required',
            'textNama' => 'required',
            'selectJenisKelamin' => 'required',
            'textNoTelepon' => 'required',
            'textAlamat' => 'required',
            'textEmail' => 'required',
        ]);
        $dataSimpanMasyarakat = [
            'nik' => $request->textNik,
            'name' => $request->textNama,
            'jeniskelamin' => $request->selectJenisKelamin,
            'notelepon' => $request->textNoTelepon,
            'alamat' => $request->textAlamat,
            'email' => $request->textEmail,
            'password' => bcrypt($request->textPassword),
            'role' => 'Masyarakat'
        ];
        User::where('id', $masyarakat)->update($dataSimpanMasyarakat);
        return redirect('/masyarakat');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $masyarakat)
    {
        //
    }
}