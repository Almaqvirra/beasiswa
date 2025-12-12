@extends('templates.app')
{{-- @section('title', 'Register') --}}
@section('content')
<div class="d-flex justify-content-center align-items-center" style="min-height: 80vh;">
    <div class="card shadow p-4" style="width: 450px; border-radius: 15px;">
        <h3 class="text-center text-primary fw-bold mb-3">Daftar Akun Baru</h3>
        <p class="text-center text-muted mb-4">Bergabung dengan portal beasiswa SMK Wikrama Bogor</p>
        <form action="{{ route('register.post') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label for="name" class="form-label fw-semibold">Nama Lengkap</label>
                <input type="text" class="form-control" id="name" name="name" placeholder="Masukkan nama lengkap" required>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label fw-semibold">Email</label>
                <input type="email" class="form-control" id="email" name="email" placeholder="Masukkan email aktif" required>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label fw-semibold">Password</label>
                <input type="password" class="form-control" id="password" name="password" placeholder="Masukkan password" required>
            </div>
            <div class="mb-3">
                <label for="password_confirmation" class="form-label fw-semibold">Konfirmasi Password</label>
                <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" placeholder="Ulangi password" required>
            </div>
            <h6 class="text-primary mb-3 mt-4"><i class="fas fa-user me-2"></i>Data Pribadi</h6>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="no_hp" class="form-label fw-semibold">No. HP</label>
                    <input type="text" class="form-control" id="no_hp" name="no_hp" placeholder="Masukkan nomor HP" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="tanggal_lahir" class="form-label fw-semibold">Tanggal Lahir</label>
                    <input type="date" class="form-control" id="tanggal_lahir" name="tanggal_lahir" required>
                </div>
            </div>
            <div class="mb-3">
                <label for="alamat" class="form-label fw-semibold">Alamat Lengkap</label>
                <textarea class="form-control" id="alamat" name="alamat" rows="3" placeholder="Masukkan alamat lengkap" required></textarea>
            </div>
            <div class="mb-3">
                <label for="jenis_kelamin" class="form-label fw-semibold">Jenis Kelamin</label>
                <select class="form-select" id="jenis_kelamin" name="jenis_kelamin" required>
                    <option value="">Pilih Jenis Kelamin</option>
                    <option value="Laki-laki">Laki-laki</option>
                    <option value="Perempuan">Perempuan</option>
                </select>
            </div>
            <h6 class="text-primary mb-3 mt-4"><i class="fas fa-graduation-cap me-2"></i>Data Akademik</h6>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="sekolah_asal" class="form-label fw-semibold">Sekolah Asal</label>
                    <input type="text" class="form-control" id="sekolah_asal" name="sekolah_asal" placeholder="Masukkan nama sekolah" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="nilai_rata_rata" class="form-label fw-semibold">Nilai Rata-rata</label>
                    <input type="number" class="form-control" id="nilai_rata_rata" name="nilai_rata_rata" step="0.01" min="0" max="100" placeholder="Masukkan Nilai" required>
                </div>
            </div>
            <div class="mb-3">
                <label for="prestasi" class="form-label fw-semibold">Prestasi (Opsional)</label>
                <textarea class="form-control" id="prestasi" name="prestasi" rows="3" placeholder="Jelaskan prestasi akademik atau non-akademik yang pernah diraih"></textarea>
            </div>
            <h6 class="text-primary mb-3 mt-4"><i class="fas fa-edit me-2"></i>Informasi Tambahan</h6>
            <div class="mb-3">
                <label for="alasan" class="form-label fw-semibold">Alasan Mengikuti Beasiswa</label>
                <textarea class="form-control" id="alasan" name="alasan" rows="4" placeholder="Jelaskan alasan Anda ingin mengikuti beasiswa ini" required></textarea>
            </div>
            <div class="mb-3">
                <label for="foto" class="form-label fw-semibold">Upload Foto (Opsional)</label>
                <input type="file" class="form-control" id="foto" name="foto" accept="image/*">
                <div class="form-text">Format: JPG, PNG, GIF. Maksimal 2MB.</div>
            </div>
            <div class="mb-3">
                <label for="beasiswa_id" class="form-label fw-semibold">Pilih Beasiswa</label>
                <select class="form-select" id="beasiswa_id" name="beasiswa_id" required>
                    <option value="">Pilih Jenis Beasiswa</option>
                    @foreach(\App\Models\beasiswa::all() as $beasiswa)
                        <option value="{{ $beasiswa->id }}">{{ $beasiswa->nama }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn btn-primary w-100 fw-semibold">Daftar & Daftar Beasiswa Sekarang</button>
        </form>
        <div class="text-center mt-3">
            <small class="text-muted">Sudah punya akun?
                <a href="{{ route('login') }}" class="text-primary fw-semibold text-decoration-none">Login di sini</a>
            </small>
        </div>
    </div>
</div>
@endsection
