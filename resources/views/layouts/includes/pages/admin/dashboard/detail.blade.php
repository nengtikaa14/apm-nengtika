@extends('layouts.layoutadmin')
@section('content')
<section class="content">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Form Detail Data Pengaduan</h3>
                    <a href="/laporanmasuk" class="btn float-right btn-outline-warning btn-md">
                        <li class="fa fa-undo"></li> Kembali
                    </a>
                </div>
                <!-- /.card-header -->
                <div class="card-body">
                    {{-- Mengambil data murni pengaduan berdasarkan ID parameter URL --}}
                    @php
                        $idParam = request()->route('id') ?? request()->segment(3);
                        $dataLaporan = \Illuminate\Support\Facades\DB::table('pengaduan')
                            ->leftJoin('users', 'pengaduan.masyarakat_id', '=', 'users.id')
                            ->leftJoin('kategoripengaduan', 'pengaduan.kategori_id', '=', 'kategoripengaduan.id')
                            ->select('pengaduan.*', 'users.name as nama_user', 'kategoripengaduan.namakategori as nama_kategori')
                            ->where('pengaduan.id', $idParam)
                            ->first();
                    @endphp

                    @if($dataLaporan)
                        <div class="row">
                            <!-- BAGIAN KIRI -->
                            <div class="col-md-6 col-sm-12">
                                <div class="form form-group">
                                    <label for="textTanggal">Tanggal Pengaduan</label>
                                    <input type="text" class="form form-control" id="textTanggal" 
                                        value="{{ $dataLaporan->tanggalpengaduan }}" disabled>
                                </div>
                                <div class="form form-group">
                                    <label for="textNama">Nama Pengadu</label>
                                    <input type="text" class="form form-control" id="textNama" 
                                        value="{{ $dataLaporan->nama_user ?? '-' }}" disabled>
                                </div>
                                <div class="form form-group">
                                    <label for="textKategori">Kategori Pengaduan</label>
                                    <input type="text" class="form form-control" id="textKategori" 
                                        value="{{ $dataLaporan->nama_kategori ?? '-' }}" disabled>
                                </div>
                                <div class="form form-group">
                                    <label for="textJudul">Judul Pengaduan</label>
                                    <input type="text" class="form form-control" id="textJudul" 
                                        value="{{ $dataLaporan->judul }}" disabled>
                                </div>
                                <div class="form form-group">
                                    <label for="textIsi">Isi Pengaduan</label>
                                    <textarea cols="30" rows="4" class="form form-control" disabled>{{ $dataLaporan->isipengaduan }}</textarea>
                                </div>
                            </div>
                            
                            <!-- BAGIAN KANAN -->
                            <div class="col-md-6 col-sm-12">
                                <div class="form form-group">
                                    <label for="textStatus">Status Pengaduan</label>
                                    <input type="text" class="form form-control" id="textStatus" 
                                        value="{{ $dataLaporan->status }}" disabled>
                                </div>
                                <div class="form form-group">
                                    <label for="fileFoto">Lampiran Bukti / Foto</label>
                                    <div class="mt-2">
                                        @if($dataLaporan->foto && file_exists(public_path('assets/img/pengaduan/' . $dataLaporan->foto)))
                                            <img src="{{ asset('assets/img/pengaduan/' . $dataLaporan->foto) }}" class="img-fluid rounded img-thumbnail" alt="Foto Pengaduan" style="max-height: 250px; object-fit: contain;">
                                        @else
                                            <img src="{{ asset('assets/img/avatar.png') }}" class="img-fluid rounded img-thumbnail" alt="No Image" style="max-height: 250px; object-fit: contain;">
                                        @endif
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-12 col-sm-12 mt-3">
                                <a href="/laporanmasuk" class="btn btn-secondary btn-md float-right">
                                    <li class="fa fa-arrow-left"></li> Kembali ke Daftar
                                </a>
                            </div>
                        </div>
                    @else
                        <div class="alert alert-danger text-center">
                            Data detail laporan pengaduan tidak ditemukan atau ID salah.
                        </div>
                    @endif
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
