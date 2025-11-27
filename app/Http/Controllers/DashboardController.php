<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Pemasukan; // Import Model Pemasukan
use App\Models\Pengeluaran; // Import Model Pengeluaran
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(){
        
        // 1. Hitung Total Pemasukan
        $totalPemasukan = Pemasukan::sum('jumlah');

        // 2. Hitung Total Pengeluaran
        $totalPengeluaran = Pengeluaran::sum('jumlah');

        // 3. Hitung Jumlah Saldo (Pemasukan - Pengeluaran)
        $jumlahSaldo = $totalPemasukan - $totalPengeluaran;

        // 🆕 4. Tambahkan Jumlah Uang Kas per Siswa (misalnya Rp 5.000 per minggu)
        // Kalau nanti mau dibuat dinamis dari database, tinggal ubah bagian ini.
        $jumlahKasPerSiswa = 5000;

        // 5. Kumpulkan semua data untuk dikirim ke view
        $data = array(
            "title"            => "Dashboard",
            "menuDasboard"     => "active",
            "jumlahUser"       => User::count(),
            "jumlahAdmin"      => User::where('jabatan', 'Admin')->count(),
            "jumlahSiswa"      => User::where('jabatan', 'Siswa')->count(),
            "jumlahTunggakan"  => User::where('is_tunggakan', True)->count(),
            "jumlahLunas"      => User::where('is_tunggakan', False)->count(),
            "jumlahSaldo"      => $jumlahSaldo,
            "jumlahKasPerSiswa"=> $jumlahKasPerSiswa, // ✅ kirim variabel baru ke view
        );

        return view('dashboard', $data);
    }
}
