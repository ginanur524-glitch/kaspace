@extends('layouts/app')

@section('content')
<h1 class="h3 mb-4 text-gray-800">
    <i class="fas fa-minus mr-2"></i>
    Tambah Data Pengeluaran
</h1>

<div class="card shadow">
    <div class="card-header">
        <a href="{{ route('pengeluaran.index') }}" class="btn btn-sm btn-success">
            <i class="fas fa-arrow-left mr-2"></i>
            Kembali
        </a>
    </div>

    <form action="{{ route('pengeluaran.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="card-body">

            {{-- Nama Pengeluaran --}}
            <div class="col-xl-12 mb-3">
                <label class="form-label">
                    <span class="text-danger">*</span>
                    Nama Pengeluaran :
                </label>
                <input type="text" name="nama_pengeluaran" class="form-control @error('nama_pengeluaran') is-invalid @enderror"
                       value="{{ old('nama_pengeluaran') }}" placeholder="Masukkan nama pengeluaran">
                @error('nama_pengeluaran')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            {{-- Tanggal --}}
            <div class="col-xl-12 mb-3">
                <label class="form-label">
                    <span class="text-danger">*</span>
                    Tanggal :
                </label>
                <input type="date" name="tanggal" class="form-control @error('tanggal') is-invalid @enderror"
                       value="{{ old('tanggal') }}">
                @error('tanggal')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            {{-- Jumlah --}}
            <div class="col-xl-12 mb-3">
                <label class="form-label">
                    <span class="text-danger">*</span>
                    Jumlah (Rp) :
                </label>
                <input type="number" name="jumlah" class="form-control @error('jumlah') is-invalid @enderror"
                       value="{{ old('jumlah') }}" placeholder="Masukkan jumlah pengeluaran">
                @error('jumlah')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            {{-- Bukti Pengeluaran --}}
            <div class="col-xl-12 mb-4">
                <label class="form-label">Bukti Pengeluaran (Opsional) :</label>
                <input type="file" name="bukti" class="form-control @error('bukti') is-invalid @enderror">
                @error('bukti')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            {{-- Tombol Simpan --}}
            <div>
                <button type="submit" class="btn btn-sm btn-primary">
                    <i class="fas fa-save mr-2"></i>
                    Simpan
                </button>
            </div>

        </div>
    </form>
</div>
@endsection
