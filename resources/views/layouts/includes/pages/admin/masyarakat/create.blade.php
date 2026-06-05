@extends('layouts.layoutadmin')
@section('content')

<!-- Main content -->
<section class="content py-4">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Tambah Data Masyarakat</h3>
                    </div>
                    <!-- /.card-header -->
                    
                    <form action="{{ route('masyarakat.store') }}" method="POST">
                        @csrf
                        <div class="card-body">
                            <div class="row">
                                
                                <!-- BAGIAN KIRI -->
                                <div class="col-md-6">
                                    <!-- Input NIK -->
                                    <div class="form-group mb-3">
                                        <label for="textNik">NIK</label>
                                        <input type="text" name="textNik" id="textNik" class="form-control" required placeholder="Masukkan NIK" value="{{ old('textNik') }}">
                                        @error('textNik') <small class="text-danger">{{ $message }}</small> @enderror
                                    </div>
                                    
                                    <!-- Input Nama -->
                                    <div class="form-group mb-3">
                                        <label for="textNama">Nama</label>
                                        <input type="text" name="textNama" id="textNama" class="form-control" required placeholder="Masukkan Nama" value="{{ old('textNama') }}">
                                        @error('textNama') <small class="text-danger">{{ $message }}</small> @enderror
                                    </div>

                                    <!-- Input Jenis Kelamin -->
                                    <div class="form-group mb-3">
                                        <label for="selectJenisKelamin">Jenis Kelamin</label>
                                        <select name="selectJenisKelamin" id="selectJenisKelamin" class="form-control" required>
                                            <option value="">-- Pilih Jenis Kelamin --</option>
                                            <option value="Laki-laki" {{ old('selectJenisKelamin') == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                                            <option value="Perempuan" {{ old('selectJenisKelamin') == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                                        </select>
                                        @error('selectJenisKelamin') <small class="text-danger">{{ $message }}</small> @enderror
                                    </div>

                                    <!-- Input No Telepon -->
                                    <div class="form-group mb-3">
                                        <label for="textNoTelepon">No Telepon</label>
                                        <input type="text" name="textNoTelepon" id="textNoTelepon" class="form-control" required placeholder="Masukkan No Telepon" value="{{ old('textNoTelepon') }}">
                                        @error('textNoTelepon') <small class="text-danger">{{ $message }}</small> @enderror
                                    </div>
                                </div>

                                <!-- BAGIAN KANAN -->
                                <div class="col-md-6">
                                    <!-- Input Email -->
                                    <div class="form-group mb-3">
                                        <label for="textEmail">Email</label>
                                        <input type="email" name="textEmail" id="textEmail" class="form-control" required placeholder="Masukkan Email" value="{{ old('textEmail') }}">
                                        @error('textEmail') <small class="text-danger">{{ $message }}</small> @enderror
                                    </div>

                                    <!-- Input Password -->
                                    <div class="form-group mb-3">
                                        <label for="textPassword">Password</label>
                                        <input type="password" name="textPassword" id="textPassword" class="form-control" required placeholder="Masukkan Password">
                                        @error('textPassword') <small class="text-danger">{{ $message }}</small> @enderror
                                    </div>

                                    <!-- Input Alamat -->
                                    <div class="form-group mb-3">
                                        <label for="textAlamat">Alamat</label>
                                        <textarea name="textAlamat" id="textAlamat" class="form-control" required placeholder="Masukkan Alamat" style="height: 124px;">{{ old('textAlamat') }}</textarea>
                                        @error('textAlamat') <small class="text-danger">{{ $message }}</small> @enderror
                                    </div>
                                </div>

                            </div>
                            <!-- /.row -->
                        </div>
                        <!-- /.card-body -->

                        <div class="card-footer">
                            <button type="submit" class="btn btn-primary">Simpan Data</button>
                            <a href="/masyarakat" class="btn btn-secondary">Kembali</a>
                        </div>
                    </form>
                </div>
                <!-- /.card -->
            </div>
            <!-- /.col -->
        </div>
        <!-- /.row -->
    </div>
</section>
@endsection