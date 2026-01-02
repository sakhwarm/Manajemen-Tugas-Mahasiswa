@extends('layout.app')

@section('content')

<!-- Page Heading -->
<h1 class="h3 mb-4 text-gray-800">
    <i class="fas fa-fw fa-tasks mr-2"></i>
    {{$title}}
</h1>

<div class="card">
    <div class="card-header">
        <div>
            <a href="{{ route('tugasCreate') }}" class="btn btn-sm btn-primary">
                <i class="fas fa-plus mr-2"></i>Tambah Tugas</a>
        </div>
        <div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0">
                <thead class="bg-primary text-white">
                    <tr class="text-center">
                        <th class="align-middle">No</th>
                        <th class="align-middle">Nama</th>
                        <th class="align-middle">Tugas</th>
                        <th class="align-middle">Tanggal Mulai</th>
                        <th class="align-middle">Tanggal Selesai</th>
                        <th class="align-middle">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($tugas as $item)
                    <tr>
                        <td class="text-center">{{$loop->iteration}}</td>
                        <td>{{ $item->user->nama }}</td>
                        <td>{{ $item->tugas}}</td>
                        <td>{{ $item->tanggal_mulai}}</td>
                        <td>{{ $item->tanggal_selesai}}</td>
                        
                        <td class="text-center align-middle">
                        <div class="d-flex justify-content-center">
                            <button class="btn btn-sm btn-info mr-2" data-toggle="modal" data-target="#modalTugasShow{{ $item->id }}"><i class="fa fa-eye"></i>
                            </button>
                            <a href="{{ route('tugasEdit', $item->id) }}" class="btn btn-sm btn-warning mr-2"><i class="fa fa-edit"></i></a>
                            <button class="btn btn-sm btn-danger" data-toggle="modal" data-target="#modalTugasDestroy{{ $item->id }}"><i class="fa fa-trash"></i>
                            </button>
                            @include('admin/tugas/modal')
                        </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>


@endsection

