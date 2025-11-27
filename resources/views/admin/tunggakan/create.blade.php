@extends('layouts/app')

@section('content')
 <h1 class="h3 mb-4 text-gray-800">
    <i class="fas fa-plus mr-2"></i>
    {{ $title }}
</h1>



<div class="card">
    <div class="card-header">
        <a href="{{ route('tunggakan') }}" class="btn btn-sm btn-success">
            <i class="fas fa-arrow-left mr-2"></i>
        Kembali</a>
    </div>

    <form action="{{ route('tunggakanStore') }}" method="post">
        @csrf
    <div class="card-body">
        <div class="col-xl-12 mb-1">
            <label class="form-label">
                <span class="text-danger">*</span>
                No Absen :
            </label>
            <input type="number" name="id" class="form-control @error('id') is-invalid
            @enderror" value="{{ old('id') }}">
            @error('id')
            <small class="text_danger">
                {{ $message }}
            </small>
            @enderror
        </div>
       <div class="row mb-4">
        <div class="col-xl-12">
            <label class="form-label">
                <span class="text-danger">*</span>
                Nama :
            </label>
            <input type="text" name="nama" class="form-control @error('nama') is-invalid
            @enderror" value="{{ old('nama') }}">
            @error('nama')
            <small class="text_danger">
                {{ $message }}
            </small>
            @enderror
       <div class="row mb-4">
        <div class="col-xl-12">
            <label class="form-label">
                <span class="text-danger">*</span>
                Tunggakan :
            </label>
            <select name="i" class="form-control @error('is_tunggakan') is-invalid
            @enderror" value="{{ old('is_tunggakan') }}">
                <option selected disabled> Apakah Siswa Ini Memiliki Tunggakan?  </option>
                <option value="1">Ada Tunggakan</option>
                <option value="0">Tidak Ada Tunggakan</option>
            </select>
            @error('is_tunggakan')
            <small class="text_danger">
                {{ $message }}
            </small>
            @enderror
            <div class="row mb-4">
        <div class="col-xl-12">
            <label class="form-label">
                <span class="text-danger">*</span>
                Jumlah Tunggakan :
            </label>
            <input type="text" name="jumlah_tunggakan" class="form-control @error('jumlah_tunggakan') is-invalid
            @enderror" value="{{ old('jumlah_tunggakan') }}">
            @error('jumlah_tunggakan')
            <small class="text_danger">
                {{ $message }}
            </small>
            @enderror
        </div>
       </div>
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

@endsection
