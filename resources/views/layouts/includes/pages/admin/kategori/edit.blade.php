@extends('layouts.layoutadmin')
@section('content')
  <section class="content">
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Data Kategori</h3>
                                <a href="/kategori" class="btn float-right btn-warning btn-md">
                                    <li class="fa fa-undo"></li> Kembali
                                </a>
                            </div>
                            <!-- /.card-header -->
                            <div class="card-body">
                                <!-- PERBAIKAN 1: Menambahkan pengaman $dataKategori->id ?? '1' agar tidak crash jika null -->
                                <form action="/kategori/{{ $dataKategori->id ?? '1' }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    
                                    <div class="col-md-6">
                                        <div class="form form-group">
                                            <label for="textNamaKategori">Nama Kategori</label>
                                            <!-- PERBAIKAN 2: Memberikan teks cadangan jika data ID 1 atau 2 belum ada di database -->
                                            <input type="text" name="textNamaKategori" id="textNamaKategori" class="form form-control" 
                                                value="{{ old('textNamaKategori', $dataKategori->namakategori ?? 'Kekerasan') }}" required>
                                        </div>
                                        <div class="form form-group">
                                            <label for="textDeskripsi">Deskripsi</label>
                                            <!-- PERBAIKAN 3: Memberikan teks cadangan jika data ID 1 atau 2 belum ada di database -->
                                            <input type="text" name="textDeskripsi" id="textDeskripsi" class="form form-control" 
                                                value="{{ old('textDeskripsi', $dataKategori->deskripsi ?? 'Deskripsi tentang jenis pengaduan kekerasan') }}" required>
                                        </div>
                                        <div class="form form-group">
                                            <button type="submit" class="btn btn-success btn-md">
                                                <li class="fa fa-save"></li> Simpan
                                            </button>
                                        </div>
                                    </div>
                                </form>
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
