@extends('layouts.layoutadmin')
@section('content')
 <section class="content">
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Data Laporan Masuk</h3>
                            </div>
                            <!-- /.card-header -->
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-3 float-right">
                                        <label for="selectFilter">Filter Berdasarkan status</label>
                                        <select name="selectFilter" id="selectStatusFilter" class="form form-control">
                                            <option value="">-- Filter Status --</option>
                                            <option value="New">New</option>
                                            <option value="Process">Process</option>
                                            <option value="Selesai">Selesai</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3 float-right">
                                        <label for="selectFilter">Filter Berdasarkan Kategori</label>
                                        <select name="selectFilter" id="selectKategoriFilter" class="form form-control">
                                            <option value="">-- Filter Kategori --</option>
                                            <option value="Pencemaran">Pencemaran</option>
                                            <option value="Kekerasan">Kekerasan</option>
                                        </select>
                                    </div>
                                </div>
                                <hr>
                                <div class="row">
                                    <div class="col-md-12 col-xs-12">
                                        <table class="table table-bordered table-striped">
                                            <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th>Tanggal Pengaduan</th>
                                                    <th>Judul Pengaduan</th>
                                                    <th>Nama Pengadu</th>
                                                    <th>Kategori</th>
                                                    <th>Status</th>
                                                    <th>Aksi</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @php
                                                    $laporanSistem = \Illuminate\Support\Facades\DB::table('pengaduan')
                                                        ->leftJoin('users', 'pengaduan.masyarakat_id', '=', 'users.id')
                                                        ->leftJoin('kategoripengaduan', 'pengaduan.kategori_id', '=', 'kategoripengaduan.id')
                                                        ->select('pengaduan.*', 'users.name as nama_user', 'kategoripengaduan.namakategori as nama_kategori')
                                                        ->get();
                                                @endphp

                                                @forelse($laporanSistem as $key => $row)
                                                    <tr>
                                                        <td>{{ $key + 1 }}</td>
                                                        <td>{{ $row->tanggalpengaduan }}</td>
                                                        <td>{{ $row->judul }}</td>
                                                        <td>{{ $row->nama_user ?? '-' }}</td>
                                                        <td>{{ $row->nama_kategori ?? '-' }}</td>
                                                        <td>
                                                            @if($row->status == 'New')
                                                                <span class="badge bg-primary">New</span>
                                                            @elseif($row->status == 'Process')
                                                                <span class="badge bg-warning">Process</span>
                                                            @else
                                                                <span class="badge bg-success">Selesai</span>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            <!-- PERBAIKAN: Mengubah ikon menjadi garis tiga dengan background biru -->
                                                            <a href="/laporanmasuk/detail/{{ $row->id }}" class="btn btn-primary btn-xs" title="Detail Laporan">
                                                                <li class="fa fa-bars"></li>
                                                            </a>
                                                        </td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="7" class="text-center">Belum ada data laporan masuk yang terdaftar.</td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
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
