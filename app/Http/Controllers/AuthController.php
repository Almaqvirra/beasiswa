<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showRegisterForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        // Validasi input
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
            'no_hp' => 'required|string|max:15',
            'tanggal_lahir' => 'required|date',
            'alamat' => 'required|string',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'sekolah_asal' => 'required|string|max:255',
            'nilai_rata_rata' => 'required|numeric|min:0|max:100',
            'prestasi' => 'nullable|string',
            'alasan' => 'required|string',
            'foto' => 'nullable|image|mimes:jpg,png,gif|max:2048',
            'beasiswa_id' => 'required|exists:beasiswa,id',
        ]);

        // Simpan user baru
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'user', // Default role
        ]);

        // Handle upload foto jika ada
        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('pendaftaran', 'public');
        }

        // Simpan pendaftaran beasiswa
        $pendaftaran = new \App\Models\pendaftaran();
        $pendaftaran->user_id = $user->id;
        $pendaftaran->beasiswa_id = $request->beasiswa_id;
        $pendaftaran->nama_lengkap = $request->name;
        $pendaftaran->email = $request->email;
        $pendaftaran->no_hp = $request->no_hp;
        $pendaftaran->alamat = $request->alamat;
        $pendaftaran->tanggal_lahir = $request->tanggal_lahir;
        $pendaftaran->jenis_kelamin = $request->jenis_kelamin;
        $pendaftaran->sekolah_asal = $request->sekolah_asal;
        $pendaftaran->nilai_rata_rata = $request->nilai_rata_rata;
        $pendaftaran->prestasi = $request->prestasi;
        $pendaftaran->alasan = $request->alasan;
        $pendaftaran->foto = $fotoPath;
        $pendaftaran->status = 'pending';
        $pendaftaran->save();

        // Redirect ke halaman login dengan pesan sukses
        return redirect()->route('login')->with('success', 'Pendaftaran akun dan beasiswa berhasil! Silakan login untuk melihat status pendaftaran.');
    }

    public function login(Request $request)
    {
        // Validasi input
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Coba login
        if (Auth::attempt(['email' => $request->email, 'password' => $request->password], $request->remember)) {
            // Jika berhasil, redirect ke dashboard berdasarkan role
            if (Auth::user()->role === 'admin') {
                return redirect()->route('admin.dashboard');
            } else {
                return redirect()->route('dashboard');
            }
        }

        // Jika gagal, kembali ke login dengan error
        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->withInput($request->only('email', 'remember'));
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('logout', 'Anda sudah logout, login kembali untuk masuk ke dashboard');
    }
}
