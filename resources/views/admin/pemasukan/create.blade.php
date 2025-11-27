@extends('layouts/app')

@section('content')
<h1 class="h3 mb-4 text-gray-800">
    <i class="fas fa-plus mr-2"></i>
    Tambah Data Pemasukan
</h1>

<div class="card shadow">
    <div class="card-header">
        <a href="{{ route('pemasukan.index') }}" class="btn btn-sm btn-success">
            <i class="fas fa-arrow-left mr-2"></i>
            Kembali
        </a>
    </div>

    <form action="{{ route('pemasukan.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="card-body">

            {{-- Nama Siswa --}}
            <div class="col-xl-12 mb-3">
                <label class="form-label">
                    <span class="text-danger">*</span>
                    Nama Siswa :
                </label>
                <input type="text" name="nama_siswa" class="form-control @error('nama_siswa') is-invalid @enderror" 
                       value="{{ old('nama_siswa') }}" placeholder="Masukkan nama siswa">
                @error('nama_siswa')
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
                       value="{{ old('jumlah') }}" placeholder="Masukkan jumlah">
                @error('jumlah')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            {{-- Metode Pembayaran --}}
            <div class="col-xl-12 mb-3">
                <label class="form-label">
                    <span class="text-danger">*</span>
                    Metode Pembayaran :
                </label>
                <select name="metode_pembayaran" class="form-control @error('metode_pembayaran') is-invalid @enderror">
                    <option disabled selected>-- Pilih Metode Pembayaran --</option>
                    <option value="Tunai" {{ old('metode_pembayaran') == 'Tunai' ? 'selected' : '' }}>Tunai</option>
                    <option value="Transfer Bank" {{ old('metode_pembayaran') == 'Transfer Bank' ? 'selected' : '' }}>Transfer Bank</option>
                    <option value="Dana" {{ old('metode_pembayaran') == 'Dana' ? 'selected' : '' }}>Dana</option>
                    <option value="E-Wallet" {{ old('metode_pembayaran') == 'E-Wallet' ? 'selected' : '' }}>E-Wallet</option>
                </select>
                @error('metode_pembayaran')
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

            {{-- Bukti Pembayaran --}}
            <div class="col-xl-12 mb-4">
                <label class="form-label">Bukti Pembayaran (Opsional) :</label>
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