@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <h3 class="mb-4">Edit Data Pemasukan</h3>

    <form action="{{ route('pemasukan.update', $pemasukan->id) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')

        <div class="mb-3">
            <label>Nama Siswa</label>
            <input type="text" name="nama_siswa" class="form-control" value="{{ $pemasukan->nama_siswa }}" required>
        </div>

        <div class="mb-3">
            <label>Jumlah</label>
            <input type="number" name="jumlah" class="form-control" value="{{ $pemasukan->jumlah }}" required>
        </div>

        <div class="mb-3">
            <label>Metode Pembayaran</label>
            <select name="metode_pembayaran" class="form-control" required>
                <option value="Tunai" {{ $pemasukan->metode_pembayaran == 'Tunai' ? 'selected' : '' }}>Tunai</option>
                <option value="Transfer Bank" {{ $pemasukan->metode_pembayaran == 'Transfer Bank' ? 'selected' : '' }}>Transfer Bank</option>
                <option value="Dana" {{ $pemasukan->metode_pembayaran == 'Dana' ? 'selected' : '' }}>Dana</option>
                <option value="E-Wallet" {{ $pemasukan->metode_pembayaran == 'E-Wallet' ? 'selected' : '' }}>E-Wallet</option>
            </select>
        </div>

        <div class="mb-3">
            <label>Tanggal</label>
            <input type="date" name="tanggal" class="form-control" value="{{ $pemasukan->tanggal }}" required>
        </div>

        <div class="mb-3">
            <label>Bukti Pembayaran</label><br>
            @if($pemasukan->bukti)
                <img src="{{ asset('uploads/bukti/'.$pemasukan->bukti) }}" width="100" class="mb-2"><br>
            @endif
            <input type="file" name="bukti" class="form-control">
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('pemasukan.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
