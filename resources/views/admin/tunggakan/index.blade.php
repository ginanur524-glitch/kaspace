@extends('layouts/app')

@section('content')

@push('styles')
<!-- CSS yang di-push ke head (paling aman) -->
<style>
    /* sangat spesifik supaya tidak tertimpa */
    table#dataTable thead th,
    table#dataTable thead {
        background-color: #9EC6F3 !important;
        color: #000 !important;
        background-image: none !important;
    }

    /* tombol */
    .card .card-header .btn-add {
        background-color: #BBDCE5 !important;
        color: #000 !important;
        border: none !important;
    }
    .card .card-header .btn-excel {
        background-color: #A3DC9A !important;
        color: #000 !important;
        border: none !important;
    }
    .card .card-header .btn-pdf {
        background-color: #F08787 !important;
        color: #000 !important;
        border: none !important;
    }

    /* override kalau DataTables menambahkan style inline di thead */
    .dataTables_wrapper table#dataTable thead th {
        background-color: #9EC6F3 !important;
        color: #000 !important;
    }
</style>
@endpush

<h1 class="h3 mb-4 text-gray-800">
    <i class="fas fa-tasks alt mr-2"></i>
    {{ $title }}
</h1>

<div class="card">
    <div class="card-header d-flex flex-wrap justify-content-center justify-content-xl-between">
        <div class="mb-1 mr-2">
            <!-- inline style fallback -->
            <a href="{{ route('tunggakanCreate') }}"
               class="btn btn-sm btn-add"
               style="background-color:#BBDCE5 !important; color:#000 !important; border:none !important;">
                <i class="fas fa-plus mr-3"></i> Tambah Data
            </a>
        </div>

        <div>
            <a href="#"
               class="btn btn-sm btn-excel"
               style="background-color:#A3DC9A !important; color:#000 !important; border:none !important;">
                <i class="fas fa-file-excel mr-3"></i> Excel
            </a>

            <a href="#"
               class="btn btn-sm btn-pdf"
               style="background-color:#F08787 !important; color:#000 !important; border:none !important;">
                <i class="fas fa-file-pdf mr-3"></i> PDF
            </a>
        </div>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <!-- inline style pada thead sebagai fallback terakhir -->
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                <thead style="background-color:#9EC6F3 !important; color:#000 !important;">
                    <tr class="text-center">
                        <th style="background-color:#9EC6F3 !important; color:#000 !important;">No Absen</th>
                        <th style="background-color:#9EC6F3 !important; color:#000 !important;">Nama</th>
                        <th style="background-color:#9EC6F3 !important; color:#000 !important;">Tunggakan</th>
                        <th style="background-color:#9EC6F3 !important; color:#000 !important;">Jumlah Tunggakan</th>
                        <th style="background-color:#9EC6F3 !important; color:#000 !important;"><i class="fas fa-cog"></i></th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($tunggakan as $t)
                        <tr>
                            <td class="text-center">{{ $t->user->id ?? 'N/A' }}</td>
                            <td>{{ $t->user->nama ?? 'N/A' }}</td>

                            <td class="text-center">
                                <span class="badge badge-info badge-pill">
                                    {{ $t->user->is_tunggakan ? 'Ada Tunggakan' : 'Tidak Ada Tunggakan' }}
                                </span>
                            </td>

                            <td>{{ $t->jumlah_tunggakan }}</td>

                            <td class="text-center">
                                <a href="#" class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit"></i>
                                </a>

                                <a href="#" class="btn btn-danger btn-sm">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>

            </table>
        </div>
    </div>
</div>

@push('scripts')
<!-- Script override setelah DataTables finish, dan fallback jika DataTables tidak digunakan -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // fungsi untuk paksa styling thead
        function forceHeaderStyle() {
            var ths = document.querySelectorAll('table#dataTable thead th');
            ths.forEach(function(th) {
                th.style.backgroundColor = '#9EC6F3';
                th.style.color = '#000';
                th.style.backgroundImage = 'none';
            });
            var thead = document.querySelector('table#dataTable thead');
            if (thead) {
                thead.style.backgroundColor = '#9EC6F3';
                thead.style.color = '#000';
            }
        }

        // jalankan segera
        forceHeaderStyle();

        // Jika memakai jQuery + DataTables, tunggu inisialisasi DataTables lalu override lagi
        if (window.jQuery && $.fn.dataTable) {
            // jika sudah di-init, bind event init.dt
            $('#dataTable').on('init.dt', function () {
                forceHeaderStyle();
            });

            // beberapa plugin/render melakukan perubahan setelah delay, jalankan beberapa kali sebagai safety
            setTimeout(forceHeaderStyle, 200);
            setTimeout(forceHeaderStyle, 600);
        } else {
            // jika tidak memakai DataTables, lakukan sekali lagi setelah 200ms
            setTimeout(forceHeaderStyle, 200);
        }
    });
</script>
@endpush

@endsection
