@extends('layouts/app')

@section('content')
<h1 class="h3 mb-4 text-gray-800">
    <i class="fas fa-tachometer-alt mr-2"></i>
    Dashboard Siswa
</h1>

<div class="row">

    {{-- ========================== --}}
    {{-- CARD 1: JUMLAH SALDO KAS   --}}
    {{-- ========================== --}}
    <div class="col-12 mb-4">
        <div class="card shadow-sm border-0">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <div class="fw-semibold text-muted text-uppercase mb-2">
                        Jumlah Saldo Kas
                    </div>
                    <h4 class="mb-0 font-weight-bold text-gray-800">
                        Rp. {{ number_format($jumlahSaldo, 0, ',', '.') }}
                    </h4>
                </div>
                <div class="fs-2 text-info">
                    <i class="fas fa-wallet fa-2x text-gray-300"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- ========================== --}}
    {{-- CARD 2: STATUS TUNGGAKAN   --}}
    {{-- ========================== --}}
    <div class="col-12 mb-4">
        <div class="card shadow-sm border-0">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <div class="fw-semibold text-muted text-uppercase mb-2">
                        Status Tunggakan
                    </div>

                    @if($user->is_tunggakan)
                        <span class="badge bg-danger text-white px-3 py-2 rounded-pill">
                            ADA TUNGGAKAN
                        </span>
                    @else
                        <span class="badge bg-success text-white px-3 py-2 rounded-pill">
                            LUNAS
                        </span>
                    @endif
                </div>

                <div class="fs-2">
                    @if($user->is_tunggakan)
                        <i class="fas fa-exclamation-triangle fa-2x text-danger"></i>
                    @else
                        <i class="fas fa-check-circle fa-2x text-success"></i>
                    @endif
                </div>
            </div>
        </div>
    </div>

</div>
@endsection