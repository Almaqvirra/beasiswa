<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\pendaftaran;
use App\Models\beasiswa;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PendaftaranController extends Controller
{
    public function index()
    {
        $pendaftarans = Auth::user()->pendaftarans()->with('beasiswa')->get();
        return view('pendaftaran.index', compact('pendaftarans'));
    }

    public function create($beasiswa_id = null)
    {
        if ($beasiswa_id) {
            $beasiswa = beasiswa::findOrFail($beasiswa_id);
            return view('pendaftaran.create', compact('beasiswa'));
        } else {
            $beasiswa = beasiswa::all();
            return view('pendaftaran.select_beasiswa', compact('beasiswa'));
        }
    }

    public function store(Request $request)
    {
        $request->validate([
            'beasiswa_id' => 'required|exists:beasiswa,id',
            'nama_lengkap' => 'required|string|max:255',
            'email' => 'required|email',
            'no_hp' => 'required|string|max:20',
            'alamat' => 'required|string',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'sekolah_asal' => 'required|string|max:255',
            'nilai_rata_rata' => 'required|numeric|min:0|max:100',
            'prestasi' => 'nullable|string',
            'alasan' => 'required|string',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $data = $request->all();
        $data['user_id'] = Auth::id();

        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('pendaftaran_foto', 'public');
            $data['foto'] = $fotoPath;
        }

        $pendaftaran = pendaftaran::create($data);

        // Log untuk debugging
        \Log::info('Pendaftaran berhasil dibuat', [
            'id' => $pendaftaran->id,
            'user_id' => $pendaftaran->user_id,
            'beasiswa_id' => $pendaftaran->beasiswa_id,
            'nama_lengkap' => $pendaftaran->nama_lengkap,
            'status' => $pendaftaran->status,
        ]);

        return redirect()->route('pendaftaran.index')->with('success', 'Pendaftaran beasiswa berhasil dikirim!');
    }

    public function show($id)
    {
        $pendaftaran = pendaftaran::where('user_id', Auth::id())->findOrFail($id);
        return view('pendaftaran.show', compact('pendaftaran'));
    }
}
