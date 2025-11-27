<!-- Sidebar -->
<ul class="navbar-nav bg-purple sidebar sidebar-dark accordion" id="accordionSidebar">

    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="#">
        <div class="sidebar-brand-icon rotate-n-15">
            <i class="fas fa-tasks"></i>
        </div>
        <div class="sidebar-brand-text mx-3">KASPACE</div>
    </a>

    <hr class="sidebar-divider my-0">

    @auth
        <!-- Nav Item - Dashboard -->
        <li class="nav-item {{ $menuDasboard ?? '' }}">
            @if(auth()->user()->jabatan === 'Admin')
                <a class="nav-link" href="{{ route('dashboard') }}">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
            @elseif(auth()->user()->jabatan === 'Siswa')
                <a class="nav-link" href="{{ route('dashboardSiswa') }}">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
            @endif
        </li>

        <hr class="sidebar-divider">

        {{-- Menu khusus Admin --}}
        @if(auth()->user()->jabatan === 'Admin')
            <div class="sidebar-heading">
                MENU ADMIN
            </div>

            <li class="{{ $menuAdminUser ?? '' }}">
                <a class="nav-link" href="{{ route('user') }}">
                    <i class="text-white fas fa-users"></i>
                    <span class="text-white">Data User</span>
                </a>
            </li>

            <li class="{{ $menuAdminPemasukan ?? '' }}">
                <a class="nav-link" href="{{ route('pemasukan.index') }}">
                    <i class="text-white fas fa-money-bill-wave"></i>
                    <span class="text-white">Data Pemasukan</span>
                </a>
            </li>

            <li class="{{ $menuAdminPengeluaran ?? '' }}">
                <a class="nav-link" href="{{ route('pengeluaran.index') }}">
                    <i class="text-white fas fa-receipt"></i>
                    <span class="text-white">Data Pengeluaran</span>
                </a>
            </li>

            <hr class="sidebar-divider my-0">
        @endif

        {{-- Menu khusus Siswa --}}
        @if(auth()->user()->jabatan === 'Siswa')
            <div class="sidebar-heading">
                MENU SISWA
            </div>

            <li class="nav-item">
                <a class="nav-link" href="{{ route('tunggakanSiswa') }}">
                    <i class="fas fa-tasks"></i>
                    <span>Detail Tunggakan</span>
                </a>
            </li>

            <hr class="sidebar-divider my-0">
        @endif
    @endauth

    <hr class="sidebar-divider d-none d-md-block">

    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>
</ul>

<!-- CUSTOM COLOR -->
<style>
    /* Background sidebar 1 warna (solid) */
    .bg-purple {
        background-color: #BBDCE5 !important;
    }
</style>
