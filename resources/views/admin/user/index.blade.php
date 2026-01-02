@extends('layout.app')

@section('content')

<!-- Page Heading -->
<h1 class="h3 mb-4 text-gray-800">
    <i class="fas fa-fw fa-user-alt mr-2"></i>
    {{$title}}
</h1>

<div class="card">
    <div class="card-header">
        <div>
            <a href="{{ route('userCreate') }}" class="btn btn-sm btn-primary">
                <i class="fas fa-plus mr-2"></i>Tambah Data</a>
        </div>
        <div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0">
                <thead class="bg-primary text-white">
                    <tr class="text-center">
                        <th>No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Pengguna</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($user as $item)
                    <tr>
                        <td class="text-center">{{$loop->iteration}}</td>
                        <td>{{ $item->nama }}</td>
                        <td>{{ $item->email}}</td>
                        <td>{{ $item->pengguna}}</td>
                        <td class="text-center">
                            @if ($item->is_tugas == false)
                                <span class="badge badge-danger">
                                Belum Ditugaskan
                                </span>
                            @else
                                <span class="badge badge-success">
                                Sudah Ditugaskan
                                </span>
                            @endif
                        </td>
                        <td class="text-center">
                            <a href="{{ route('userEdit', $item->id) }}" class="btn btn-sm btn-warning"><i class="fa fa-edit"></i></a>
                            <button class="btn btn-sm btn-danger" data-toggle="modal" data-target="#exampleModal{{ $item->id }}"><i class="fa fa-trash"></i>
                            </button>
                            @include('admin/user/modal')
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>


@endsection

