<?php

namespace App\Http\Controllers;

use App\Models\Tunggakan;
use App\Models\User; // Pastikan model User sudah diimpor
use Illuminate\Http\Request;

class TunggakanController extends Controller
{
    /**
     * Menampilkan daftar data tunggakan.
     */
    public function index()
    {
        $data = [
            'title' => 'Data Tunggakan',
            'menuAdminTunggakan' => 'active',
            'tunggakan' => Tunggakan::get(),
        ];

        return view('admin/tunggakan/index', $data);
    }

    /**
     * Menampilkan form untuk membuat data tunggakan baru.
     */
    public function create()
    {
        // Mengambil semua data siswa (user) untuk dropdown
        $students = User::where('jabatan', 'Siswa')->get();

        $data = [
            'title' => 'Tambah Data Tunggakan',
            'menuAdminTunggakan' => 'active',
            'students' => $students,
        ];

        return view('admin/tunggakan/create', $data);
    }

    /**
     * Menyimpan data tunggakan yang baru dibuat ke database.
     */
    public function store(Request $request)
    {
        // Validasi data dari form
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'is_tunggakan' => 'required',
            'jumlah_tunggakan' => 'nullable|numeric',
        ]);

        // Menyimpan data ke tabel 'tunggakans'
        $tunggakan = Tunggakan::create([
            'user_id' => $request->user_id,
            'is_tunggakan' => $request->is_tunggakan,
            'jumlah_tunggakan' => $request->jumlah_tunggakan ?? 0,
        ]);

        // Mengubah nilai 'is_tunggakan' dari teks menjadi 0 atau 1
        $status_user = ($request->is_tunggakan == 'Ada Tunggakan') ? 1 : 0;

        // Memperbarui data 'is_tunggakan' di tabel 'users'
        User::where('id', $request->user_id)->update(['is_tunggakan' => $status_user]);

        // Redirect ke halaman daftar tunggakan dengan pesan sukses
        return redirect()->route('tunggakan.index')->with('success', 'Data tunggakan berhasil ditambahkan.');
    }
}