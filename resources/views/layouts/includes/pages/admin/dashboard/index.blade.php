@extends('layouts.layoutadmin')

@section('content')
<section class="content">
    <div class="container-fluid">
        <!-- 1. Baris Kotak Info Utama -->
        <div class="row pt-3">
            <div class="col-12 col-sm-6 col-md-3">
                <div class="info-box">
                    <span class="info-box-icon bg-info elevation-1"><i class="fas fa-users"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">Masyarakat</span>
                        <span class="info-box-number">10</span>
                    </div>
                </div>
            </div>
            
            <div class="col-12 col-sm-6 col-md-3">
                <div class="info-box">
                    <span class="info-box-icon bg-warning elevation-1"><i class="fas fa-book"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">Kategori Pengaduan</span>
                        <span class="info-box-number">10</span>
                    </div>
                </div>
            </div>
            
            <div class="col-12 col-sm-6 col-md-3">
                <div class="info-box">
                    <span class="info-box-icon bg-danger elevation-1"><i class="fas fa-retweet"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">Laporan Pengaduan</span>
                        <span class="info-box-number">1.000</span>
                    </div>
                </div>
            </div>
            
            <div class="col-12 col-sm-6 col-md-3">
                <div class="info-box">
                    <span class="info-box-icon bg-success elevation-1"><i class="fas fa-envelope"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">Laporan Baru</span>
                        <span class="info-box-number">200</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- 2. Baris Tabel Data -->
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
                                <tr>
                                    <td>1</td>
                                    <td>12-12-2022</td>
                                    <td>Limbah Pabrik ABCD</td>
                                    <td>Pencemaran</td>
                                    <td>
                                        <button class="btn btn-primary btn-sm">
                                            <i class="fas fa-list"></i>
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
