<?php

namespace App\Http\Controllers;

use App\Models\Pemasukan;
use Illuminate\Http\Request;
use Rap2hpoutre\FastExcel\FastExcel;
use Barryvdh\DomPDF\Facade\Pdf;

class PemasukanController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $pemasukan = Pemasukan::when($search, function ($query, $search) {
            return $query->where('nama_siswa', 'like', '%' . $search . '%');
        })->latest()->get();

        $title = 'Data Pemasukan';
        return view('admin.pemasukan.index', compact('pemasukan', 'title'));
    }

    public function create()
    {
        $title = 'Tambah Data Pemasukan';
        return view('admin.pemasukan.create', compact('title'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_siswa' => 'required|string|max:255',
            'jumlah' => 'required|numeric|min:0',
            'metode_pembayaran' => 'required|string|max:100',
            'tanggal' => 'required|date',
            'bukti' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('bukti')) {
            $filename = time().'_'.$request->bukti->getClientOriginalName();
            $request->bukti->move(public_path('uploads/bukti'), $filename);
            $validated['bukti'] = $filename;
        }

        Pemasukan::create($validated);
        return redirect()->route('pemasukan.index')->with('success', 'Data pemasukan berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $pemasukan = Pemasukan::findOrFail($id);
        $title = 'Edit Data Pemasukan';
        return view('admin.pemasukan.edit', compact('pemasukan', 'title'));
    }

    public function update(Request $request, $id)
    {
        $pemasukan = Pemasukan::findOrFail($id);
        $validated = $request->validate([
            'nama_siswa' => 'required|string|max:255',
            'jumlah' => 'required|numeric|min:0',
            'metode_pembayaran' => 'required|string|max:100',
            'tanggal' => 'required|date',
            'bukti' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('bukti')) {
            if ($pemasukan->bukti && file_exists(public_path('uploads/bukti/'.$pemasukan->bukti))) {
                unlink(public_path('uploads/bukti/'.$pemasukan->bukti));
            }
            $filename = time().'_'.$request->bukti->getClientOriginalName();
            $request->bukti->move(public_path('uploads/bukti'), $filename);
            $validated['bukti'] = $filename;
        }

        $pemasukan->update($validated);
        return redirect()->route('pemasukan.index')->with('success', 'Data pemasukan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $pemasukan = Pemasukan::findOrFail($id);
        if ($pemasukan->bukti && file_exists(public_path('uploads/bukti/'.$pemasukan->bukti))) {
            unlink(public_path('uploads/bukti/'.$pemasukan->bukti));
        }
        $pemasukan->delete();
        return redirect()->route('pemasukan.index')->with('success', 'Data pemasukan berhasil dihapus.');
    }

    // Export Excel
    public function exportExcel()
    {
        $pemasukan = Pemasukan::all();
        return (new FastExcel($pemasukan))->download('pemasukan.xlsx');
    }

    // Export PDF
    public function exportPdf()
    {
        $pemasukan = Pemasukan::all();
        $pdf = Pdf::loadView('admin.pemasukan.pdf', compact('pemasukan'));
        return $pdf->download('pemasukan_' . date('Y-m-d_H-i-s') . '.pdf');
    }
}
