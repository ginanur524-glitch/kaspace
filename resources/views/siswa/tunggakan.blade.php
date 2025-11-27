@extends('layouts.app')

@section('content')
<div class="container">
  <div class="d-flex align-items-center justify-content-between mb-3">
    <h3 class="mb-0">Data Tunggakan</h3>
    
  </div>

  <div class="card shadow-sm border-0">
    <div class="card-body">
      <div class="row mb-2">
        <div class="col-sm-4 text-muted">Nama</div>
        <div class="col-sm-8">: {{ $user->nama ?? $user->name }}</div>
      </div>

      <div class="row mb-2">
        <div class="col-sm-4 text-muted">Email</div>
        <div class="col-sm-8">: {{ $user->email }}</div>
      </div>

      <div class="row mb-2">
        <div class="col-sm-4 text-muted">Status Tunggakan</div>
        <div class="col-sm-8">
          :
          @if($user->is_tunggakan)
            <span class="text-white badge bg-danger">Ada Tunggakan</span>
          @else
            <span class="text-white badge bg-success">Tidak Ada Tunggakan</span>
          @endif
        </div>
      </div>

      <div class="row">
        <div class="col-sm-4 text-muted">Jumlah Tunggakan</div>
        <div class="col-sm-8">
          : Rp {{ number_format($user->jumlah_tunggakan ?? 0, 0, ',', '.') }}
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
