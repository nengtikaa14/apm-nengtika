@extends('layouts.layoutadmin')
@section('content')
<section class="content">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Form Detail Data Kategori</h3>
                    <a href="/kategori" class="btn float-right btn-outline-warning btn-md">
                        <li class="fa fa-undo"></li> Kembali
                    </a>
                </div>
                <!-- /.card-header -->
                <div class="card-body">
                    <div class="row">
                        <!-- BAGIAN KIRI -->
                        <div class="col-md-6 col-sm-12">
                            <div class="form form-group">
                                <label for="textNamaKategori">Nama Kategori</label>
                                <!-- PERBAIKAN UTAMA: Ditambahkan ?? '' agar jika data ID 1 atau 2 belum ada di DB, halaman tidak crash -->
                                <input type="text" class="form form-control" id="textNamaKategori" 
                                    value="{{ $dataKategori->namakategori ?? 'Pencemaran (Data Statis)' }}" disabled>
                            </div>
                        </div>
                        
                        <!-- BAGIAN KANAN -->
                        <div class="col-md-6 col-sm-12">
                            <div class="form form-group">
                                <label for="textDeskripsi">Deskripsi</label>
                                <textarea cols="30" rows="1" class="form form-control" disabled>{{ $dataKategori->deskripsi ?? 'Deskripsi tentang jenis pengaduan Pencemaran Lingkungan' }}</textarea>
                            </div>
                        </div>
                        
                        <div class="col-md-12 col-sm-12">
                            <a href="/kategori" class="btn btn-secondary btn-md float-right">
                                <li class="fa fa-arrow-left"></li> Kembali ke Daftar
                            </a>
                        </div>
                    </div>
                </div>
                <!-- /.card-body -->
            </div>
            <!-- /.card -->
        </div>
        <!-- /.col -->
    </div>
    <!-- /.row -->
</section>
@endsection
