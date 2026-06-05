@extends('layouts.layoutadmin')

@section('content')
<section class="content">
    <div class="container-fluid">
        <!-- 1. Baris Kotak Info Utama - 100% DESAIN ASLI ANDA -->
        <div class="row pt-3">
            <div class="col-12 col-sm-6 col-md-3">
                <div class="info-box">
                    <span class="info-box-icon bg-info elevation-1"><i class="fas fa-users"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">Masyarakat</span>
                        <!-- PERBAIKAN: Mengambil angka riil dari database -->
                        <span class="info-box-number">{{ $jumlahMasyarakat ?? 0 }}</span>
                    </div>
                </div>
            </div>
            
            <div class="col-12 col-sm-6 col-md-3">
                <div class="info-box">
                    <span class="info-box-icon bg-warning elevation-1"><i class="fas fa-book"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">Kategori Pengaduan</span>
                        <!-- PERBAIKAN: Mengambil angka jumlah total kategori dari database -->
                        <span class="info-box-number">{{ \App\Models\KategoriPengaduan::count() }}</span>
                    </div>
                </div>
            </div>
            
            <div class="col-12 col-sm-6 col-md-3">
                <div class="info-box">
                    <span class="info-box-icon bg-danger elevation-1"><i class="fas fa-retweet"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">Laporan Pengaduan</span>
                        <!-- PERBAIKAN: Mengambil angka total seluruh aduan (New + Process + Selesai) -->
                        <span class="info-box-number">{{ ($jumlahNew ?? 0) + ($jumlahProcess ?? 0) + ($jumlahSelesai ?? 0) }}</span>
                    </div>
                </div>
            </div>
            
            <div class="col-12 col-sm-6 col-md-3">
                <div class="info-box">
                    <span class="info-box-icon bg-success elevation-1"><i class="fas fa-envelope"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">Laporan Baru</span>
                        <!-- PERBAIKAN: Mengambil angka laporan status 'New' dari database -->
                        <span class="info-box-number">{{ $jumlahNew ?? 0 }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- 2. Baris Tabel Data - 100% DESAIN ASLI ANDA -->
        <div class="row mt-3">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Data Laporan Masuk</h3>
                    </div>
                    <div class="card-body table-responsive p-0">
                        <table class="table table-bordered table-striped table-hover text-nowrap">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Tgl Pengaduan</th>
                                    <th>Judul Pengaduan</th>
                                    <th>Kategori</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                {{-- DATA TAMBAHAN BARU DARI DATABASE --}}
                                @forelse($laporanTerbaru as $key => $row)
                                    <tr>
                                        <td>{{ $key + 1 }}</td>
                                        <td>{{ $row->tanggalpengaduan }}</td>
                                        <td>{{ $row->judul }}</td>
                                        <td>{{ $row->nama_kategori ?? '-' }}</td>
                                        <td>
                                            <!-- PERBAIKAN: Mengubah button menjadi tag link aktif rute detail dengan ikon garis 3 background biru -->
                                            <a href="/laporanmasuk/detail/{{ $row->id }}" class="btn btn-primary btn-sm" title="Detail Laporan">
                                                <i class="fas fa-bars"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center p-3">Belum ada data laporan masuk yang terdaftar.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
