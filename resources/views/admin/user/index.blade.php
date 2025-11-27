@extends('layouts/app')

@section('content')
 <h1 class="h3 mb-4 text-gray-800">
    <i class="fas fa-user-alt mr-2"></i>
    {{ $title }}
</h1>

<div class="card">
    <div class="card-header d-flex flex-wrap justify-content-center justify-content-xl-between">
     <div class="mb-1 mr-2">
        <a href="{{ route('userCreate') }}" class="btn btn-sm btn-primary">
            <i class="fas fa-plus mr-3"></i>
            Tambah Data
        </a>
     </div>
     <div>
        <a href="#" class="btn btn-sm btn-success">
            <i class="fas fa-file-excel mr-3"></i>
      Excel</a>
      <a href="#" class="btn btn-sm btn-danger">
            <i class="fas fa-file-excel mr-3"></i>
        PDF</a>
     </div>
     <div>
        
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                <thead class="bg-success text-white">
                    <tr class="text-center">
                        <th>No Absen</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Jabatan</th>
                        <th>Status</th>
                        <th>Jumlah Tunggakan</th>
                        <th><i class="fas fa-cog"></i></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($user as $item)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td>{{ $item->nama }}</td>
                        <td>
                            <span class="badge badge-info">{{ $item->email }}</span>
                        </td>
                        <td class="text-center">
                            @if ($item->jabatan=='Admin')
                                <span class="badge badge-dark">{{ $item->jabatan }}</span>
                            @else
                                <span class="badge badge-light">{{ $item->jabatan }}</span>
                            @endif
                        </td>
                        <td class="text-center">
                            @if ($item->is_tunggakan == false)
                                <span class="badge badge-primary">Tidak Ada Tunggakan</span>
                            @else
                                <span class="badge badge-danger">Ada Tunggakan</span>
                            @endif
                        </td>
                        <td>{{ $item->jumlah_tunggakan }}</td>
                        <td class="text-center">
                            <a href="{{ route('userEdit', $item->id) }}" class="btn btn-sm btn-warning">
                                <i class="fas fa-edit"></i>
                            </a>
                            <button class="btn btn-sm btn-danger" data-toggle="modal" data-target="#modalDelete{{ $item->id }}">
                                <i class="fas fa-trash"></i>
                            </button>
                            {{-- Modal per item --}}
                            @include('admin/user/modal', ['item' => $item])
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection