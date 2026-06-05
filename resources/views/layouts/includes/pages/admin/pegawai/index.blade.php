@extends('layouts.layoutadmin')
@section('content')

<!-- Main content -->
<section class="content py-4">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Data Pegawai</h3>
                        <a href="/pegawai/create" class="btn float-right btn-outline-secondary btn-md"><li class="fa fa-plus"></li> Add Data Pegawai</a>
                    </div>
                    <!-- /.card-header -->
                    <div class="card-body">
                        
                        <table id="example1" class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>NIK</th>
                                    <th>Nama</th>
                                    <th>Alamat</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($dataPegawai as $pegawai)
                                    <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $pegawai->nik }}</td>
                                    <td>{{ $pegawai->name }}</td>
                                    <td>{{ $pegawai->alamat }}</td>
                                    <td>
                                        <a href="/pegawai/{{ $pegawai->id }}/edit" class="btn btn-warning btn-xs" title="Edit Pegawai"><li class="fa fa-edit"></li></a>
                                        <a href="/pegawai/{{ $pegawai->id }}" onclick="window.location.href='/pegawai/{{ $pegawai->id }}'; return false;" class="btn btn-primary btn-xs" title="Detail Pegawai"><li class="fa fa-list"></li></a>
                                    </td>
                                </tr>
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
    </div>
</section>
@endsection
