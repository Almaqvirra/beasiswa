@extends('templates.dashboard')
{{-- @section('title', 'Detail Pendaftaran')
@section('page-title', 'Detail Pendaftaran Beasiswa') --}}
@section('content')
<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-file-alt me-2"></i>
                    Detail Pendaftaran Beasiswa
                </h5>
                <div class="d-flex gap-2">
                    <a href="{{ route('admin.pendaftaran.index') }}" class="btn btn-light btn-sm">
                        <i class="fas fa-arrow-left me-1"></i>Kembali
                    </a>
                    <form action="{{ route('admin.pendaftaran.update-status', $pendaftaran->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('PATCH')
                        <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                            <option value="pending" {{ $pendaftaran->status == 'pending' ? 'selected' : '' }}>Menunggu</option>
                            <option value="approved" {{ $pendaftaran->status == 'approved' ? 'selected' : '' }}>Disetujui</option>
                            <option value="rejected" {{ $pendaftaran->status == 'rejected' ? 'selected' : '' }}>Ditolak</option>
                        </select>
                    </form>
                </div>
            </div>
            <div class="card-body">
                <div class="mb-3 text-end">
                    <span class="badge
                        @if($pendaftaran->status == 'pending') bg-warning
                        @elseif($pendaftaran->status == 'approved') bg-success
                        @else bg-danger
                        @endif fs-6 px-3 py-2">
                        @if($pendaftaran->status == 'pending') Menunggu Konfirmasi
                        @elseif($pendaftaran->status == 'approved') Disetujui
                        @else Ditolak
                        @endif
                    </span>
                </div>
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="alert alert-info">
                            <h6><i class="fas fa-graduation-cap me-2"></i>Beasiswa yang Didafar</h6>
                            <strong>{{ $pendaftaran->beasiswa->nama }}</strong><br>
                            <small>{{ $pendaftaran->beasiswa->deskripsi }}</small>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <h6 class="text-primary mb-3"><i class="fas fa-user me-2"></i>Data Pribadi</h6>
                        <table class="table table-sm">
                            <tr>
                                <td width="40%"><strong>Nama Lengkap</strong></td>
                                <td>{{ $pendaftaran->nama_lengkap }}</td>
                            </tr>
                            <tr>
                                <td><strong>Email</strong></td>
                                <td>{{ $pendaftaran->email }}</td>
                            </tr>
                            <tr>
                                <td><strong>No. HP</strong></td>
                                <td>{{ $pendaftaran->no_hp }}</td>
                            </tr>
                            <tr>
                                <td><strong>Tanggal Lahir</strong></td>
                                <td>{{ $pendaftaran->tanggal_lahir->format('d M Y') }}</td>
                            </tr>
                            <tr>
                                <td><strong>Jenis Kelamin</strong></td>
                                <td>{{ $pendaftaran->jenis_kelamin }}</td>
                            </tr>
                            <tr>
                                <td><strong>Alamat</strong></td>
                                <td>{{ $pendaftaran->alamat }}</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-primary mb-3"><i class="fas fa-graduation-cap me-2"></i>Data Akademik</h6>
                        <table class="table table-sm">
                            <tr>
                                <td width="40%"><strong>Sekolah Asal</strong></td>
                                <td>{{ $pendaftaran->sekolah_asal }}</td>
                            </tr>
                            <tr>
                                <td><strong>Nilai Rata-rata</strong></td>
                                <td>{{ $pendaftaran->nilai_rata_rata }}</td>
                            </tr>
                            <tr>
                                <td><strong>Prestasi</strong></td>
                                <td>{{ $pendaftaran->prestasi ?: '-' }}</td>
                            </tr>
                        </table>
                        @if($pendaftaran->foto)
                            <h6 class="text-primary mb-3"><i class="fas fa-camera me-2"></i>Foto</h6>
                            <img src="{{ asset('storage/' . $pendaftaran->foto) }}" alt="Foto Pendaftar" class="img-thumbnail" style="max-width: 200px;">
                        @endif
                    </div>
                </div>
                <div class="row mt-4">
                    <div class="col-12">
                        <h6 class="text-primary mb-3"><i class="fas fa-edit me-2"></i>Alasan Mengikuti Beasiswa</h6>
                        <div class="border p-3 rounded bg-light">
                            {{ $pendaftaran->alasan }}
                        </div>
                    </div>
                </div>
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="small text-muted">
                            <strong>Didaftarkan oleh:</strong> {{ $pendaftaran->user->name }} ({{ $pendaftaran->user->email }})<br>
                            <strong>Tanggal Daftar:</strong> {{ $pendaftaran->created_at->format('d M Y H:i') }}<br>
                            @if($pendaftaran->updated_at != $pendaftaran->created_at)
                                <strong>Terakhir diupdate:</strong> {{ $pendaftaran->updated_at->format('d M Y H:i') }}
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
