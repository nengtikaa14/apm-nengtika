@extends('layouts.layoutadmin')

@section('content')
<section class="content">
    <!-- Content Header (Page header) -->
    <div class="container mt-3">
        <div class="card">
            <div class="card-header">
                <button class="btn btn-secondary btn-md">
                    <i class="fa fa-print"></i> Cetak Laporan
                </button>
                <a href="/generatereport" class="btn btn-warning btn-md float-sm-right">
                    <i class="fa fa-undo"></i> Kembali
                </a>
            </div>
            
            <div class="card-body report">
                <div class="row">
                    <div class="col-md-12 col-lg-12">
                        <div class="h-report"> APM Masyarakat Seluruh Indonesia </div>
                        <div class="h-report-detail">
                            <i class="fa fa-map-marker-alt"></i> Jl. Banyu Mengalir No. 123 Jawa Barat KP. 12345 
                            <i class="fa fa-phone"></i> +1 1233456788
                        </div>
                        <hr>
                    </div>
                    <div class="col-md-12 col-lg-12 font-weight-bold">
                        Laporan Pengaduan Bulan : Januari 2024
                    </div>
                </div>

                <div class="table-responsive mt-3">
                    <table class="table table-bordered table-hover table-report">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Tanggal Pengaduan</th>
                                <th>Kategori Pengaduan</th>
                                <th>Nama Masyarakat</th>
                                <th>Status</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>1</td>
                                <td>12 Januari 2024</td>
                                <td>Pelecehan</td>
                                <td>Teguh</td>
                                <td><span class="badge badge-warning">Process</span></td>
                                <td></td>
                            </tr>
                            <tr>
                                <td>2</td>
                                <td>12 Januari 2024</td>
                                <td>Pelecehan</td>
                                <td>Teguh</td>
                                <td><span class="badge badge-warning">Process</span></td>
                                <td></td>
                            </tr>
                            <tr>
                                <td>3</td>
                                <td>12 Januari 2024</td>
                                <td>Pencemaran</td>
                                <td>Teguh</td>
                                <td><span class="badge badge-success">Selesai</span></td>
                                <td></td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="row mt-4">
                    <div class="col-md-8"></div>
                    <div class="col-md-4 text-center">
                        <p>Ciamis, Februari 2024</p>
                        <p>Petugas</p>
                        <br><br><br>
                        <strong>Nama Petugas</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
