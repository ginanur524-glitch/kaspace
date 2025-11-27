@extends('layouts.app')

@section('content')
<h1 class="h3 mb-4 text-gray-800">
    <i class="fas fa-receipt mr-2"></i>
    Data Pengeluaran
</h1>

<div class="card shadow mb-4">
    <div class="card-header d-flex flex-wrap justify-content-center justify-content-xl-between align-items-center">
        {{-- Tombol Tambah --}}
        <div class="mb-2 mr-2">
            <a href="{{ route('pengeluaran.create') }}" class="btn btn-sm btn-primary">
                <i class="fas fa-plus mr-2"></i> Tambah Data
            </a>
        </div>

        {{-- Tombol Ekspor --}}
        <div class="mb-2 d-flex flex-wrap" style="gap: 5px;">
            <a href="{{ route('pengeluaran.exportPdf') }}" class="btn btn-sm btn-danger">
                <i class="fas fa-file-pdf mr-2"></i> Export PDF
            </a>
            <a href="{{ route('pengeluaran.exportExcel') }}" class="btn btn-sm btn-success">
                <i class="fas fa-file-excel mr-2"></i> Export Excel
            </a>
        </div>
    </div>

    <div class="card-body">
        {{-- Pesan sukses --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        {{-- Tabel --}}
        <div class="table-responsive">
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                <thead class="bg-primary text-white">
                    <tr class="text-center">
                        <th>No</th>
                        <th>Nama Pengeluaran</th>
                        <th>Tanggal</th>
                        <th>Jumlah</th>
                        <th>Bukti</th>
                        <th><i class="fas fa-cog"></i></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pengeluaran as $i => $item)
                    <tr>
                        <td class="text-center">{{ $pengeluaran->firstItem() + $i }}</td>
                        <td>{{ $item->nama_pengeluaran }}</td>
                        <td class="text-center">{{ \Carbon\Carbon::parse($item->tanggal)->format('d M Y') }}</td>
                        <td>Rp {{ number_format($item->jumlah, 0, ',', '.') }}</td>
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
                            <a href="{{ route('pengeluaran.edit', $item->id) }}" class="btn btn-sm btn-warning">
                                <i class="fas fa-edit"></i>
                            </a>

                            {{-- Tombol Hapus pakai Modal --}}
                            <button type="button" class="btn btn-sm btn-danger" data-toggle="modal" data-target="#modalDelete{{ $item->id }}">
                                <i class="fas fa-trash"></i>
                            </button>

                            {{-- Modal Hapus --}}
                            <div class="modal fade" id="modalDelete{{ $item->id }}" tabindex="-1" aria-labelledby="modalLabel{{ $item->id }}" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">
                                        <div class="modal-header bg-danger text-white">
                                            <h5 class="modal-title" id="modalLabel{{ $item->id }}">Konfirmasi Hapus</h5>
                                            <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body text-center">
                                            <p>Apakah kamu yakin ingin menghapus data pengeluaran:</p>
                                            <strong>{{ $item->nama_pengeluaran }}</strong>?
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                                            <form action="{{ route('pengeluaran.destroy', $item->id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger">Hapus</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center">Tidak ada data pengeluaran</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="d-flex justify-content-center mt-3">
            {{ $pengeluaran->links() }}
        </div>
    </div>
</div>

{{-- Script tambahan DataTables (opsional) --}}
@push('scripts')
<script>
    $(document).ready(function() {
        $('#dataTable').DataTable({
            "ordering": true,
            "paging": false, // Pagination sudah pakai Laravel
            "info": false
        });
    });
</script>
@endpush

@endsection
