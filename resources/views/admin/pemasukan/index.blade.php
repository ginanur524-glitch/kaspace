@extends('layouts.app')

@section('content')
<h1 class="h3 mb-4 text-gray-800">
    <i class="fas fa-money-bill-wave mr-2"></i>
    Data Pemasukan
</h1>

<div class="card shadow mb-4">
    <div class="card-header d-flex flex-wrap justify-content-center justify-content-xl-between align-items-center">
        {{-- Tombol Tambah --}}
        <div class="mb-2 mr-2">
            <a href="{{ route('pemasukan.create') }}" class="btn btn-sm btn-primary">
                <i class="fas fa-plus mr-2"></i> Tambah Data
            </a>
        </div>

        {{-- Tombol Ekspor --}}
        <div class="mb-2 d-flex flex-wrap" style="gap: 5px;">
            <a href="{{ route('pemasukan.export') }}" class="btn btn-sm btn-success">
                <i class="fas fa-file-excel mr-2"></i> Excel
            </a>
            <a href="{{ route('pemasukan.exportPdf') }}" class="btn btn-sm btn-danger">
                <i class="fas fa-file-pdf mr-2"></i> PDF
            </a>
        </div>
    </div>

    <div class="card-body">
        {{-- Pesan sukses --}}
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        {{-- Tabel --}}
        <div class="table-responsive">
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                <thead class="bg-primary text-white">
                    <tr class="text-center">
                        <th>No</th>
                        <th>Nama Siswa</th>
                        <th>Jumlah</th>
                        <th>Metode Pembayaran</th>
                        <th>Tanggal</th>
                        <th>Bukti</th>
                        <th><i class="fas fa-cog"></i></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pemasukan as $i => $item)
                    <tr>
                        <td class="text-center">{{ $i + 1 }}</td>
                        <td>{{ $item->nama_siswa }}</td>
                        <td>Rp {{ number_format($item->jumlah, 0, ',', '.') }}</td>
                        <td class="text-center">
                            <span class="badge badge-info">{{ $item->metode_pembayaran }}</span>
                        </td>
                        <td class="text-center">{{ $item->tanggal }}</td>
                        <td class="text-center">
                            @if($item->bukti)
                                <a href="{{ asset('uploads/bukti/'.$item->bukti) }}" target="_blank">
                                    <img src="{{ asset('uploads/bukti/'.$item->bukti) }}" width="60" alt="bukti" class="img-thumbnail">
                                </a>
                            @else
                                <span class="badge badge-secondary">Tidak ada</span>
                            @endif
                        </td>
                        <td class="text-center">
                            {{-- Tombol Edit --}}
                            <a href="{{ route('pemasukan.edit', $item->id) }}" class="btn btn-sm btn-warning">
                                <i class="fas fa-edit"></i>
                            </a>

                            {{-- Tombol Hapus pakai Modal --}}
                            <button type="button" class="btn btn-sm btn-danger" data-toggle="modal" data-target="#modalDelete{{ $item->id }}">
                                <i class="fas fa-trash"></i>
                            </button>

                            {{-- Include Modal --}}
                            @include('admin.pemasukan.modal', ['item' => $item])
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center">Tidak ada data pemasukan</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection