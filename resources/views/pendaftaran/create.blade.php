@extends('templates.dashboard')
{{-- @section('title', 'Daftar Beasiswa')
@section('page-title', 'Pendaftaran Beasiswa: ' . $beasiswa->nama) --}}
@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">
                    <i class="fas fa-file-alt me-2"></i>
                    Form Pendaftaran Beasiswa
                </h5>
            </div>
            <div class="card-body">
                @if($errors->any())
                    <div class="alert alert-danger">
                        <strong>Terjadi kesalahan:</strong>
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <div class="alert alert-info">
                    <strong>Beasiswa:</strong> {{ $beasiswa->nama }}<br>
                    <strong>Deskripsi:</strong> {{ $beasiswa->deskripsi }}
                </div>
                <form action="{{ route('pendaftaran.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <h6 class="text-primary mb-3"><i class="fas fa-user me-2"></i>Data Pribadi</h6>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="nama_lengkap" class="form-label fw-semibold">Nama Lengkap</label>
                            <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label fw-semibold">Email</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="no_hp" class="form-label fw-semibold">No. HP</label>
                            <input type="text" class="form-control" id="no_hp" name="no_hp" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="tanggal_lahir" class="form-label fw-semibold">Tanggal Lahir</label>
                            <input type="date" class="form-control" id="tanggal_lahir" name="tanggal_lahir" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="alamat" class="form-label fw-semibold">Alamat Lengkap</label>
                        <textarea class="form-control" id="alamat" name="alamat" rows="3" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="jenis_kelamin" class="form-label fw-semibold">Jenis Kelamin</label>
                        <select class="form-select" id="jenis_kelamin" name="jenis_kelamin" required>
                            <option value="">Pilih Jenis Kelamin</option>
                            <option value="Laki-laki">Laki-laki</option>
                            <option value="Perempuan">Perempuan</option>
                        </select>
                    </div>
                    <h6 class="text-primary mb-3 mt-4"><i ></i>Data Akademik</h6>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="sekolah_asal" class="form-label fw-semibold">Sekolah Asal</label>
                            <input type="text" class="form-control" id="sekolah_asal" name="sekolah_asal" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="nilai_rata_rata" class="form-label fw-semibold">Nilai Rata-rata</label>
                            <input type="number" class="form-control" id="nilai_rata_rata" name="nilai_rata_rata" step="0.01" min="0" max="100" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="prestasi" class="form-label fw-semibold">Prestasi (Opsional)</label>
                        <textarea class="form-control" id="prestasi" name="prestasi" rows="3" placeholder="Jelaskan prestasi akademik atau non-akademik yang pernah diraih"></textarea>
                    </div>
                    <h6 class="text-primary mb-3 mt-4"><i></i>Informasi Tambahan</h6>
                    <div class="mb-3">
                        <label for="alasan" class="form-label fw-semibold">Alasan Mengikuti Beasiswa</label>
                        <textarea class="form-control" id="alasan" name="alasan" rows="4" required placeholder="Jelaskan alasan Anda ingin mengikuti beasiswa ini"></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="foto" class="form-label fw-semibold">Upload Foto (Opsional)</label>
                        <input type="file" class="form-control" id="foto" name="foto" accept="image/*">
                        <div class="form-text">Format: JPG, PNG, GIF. Maksimal 2MB.</div>
                    </div>
                    <input type="hidden" name="beasiswa_id" value="{{ $beasiswa->id }}">
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('beasiswa.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Kembali
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-paper-plane me-2"></i>Kirim Pendaftaran
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
