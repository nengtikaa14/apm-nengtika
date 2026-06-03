@extends('layouts.layoutadmin')
@section('content')
 <section class="content">
                <div class="row">
                    <div class="col-12">
                        <div class="card card-primary card-outline">
                            <!-- Bagian Header Utama (Judul & Tombol Kembali Berwarna Kuning Penuh) -->
                            <div class="card-header d-flex align-items-center justify-content-between">
                                <h3 class="card-title m-0">Form Edit Data Pegawai</h3>
                                <a href="/pegawai" class="btn btn-warning btn-md ml-auto text-dark">
                                    <i class="fa fa-undo"></i> Kembali
                                </a>
                            </div>
                            <!-- Bagian Menu Tab Navigasi -->
                            <div class="card-header p-0 pt-1 border-bottom-0">
                                <ul class="nav nav-tabs">
                                    <li class="nav-item">
                                        <a class="nav-link active" id="btn-detail" href="#" onclick="bukaTab('detail'); return false;">Detail Pegawai</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link text-primary" id="btn-password" href="#" onclick="bukaTab('password'); return false;">Ganti Password</a>
                                    </li>
                                </ul>
                            </div>
                            <!-- /.card-header -->
                            <div class="card-body">
                                
                                <!-- BAGIAN FORM DATA PEGAWAI -->
                                <div class="row" id="panel-detail" style="display: flex;">
                                    <div class="col-md-6 col-sm-6">
                                        <div class="form form-group">
                                            <label for="textNik">NIK</label>
                                            <input type="text" name="textNik" id="textNik" class="form form-control" placeholder="Contoh : 320717XXXXXXX">
                                        </div>
                                        <div class="form form-group">
                                            <label for="textNama">Nama</label>
                                            <input type="text" name="textNama" id="textNama" class="form form-control" placeholder="Nama Lengkap">
                                        </div>
                                        <div class="form form-group">
                                            <label for="selectJenisKelamin">Jenis Kelamin</label>
                                            <select name="selectJenisKelamin" id="selectJenisKelamin" class="form form-control">
                                                <option value="">-- Pilih Jenis Kelamin --</option>
                                                <option value="Laki-laki">Laki-laki</option>
                                                <option value="Perempuan">Perempuan</option>
                                            </select>
                                        </div>
                                        <div class="form form-group">
                                            <label for="textNoTelepon">No Telepon</label>
                                            <input type="text" class="form form-control" id="textNoTelepon" placeholder="contoh : +627788788787">
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-sm-12">
                                        <div class="form form-group">
                                            <label for="textAlamat">Alamat</label>
                                            <textarea name="textAlamat" id="textAlamat" cols="30" rows="1" class="form form-control" placeholder="Alamat Lengkap"></textarea>
                                        </div>
                                        <div class="form form-group">
                                            <label for="selectJabatan">Jabatan</label>
                                            <select name="selectJabatan" id="selectJabatan" class="form form-control">
                                                <option value="">-- Pilih Jabatan --</option>
                                                <option value="Admin">Admin</option>
                                                <option value="Petugas">Petugas</option>
                                            </select>
                                        </div>
                                        <div class="form form-group">
                                            <label for="textEmail">Email</label>
                                            <input type="email" name="textEmail" class="form form-control" id="textEmail" placeholder="contoh : apm@gmail.com">
                                        </div>
                                    </div>
                                    <div class="col-md-12 col-sm-12">
                                        <a href="pegawai.html" class="btn btn-success btn-md"><i class="fa fa-save"></i> Simpan</a>
                                    </div>
                                </div>

                                <!-- BAGIAN FORM GANTI PASSWORD -->
                                <div class="row" id="panel-password" style="display: none;">
                                    <div class="col-md-6 col-xs-6">
                                        <div class="form form-group">
                                            <label for="textPassword">New Password</label>
                                            <input type="password" name="textPassword" class="form form-control" id="textPassword">
                                        </div>
                                        <div class="form form-group">
                                            <label for="textNewPassword">Confirm Password</label>
                                            <input type="password" name="textNewPassword" class="form form-control" id="textNewPassword">
                                        </div>
                                        <div class="form form-group">
                                            <a href="pegawai.html" class="btn btn-success btn-md"><i class="fa fa-save"></i> Ubah Password</a>
                                        </div>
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

            <script>
                function bukaTab(pilihan) {
                    var detailForm = document.getElementById('panel-detail');
                    var passwordForm = document.getElementById('panel-password');
                    var btnDetail = document.getElementById('btn-detail');
                    var btnPassword = document.getElementById('btn-password');

                    if (pilihan === 'detail') {
                        detailForm.style.display = 'flex';
                        passwordForm.style.display = 'none';
                        btnDetail.classList.add('active');
                        btnPassword.classList.remove('active');
                    } else if (pilihan === 'password') {
                        detailForm.style.display = 'none';
                        passwordForm.style.display = 'flex';
                        btnDetail.classList.remove('active');
                        btnPassword.classList.add('active');
                    }
                }
            </script>
@endsection