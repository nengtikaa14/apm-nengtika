@extends('layouts.layoutadmin')
@section('content')
<section class="content">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Form Detail Data Pegawai</h3>
                    <a href="/pegawai" class="btn float-right btn-outline-warning btn-md">
                        <li class="fa fa-undo"></li> Kembali
                    </a>
                </div>
                <!-- /.card-header -->
                <div class="card-body">
                    <div class="row">
                        <!-- BAGIAN KIRI -->
                        <div class="col-md-6 col-sm-12">
                            <div class="form form-group">
                                <label for="textNik">NIK</label>
                                <input type="text" class="form form-control" id="textNik" 
                                    value="{{ $dataPegawai->nik }}" disabled>
                            </div>
                            <div class="form form-group">
                                <label for="textNama">Nama</label>
                                <input type="text" class="form form-control" id="textNama" 
                                    value="{{ $dataPegawai->name }}" disabled>
                            </div>
                            <div class="form form-group">
                                <label for="textJabatan">Jabatan</label>
                                <!-- PERBAIKAN: Membaca kolom role agar data Admin/Petugas langsung muncul -->
                                <input type="text" class="form form-control" id="textJabatan" 
                                    value="{{ $dataPegawai->role }}" disabled>
                            </div>
                            <div class="form form-group">
                                <label for="selectJenisKelamin">Jenis Kelamin</label>
                                <input type="text" class="form form-control" id="selectJenisKelamin" 
                                    value="{{ $dataPegawai->jeniskelamin }}" disabled>
                            </div>
                        </div>
                        
                        <!-- BAGIAN KANAN -->
                        <div class="col-md-6 col-sm-12">
                            <div class="form form-group">
                                <label for="textNoTelepon">No Telepon</label>
                                <input type="text" class="form form-control" id="textNoTelepon" 
                                    value="{{ $dataPegawai->notelepon }}" disabled>
                            </div>
                            <div class="form form-group">
                                <label for="textAlamat">Alamat</label>
                                <textarea cols="30" rows="1" class="form form-control" disabled>{{ $dataPegawai->alamat }}</textarea>
                            </div>
                            <div class="form form-group">
                                <label for="textEmail">Email</label>
                                <input type="email" class="form form-control" id="textEmail" 
                                    value="{{ $dataPegawai->email }}" disabled>
                            </div>
                            <div class="form form-group">
                                <label for="textRole">Role / Hak Akses</label>
                                <input type="text" class="form form-control" id="textRole" 
                                    value="{{ $dataPegawai->role }}" disabled>
                            </div>
                        </div>
                        
                        <div class="col-md-12 col-sm-12">
                            <a href="/pegawai" class="btn btn-secondary btn-md float-right">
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
