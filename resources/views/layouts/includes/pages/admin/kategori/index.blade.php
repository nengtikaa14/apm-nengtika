@extends('layouts.layoutadmin')
@section('content')
   <section class="content">
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Data Kategori</h3>
                                <a href="/kategori/create" class="btn float-right btn-outline-secondary btn-md">
                                    <li class="fa fa-plus"></li> Add Data Kategori
                                </a>
                            </div>
                            <!-- /.card-header -->
                            <div class="card-body">

                                <table id="example1" class="table table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Nama Kategori</th>
                                            <th>Deskripsi</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <!-- DATA AWAL BAWAAN ANDA (TIDAK AKAN HILANG) -->
                                        <tr>
                                            <td>1</td>
                                            <td>Kekerasan</td>
                                            <td>Deskripsi tentang jenis pengaduan kekerasan</td>
                                            <td>
                                                <!-- PERBAIKAN: Tombol Detail garis tiga latar belakang biru -->
                                                <a href="/kategori/1" class="btn btn-primary btn-xs" title="Detail Kategori">
                                                    <li class="fa fa-bars"></li>
                                                </a>
                                                <a href="/kategori/1/edit" class="btn btn-warning btn-xs" title="Edit Kategori">
                                                    <li class="fa fa-edit"></li>
                                                </a>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>2</td>
                                            <td>Pencemaran</td>
                                            <td>Deskripsi tentang jenis pengaduan Pencemaran Lingkungan</td>
                                            <td>
                                                <!-- PERBAIKAN: Tombol Detail garis tiga latar belakang biru -->
                                                <a href="/kategori/2" class="btn btn-primary btn-xs" title="Detail Kategori">
                                                    <li class="fa fa-bars"></li>
                                                </a>
                                                <a href="/kategori/2/edit" class="btn btn-warning btn-xs" title="Edit Kategori">
                                                    <li class="fa fa-edit"></li>
                                                </a>
                                            </td>
                                        </tr>

                                        <!-- DATA TAMBAHAN BARU DARI DATABASE -->
                                        @php $no = 3; @endphp
                                        @foreach($dataKategori as $row)
                                            {{-- Menyaring agar data id 1 dan 2 dari DB tidak ganda dengan data statis di atas --}}
                                            @if($row->id != 1 && $row->id != 2)
                                                <tr>
                                                    <td>{{ $no++ }}</td>
                                                    <td>{{ $row->namakategori }}</td>
                                                    <td>{{ $row->deskripsi }}</td>
                                                    <td>
                                                        <!-- PERBAIKAN: Tombol Detail garis tiga latar belakang biru -->
                                                        <a href="/kategori/{{ $row->id }}" class="btn btn-primary btn-xs" title="Detail Kategori">
                                                            <li class="fa fa-bars"></li>
                                                        </a>
                                                        <a href="/kategori/{{ $row->id }}/edit" class="btn btn-warning btn-xs" title="Edit Kategori">
                                                            <li class="fa fa-edit"></li>
                                                        </a>
                                                    </td>
                                                </tr>
                                            @endif
                                        @endforeach
                                        
                                    </tbody>
                                </table>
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
