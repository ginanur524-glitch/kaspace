@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <h3 class="mb-4">Edit Data Pengeluaran</h3>

    <form action="{{ route('pengeluaran.update', $pengeluaran->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Nama Pengeluaran</label>
            <input
                type="text"
                name="nama_pengeluaran"
                class="form-control @error('nama_pengeluaran') is-invalid @enderror"
                value="{{ old('nama_pengeluaran', $pengeluaran->nama_pengeluaran) }}"
                required>
            @error('nama_pengeluaran')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-3">
            <label>Jumlah (Rp)</label>
            <input
                type="number"
                name="jumlah"
                class="form-control @error('jumlah') is-invalid @enderror"
                value="{{ old('jumlah', $pengeluaran->jumlah) }}"
                required>
            @error('jumlah')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-3">
            <label>Tanggal</label>
            <input
                type="date"
                name="tanggal"
                class="form-control @error('tanggal') is-invalid @enderror"
                value="{{ old('tanggal', $pengeluaran->tanggal) }}"
                required>
            @error('tanggal')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-3">
            <label>Bukti Pengeluaran</label><br>
            @if($pengeluaran->bukti)
                <img src="{{ asset('storage/'.$pengeluaran->bukti) }}" width="100" class="mb-2 rounded"><br>
            @endif
            <input type="file" name="bukti" class="form-control @error('bukti') is-invalid @enderror">
            @error('bukti')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('pengeluaran.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
