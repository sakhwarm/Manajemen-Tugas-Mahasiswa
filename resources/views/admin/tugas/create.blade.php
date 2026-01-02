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
            <form action="{{ route('tugasStore') }}" method="POST">
            @csrf
            <div class="row mb-2">
                <label class="form-label">Nama:</label>
                <select name="user_id" class="form-control">
                    <option selected disabled>Pilih Nama</option>
                    @foreach ($user as $item)
                        <option value="{{ $item->id }}">{{ $item->nama }}</option>
                    @endforeach
                </select>
                @error('user_id')
                <small class="text-danger">
                    {{ $message }}
                </small>
                @enderror
            </div>
            <div class="row mb-2">
                <label class="form-label">Tugas:</label>
                <textarea name="tugas" rows="5" class="form-control"></textarea>
                @error('tugas')
                <small class="text-danger">
                    {{ $message }}
                </small>
                @enderror
            </div>
            <div class="row mb-2">
                <label class="form-label">Tanggal Mulai:</label>
               <input type="date" name="tanggal_mulai" class="form-control">
                @error('tanggal_mulai')
                <small class="text-danger">
                    {{ $message }}
                </small>
                @enderror
            </div>
            <div class="row mb-2">
                <label class="form-label">Tanggal Selesai:</label>
               <input type="date" name="tanggal_selesai" class="form-control">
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

