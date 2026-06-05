<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Menghitung jumlah status pengaduan secara real-time dari database
        $jumlahNew = DB::table('pengaduan')->where('status', 'New')->count();
        $jumlahProcess = DB::table('pengaduan')->where('status', 'Process')->count();
        $jumlahSelesai = DB::table('pengaduan')->where('status', 'Selesai')->count();

        // 2. Menghitung total masyarakat yang terdaftar
        $jumlahMasyarakat = DB::table('users')->where('role', 'Masyarakat')->count();

        // 3. Melakukan Join ke tabel users dan kategoripengaduan agar data detailnya muncul lengkap
        $laporanTerbaru = DB::table('pengaduan')
            ->leftJoin('users', 'pengaduan.masyarakat_id', '=', 'users.id')
            ->leftJoin('kategoripengaduan', 'pengaduan.kategori_id', '=', 'kategoripengaduan.id')
            ->select(
                'pengaduan.id', // PERBAIKAN UTAMA: Mengunci data ID Pengaduan agar link detail tombol garis 3 bisa diklik
                'pengaduan.tanggalpengaduan',
                'pengaduan.judul',
                'pengaduan.status',
                'users.name as nama_user', 
                'kategoripengaduan.namakategori as nama_kategori'
            )
            ->orderBy('pengaduan.id', 'desc')
            ->take(5)
            ->get();

        $dataKirim = [
            'title' => 'APM | Dashboard',
            'header' => 'Dashboard',
            'breadcrumb1' => 'Dashboard',
            'breadcrumb2' => 'Index',
            'jumlahNew' => $jumlahNew,
            'jumlahProcess' => $jumlahProcess,
            'jumlahSelesai' => $jumlahSelesai,
            'jumlahMasyarakat' => $jumlahMasyarakat,
            'laporanTerbaru' => $laporanTerbaru
        ];

        // 4. Otomatis mencocokkan folder lokasi file dashboard proyek Anda
        return view()->first([
            'layouts.includes.pages.admin.dashboard',
            'admin.dashboard',
            'pages.admin.dashboard',
            'layouts.includes.pages.admin.dashboard.index'
        ], $dataKirim);
    }
}
