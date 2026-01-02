@extends('layout.app')

@section('content')

<!-- Page Heading -->
<h1 class="h3 mb-4 text-gray-800">
    <i class="fas fa-edit mr-2"></i>
    {{$title}}
</h1>

<div class="card">
    <div class="card-header">
            <a href="{{ route('user') }}" class="btn btn-sm btn-primary">
                <i class="fas fa-arrow-left mr-2"></i>Kembali</a>
        <div class="card-body">
            <form action="{{ route('userUpdate', $user->id) }}" method="POST">
            @csrf
            <div class="row mb-2">
                <label class="form-label">Nama:</label>
                <input type="text" name="nama" class="form-control" value="{{ $user->nama }}">
                @error('nama')
                <small class="text-danger">
                    {{ $message }}
                </small>
                @enderror
            </div>
            <div class="row mb-2">
                <label class="form-label">Email:</label>
                <input type="email" name="email" class="form-control" value="{{ $user->email }}">
                @error('email')
                <small class="text-danger">
                    {{ $message }}
                </small>
                @enderror
            </div>
            <div class="row mb-2">
                <label class="form-label">Pengguna:</label>
                <select name="pengguna" class="form-control">
                    <option>Sebagai Pengguna</option>
                    <option value="Admin" {{ $user->pengguna == 'Admin'?'selected':'' }}>Admin</option>
                    <option value="Mahasiswa" {{ $user->pengguna == 'Mahasiswa'?'selected':'' }}>Mahasiswa</option>
                </select>
                @error('pengguna')
                <small class="text-danger">
                    {{ $message }}
                </small>
                @enderror
            </div>
            <div class="row mb-2">
                <label class="form-label">Password:</label>
                <input type="password" name="password" class="form-control">
                @error('password')
                <small class="text-danger">
                    {{ $message }}
                </small>
                @enderror
            </div>
            <div>
                <button type="submit" class="btn btn-sm btn-primary">
                    <i class="fas fa-save mr-2"></i>
                    Simpan Perubahan
                </button>
            </div>
            </form>
        </div>
    </div>
</div>


@endsection

