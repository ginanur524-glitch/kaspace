@include('layouts/header')

<style>
    /* ==================== CUSTOM STYLE ==================== */

    /* Ubah warna header tabel */
    thead.bg-primary {
        background-color: #9EC6F3 !important;
        border-color: #9EC6F3 !important;
    }

    /* Ubah warna tombol "Tambah Data" */
    .btn-tambah {
        background-color: #BBDCE5 !important;
        border-color: #BBDCE5 !important;
        color: #000 !important;
    }

    /* Ubah warna tombol Excel */
    .btn-excel {
        background-color: #A3DC9A !important;
        border-color: #A3DC9A !important;
        color: #000 !important;
    }

    /* Ubah warna tombol PDF */
    .btn-pdf {
        background-color: #F08787 !important;
        border-color: #F08787 !important;
        color: #fff !important;
    }
</style>

<body id="page-top">

    <div id="wrapper">

        @include('layouts/sidebar')

        <div id="content-wrapper" class="d-flex flex-column">

            <div id="content">

                <!-- NAVBAR / TOPBAR -->
                <nav class="navbar navbar-expand navbar-light topbar mb-4 static-top shadow"
                    style="background-color: #D6F4ED">

                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>

                    <ul class="navbar-nav ml-auto">

                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="mr-2 d-none d-lg-inline text-dark small">
                                    {{ auth()->check() ? auth()->user()->nama : 'Guest' }}
                                </span>
                            </a>

                            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
                                aria-labelledby="userDropdown">

                                <div class="badge badge-success justify-content-center d-flex">
                                    {{ auth()->check() ? auth()->user()->jabatan : 'Tidak ada jabatan' }}
                                </div>

                                <div class="dropdown-divider"></div>

                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="dropdown-item">
                                        <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                                        Logout
                                    </button>
                                </form>
                            </div>
                        </li>

                    </ul>

                </nav>

                <div class="container-fluid">
                    @yield('content')
                </div>

            </div>

            <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>Copyright &copy; KASPACE 2025</span>
                    </div>
                </div>
            </footer>

        </div>

    </div>

    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

@include('layouts/footer')