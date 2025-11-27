<?php

namespace App\Http\Controllers;

use App\Models\Pengeluaran;
use Illuminate\Http\Request;
use Rap2hpoutre\FastExcel\FastExcel;
use Barryvdh\DomPDF\Facade\Pdf;

class PengeluaranController extends Controller
{
    // Tampilkan semua data pengeluaran
    public function index(Request $request)
{
    $search = $request->search;

    $pengeluaran = Pengeluaran::when($search, function ($query, $search) {
        return $query->where('nama_pengeluaran', 'like', '%' . $search . '%');
    })
    ->orderBy('tanggal', 'desc')
    ->paginate(10)
    ->appends(['search' => $search]); // biar kata pencarian tetap ada di pagination

    $title = 'Data Pengeluaran';
    return view('admin.pengeluaran.index', compact('pengeluaran', 'title', 'search'));
}


    // Form tambah pengeluaran
    public function create()
    {
        $title = 'Tambah Data Pengeluaran';
        return view('admin.pengeluaran.create', compact('title'));
    }

    // Simpan data pengeluaran baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_pengeluaran' => 'required|string|max:255',
            'jumlah' => 'required|numeric|min:0',
            'tanggal' => 'required|date',
            'bukti' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('bukti')) {
            $filename = time().'_'.$request->bukti->getClientOriginalName();
            $request->bukti->move(public_path('uploads/bukti'), $filename);
            $validated['bukti'] = $filename;
        }

        Pengeluaran::create($validated);
        return redirect()->route('pengeluaran.index')->with('success', 'Data pengeluaran berhasil ditambahkan.');
    }

    // Form edit pengeluaran
    public function edit($id)
    {
        $pengeluaran = Pengeluaran::findOrFail($id);
        $title = 'Edit Data Pengeluaran';
        return view('admin.pengeluaran.edit', compact('pengeluaran', 'title'));
    }

    // Update data pengeluaran
    public function update(Request $request, $id)
    {
        $pengeluaran = Pengeluaran::findOrFail($id);
        $validated = $request->validate([
            'nama_pengeluaran' => 'required|string|max:255',
            'jumlah' => 'required|numeric|min:0',
            'tanggal' => 'required|date',
            'bukti' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('bukti')) {
            if ($pengeluaran->bukti && file_exists(public_path('uploads/bukti/'.$pengeluaran->bukti))) {
                unlink(public_path('uploads/bukti/'.$pengeluaran->bukti));
            }
            $filename = time().'_'.$request->bukti->getClientOriginalName();
            $request->bukti->move(public_path('uploads/bukti'), $filename);
            $validated['bukti'] = $filename;
        }

        $pengeluaran->update($validated);
        return redirect()->route('pengeluaran.index')->with('success', 'Data pengeluaran berhasil diperbarui.');
    }

    // Hapus data pengeluaran
    public function destroy($id)
    {
        $pengeluaran = Pengeluaran::findOrFail($id);
        if ($pengeluaran->bukti && file_exists(public_path('uploads/bukti/'.$pengeluaran->bukti))) {
            unlink(public_path('uploads/bukti/'.$pengeluaran->bukti));
        }
        $pengeluaran->delete();
        return redirect()->route('pengeluaran.index')->with('success', 'Data pengeluaran berhasil dihapus.');
    }

    // Export Excel
    public function exportExcel()
    {
        $pengeluaran = Pengeluaran::all();
        return (new FastExcel($pengeluaran))->download('pengeluaran.xlsx');
    }

    // Export PDF
    public function exportPdf()
    {
        $pengeluaran = Pengeluaran::all();
        $pdf = Pdf::loadView('admin.pengeluaran.pdf', compact('pengeluaran'));
        return $pdf->download('pengeluaran_' . date('Y-m-d_H-i-s') . '.pdf');
    }
}
