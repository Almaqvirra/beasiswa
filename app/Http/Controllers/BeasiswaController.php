<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\beasiswa;
use Barryvdh\DomPDF\Facade\Pdf as PDF;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\BeasiswaExport;

class BeasiswaController extends Controller
{
    public function index()
    {
        $beasiswa = beasiswa::all();
        return view('beasiswa.index', compact('beasiswa'));
    }

    // Admin methods
    public function adminIndex()
    {
        $beasiswa = beasiswa::orderBy('created_at', 'desc')->paginate(10);
        return view('admin.beasiswa.index', compact('beasiswa'));
    }

    public function create()
    {
        return view('admin.beasiswa.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|min:10|max:255',
            'deskripsi' => 'required|string|min:10',
        ], [
            'nama.min' => 'Nama beasiswa harus minimal 10 karakter.',
            'deskripsi.min' => 'Deskripsi beasiswa harus minimal 10 karakter.',
        ]);

        beasiswa::create($request->only(['nama', 'deskripsi']));

        return redirect()->route('admin.beasiswa.index')->with('success', 'Beasiswa berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $beasiswa = beasiswa::findOrFail($id);
        return view('admin.beasiswa.edit', compact('beasiswa'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|string|min:10|max:255',
            'deskripsi' => 'required|string|min:10',
        ], [
            'nama.min' => 'Nama beasiswa harus minimal 10 karakter.',
            'deskripsi.min' => 'Deskripsi beasiswa harus minimal 10 karakter.',
        ]);

        $beasiswa = beasiswa::findOrFail($id);
        $beasiswa->update($request->only(['nama', 'deskripsi']));

        return redirect()->route('admin.beasiswa.index')->with('success', 'Beasiswa berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $beasiswa = beasiswa::findOrFail($id);
        $beasiswa->delete();

        return redirect()->route('admin.beasiswa.index')->with('success', 'Beasiswa berhasil dipindahkan ke data sampah.');
    }

    public function trashed()
    {
        $beasiswa = beasiswa::onlyTrashed()->orderBy('deleted_at', 'desc')->paginate(10);
        return view('admin.beasiswa.trashed', compact('beasiswa'));
    }

    public function restore($id)
    {
        $beasiswa = beasiswa::withTrashed()->findOrFail($id);
        $beasiswa->restore();

        return redirect()->route('admin.beasiswa.index')->with('success', 'Beasiswa berhasil dikembalikan.');
    }

    public function forceDelete($id)
    {
        $beasiswa = beasiswa::withTrashed()->findOrFail($id);
        $beasiswa->forceDelete();

        return redirect()->route('admin.beasiswa.index')->with('success', 'Beasiswa berhasil dihapus permanen.');
    }

    // Export beasiswa list as PDF
    public function exportPdf()
    {
        $items = beasiswa::all();
        $pdf = PDF::loadView('admin.beasiswa.export', ['beasiswa' => $items]);
        return $pdf->download('beasiswa.pdf');
    }

    // Export beasiswa list as Excel
    public function exportExcel()
    {
        return Excel::download(new BeasiswaExport, 'beasiswa.xlsx');
    }
}
