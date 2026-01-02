@extends('layout.app')

@section('content')

<!-- Page Heading -->
<h1 class="h3 mb-4 text-gray-800">
    <i class="fas fa-fw fa-plus alt mr-2"></i>
    {{$title}}
</h1>

<div class="card">
    <div class="card-header">
            <a href="{{ route('tugas') }}" class="btn btn-sm btn-primary">
                <i class="fas fa-arrow-left mr-2"></i>Kembali</a>
        <div class="card-body">
            <form action="{{ route('tugasUpdate', $tugas->id) }}" method="POST">
            @csrf
            <div class="row mb-2">
                <label class="form-label">Nama:</label>
                <input type="text" value="{{ $tugas->user->nama }}" class="form-control" disabled>
            </div>
            <div class="row mb-2">
                <label class="form-label">Tugas:</label>
                <textarea name="tugas" rows="5" class="form-control">{{ $tugas->tugas }}</textarea>
                @error('tugas')
                <small class="text-danger">
                    {{ $message }}
                </small>
                @enderror
            </div>
            <div class="row mb-2">
                <label class="form-label">Tanggal Mulai:</label>
               <input type="date" name="tanggal_mulai" class="form-control" value="{{ $tugas->tanggal_mulai }}">
                @error('tanggal_mulai')
                <small class="text-danger">
                    {{ $message }}
                </small>
                @enderror
            </div>
            <div class="row mb-2">
                <label class="form-label">Tanggal Selesai:</label>
               <input type="date" name="tanggal_selesai" class="form-control" value="{{ $tugas->tanggal_selesai }}">
                @error('tanggal_selesai')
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

