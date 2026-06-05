<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; // Memastikan DB Builder terpanggil dengan benar

class LaporanMasukController extends Controller
{
    public function index()
    {
        return view('layouts.includes.pages.admin.laporanmasuk.index',[
            'title' => 'APM | Laporan Masuk',
            'header' => 'Laporan Masuk',
            'breadcrumb1' => 'Laporan Masuk',
            'breadcrumb2' => 'Index'
        ]);
    }

    // Detail Laporan
    public function detail()
    {
        return view('layouts.includes.pages.admin.laporanmasuk.detail',[
            'title' => 'APM | Laporan Masuk',
            'header' => 'Laporan Masuk',
            'breadcrumb1' => 'Laporan Masuk',
            'breadcrumb2' => 'Detail'
        ]);
    }

    // PERBAIKAN: Menyelaraskan nama fungsi menjadi getDataLaporan agar singkron dengan routes/web.php Anda
    public function getDataLaporan(Request $request)
    {
        $orderBy = 'pengaduan.id';
        switch ($request->input('order.0.column')){
            case 0:
                $orderBy = 'pengaduan.tanggalpengaduan';
                break;
            case 1: // PERBAIKAN: Mengubah tanda kutip bintik ; menjadi titik dua :
                $orderBy = 'pengaduan.judul';
                break;
            case 2: // PERBAIKAN: Mengubah tanda kutip bintik ; menjadi titik dua :
                $orderBy = 'users.name';
                break;
            case 3: // PERBAIKAN: Mengubah tanda kutip bintik ; menjadi titik dua :
                $orderBy = 'kategoripengaduan.namakategori';
                break;
            case 4: // PERBAIKAN: Mengubah tanda kutip bintik ; menjadi titik dua :
                $orderBy = 'pengaduan.status';
                break;   
        }

        // Get Data Nya
        // PERBAIKAN UTAMA: Mengubah tanda hubung '-' menjadi '=', serta 'kategori.id' menjadi 'kategori_id'
        $data = DB::table('pengaduan')
            ->leftJoin('users', 'pengaduan.masyarakat_id', '=', 'users.id')
            ->leftJoin('kategoripengaduan', 'pengaduan.kategori_id', '=', 'kategoripengaduan.id')
            ->select('pengaduan.*', 'users.name as nama_user', 'kategoripengaduan.namakategori as nama_kategori');

        // Function filter dari inputan search
        if($request->input('search.value') != null){
            $data = $data->where(function($q) use ($request){
                $q->whereRaw('LOWER(pengaduan.judul) like ?',['%'. strtolower($request->input('search.value')).'%'])
                ->orWhereRaw('LOWER(users.name) like ?',['%'. strtolower($request->input('search.value')).'%'])
                ->orWhereRaw('LOWER(kategoripengaduan.namakategori) like ?',['%'. strtolower($request->input('search.value')).'%']);
            });
        }

        $recordsFiltered = $data->count(); // Menghitung jumlah isi record yang terfilter
        
        if($request->input('length') != -1) {
            $data = $data->skip($request->input('start'))->take($request->input('length'));
        }
        
        $data = $data->orderBy($orderBy, $request->input('order.0.dir'))->get();
        $recordsTotal = $data->count(); // Menghitung jumlah seluruh data hasil get
        
        return response()->json([
           'draw' => $request->input('draw'),
           'recordsTotal' => $recordsTotal,
           'recordsFiltered' => $recordsFiltered,
           'data' => $data
        ]);
    }
}
