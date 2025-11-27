<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Tunggakan;
use App\Models\Pemasukan;     // Digunakan untuk menghitung total saldo
use App\Models\Pengeluaran;   // Digunakan untuk menghitung total saldo

class SiswaController extends Controller
{
    /**
     * Menampilkan dashboard untuk siswa (pengguna non-admin).
     */
    public function dashboard()
    {
        $user = Auth::user();
        
        // --- LOGIKA PERHITUNGAN SALDO KAS KESELURUHAN ---
        // 1. Hitung total pemasukan
        $totalPemasukan = Pemasukan::sum('jumlah'); 
        
        // 2. Hitung total pengeluaran
        $totalPengeluaran = Pengeluaran::sum('jumlah');
        
        // 3. Hitung jumlah saldo
        $jumlahSaldo = $totalPemasukan - $totalPengeluaran;
        // --------------------------------------------------

        return view('siswa.dashboard', [
            'user'          => $user,
            'title'         => 'Dashboard Siswa',
            'jumlahSaldo'   => $jumlahSaldo, // Mengirim data saldo ke view
        ]);
    }

    /**
     * Menampilkan data tunggakan milik siswa yang sedang login.
     */
    public function tunggakan()
    {
        $user = Auth::user();

        // Ambil tunggakan berdasarkan user_id
        $tunggakan = Tunggakan::where('user_id', $user->id)->get();

        return view('siswa.tunggakan', [
            'user'      => $user,
            'tunggakan' => $tunggakan,
            'title'     => 'Data Tunggakan'
        ]);
    }

    /**
     * (Opsional) Fungsi untuk export data tunggakan ke PDF.
     */
    public function tunggakanPdf()
    {
        $user = Auth::user();
        $tunggakan = Tunggakan::where('user_id', $user->id)->get();

        // Untuk testing dulu, return view biasa
        return view('siswa.tunggakan-pdf', [
            'user'      => $user,
            'tunggakan' => $tunggakan,
            'title'     => 'Export PDF Tunggakan'
        ]);
    }
}