<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\pendaftaran;
use App\Exports\PendaftaranExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf as PDF; 
use Illuminate\Http\JsonResponse;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalPendaftaran = pendaftaran::count();
        $pendingPendaftaran = pendaftaran::where('status', 'pending')->count();
        $approvedPendaftaran = pendaftaran::where('status', 'approved')->count();
        $rejectedPendaftaran = pendaftaran::where('status', 'rejected')->count();

        $recentPendaftarans = pendaftaran::with('user', 'beasiswa')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalPendaftaran',
            'pendingPendaftaran',
            'approvedPendaftaran',
            'rejectedPendaftaran',
            'recentPendaftarans'
        ));
    }

    public function managePendaftaran()
    {
        $pendaftarans = pendaftaran::with('user', 'beasiswa')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('admin.pendaftaran.index', compact('pendaftarans'));
    }

    public function showPendaftaran($id)
    {
        $pendaftaran = pendaftaran::with('user', 'beasiswa')->findOrFail($id);
        return view('admin.pendaftaran.show', compact('pendaftaran'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,approved,rejected',
        ]);

        $pendaftaran = pendaftaran::findOrFail($id);
        $pendaftaran->update(['status' => $request->status]);

        return redirect()->back()->with('success', 'Status pendaftaran berhasil diperbarui.');
    }

    public function destroyPendaftaran($id)
    {
        $pendaftaran = pendaftaran::findOrFail($id);
        $pendaftaran->delete();

        return redirect()->route('admin.pendaftaran.index')->with('success', 'Pendaftaran berhasil dipindahkan ke data sampah.');
    }

    public function trashedPendaftaran()
    {
        $pendaftarans = pendaftaran::onlyTrashed()->with('user', 'beasiswa')
            ->orderBy('deleted_at', 'desc')
            ->paginate(10);

        return view('admin.pendaftaran.trashed', compact('pendaftarans'));
    }

    public function restorePendaftaran($id)
    {
        $pendaftaran = pendaftaran::withTrashed()->findOrFail($id);
        $pendaftaran->restore();

        return redirect()->route('admin.pendaftaran.index')->with('success', 'Pendaftaran berhasil dikembalikan.');
    }

    public function forceDeletePendaftaran($id)
    {
        $pendaftaran = pendaftaran::withTrashed()->findOrFail($id);
        $pendaftaran->forceDelete();

        return redirect()->route('admin.pendaftaran.index')->with('success', 'Pendaftaran berhasil dihapus permanen.');
    }

    public function exportData()
    {
        // Generate PDF using the PendaftaranExport class
        $pdf = PDF::loadView('admin.pendaftaran.export', ['pendaftarans' => pendaftaran::all()]);
        return $pdf->download('pendaftaran.pdf');
    }
    public function exportExcel()
    {
        return Excel::download(new PendaftaranExport, 'pendaftaran.xlsx');
    }

    // Return pendaftaran stats as JSON for Chart.js
    public function pendaftaranStats(): JsonResponse
    {
        $total = pendaftaran::count();
        $pending = pendaftaran::where('status', 'pending')->count();
        $approved = pendaftaran::where('status', 'approved')->count();
        $rejected = pendaftaran::where('status', 'rejected')->count();

        return response()->json([
            'total' => $total,
            'pending' => $pending,
            'approved' => $approved,
            'rejected' => $rejected,
        ]);
    }
}
