@extends('layout.app')

@section('content')

<!-- Page Heading -->
<h1 class="h3 mb-4 text-gray-800">
    <i class="fas fa-fw fa-plus alt mr-2"></i>
    {{$title}}
</h1>

<div class="card">
    <div class="card-header">
            <a href="{{ route('user') }}" class="btn btn-sm btn-primary">
                <i class="fas fa-arrow-left mr-2"></i>Kembali</a>
        <div class="card-body">
            <form action="{{ route('userStore') }}" method="POST">
            @csrf
            <div class="row mb-2">
                <label class="form-label">Nama:</label>
                <input type="text" name="nama" class="form-control" value="{{ old('nama') }}">
                @error('nama')
                <small class="text-danger">
                    {{ $message }}
                </small>
                @enderror
            </div>
            <div class="row mb-2">
                <label class="form-label">Email:</label>
                <input type="email" name="email" class="form-control" value="{{ old('email') }}">
                @error('email')
                <small class="text-danger">
                    {{ $message }}
                </small>
                @enderror
            </div>
            <div class="row mb-2">
                <label class="form-label">Pengguna:</label>
                <select name="pengguna" class="form-control">
                    <option selected disabled>Sebagai Pengguna</option>
                    <option value="Admin">Admin</option>
                    <option value="Mahasiswa">Mahasiswa</option>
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
                    Simpan
                </button>
            </div>
            </form>
        </div>
    </div>
</div>


@endsection

