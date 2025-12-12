@extends('templates.dashboard')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i></i> Kelola Pendaftaran Beasiswa
                </h5>
                <div class="d-flex gap-2 align-items-center">
                    <div class="btn-group">
                        <button type="button" class="btn btn-outline-secondary btn-sm dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-file-export me-1"></i>Export
                        </button>
                        <ul class="dropdown-menu">
                            <li>
                                <a class="dropdown-item" href="{{ route('admin.export-data') }}">
                                    <i class="fas fa-file-pdf me-2 text-danger"></i>Export PDF
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ route('admin.export-excel') }}">
                                    <i class="fas fa-file-excel me-2 text-success"></i>Export Excel
                                </a>
                            </li>
                        </ul>
                    </div>
                    <a href="{{ route('admin.pendaftaran.trashed') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="fas fa-trash me-1"></i>Data Sampah
                    </a>
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-light btn-sm">
                        <i class="fas fa-arrow-left me-1"></i>Kembali ke Dashboard
                    </a>
                </div>
            </div>
            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Nama Pendaftar</th>
                                <th></th>
                                <th>Tanggal Daftar</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($pendaftarans as $index => $pendaftaran)
                                <tr>
                                    <td>{{ $pendaftarans->firstItem() + $index }}</td>
                                    <td>
                                        <strong>{{ $pendaftaran->nama_lengkap }}</strong><br>
                                        <small class="text-muted">{{ $pendaftaran->email }}</small>
                                    </td>
                                    <td>{{ $pendaftaran->beasiswa->name ?? ' ' }}</td>
                                    <td>{{ $pendaftaran->created_at->format('d M Y') }}</td>
                                    <td>
                                        <form action="{{ route('admin.pendaftaran.update-status', $pendaftaran->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('PATCH')
                                            <select name="status" class="form-select form-select-sm status-select" onchange="this.form.submit()">
                                                <option value="pending" {{ $pendaftaran->status == 'pending' ? 'selected' : '' }}>Menunggu</option>
                                                <option value="approved" {{ $pendaftaran->status == 'approved' ? 'selected' : '' }}>Disetujui</option>
                                                <option value="rejected" {{ $pendaftaran->status == 'rejected' ? 'selected' : '' }}>Ditolak</option>
                                            </select>
                                        </form>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('admin.pendaftaran.show', $pendaftaran->id) }}" class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <form action="{{ route('admin.pendaftaran.destroy', $pendaftaran->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4">
                                        <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                        <h5 class="text-muted">Belum ada pendaftaran</h5>
                                        <p class="text-muted">Belum ada siswa yang mendaftar beasiswa.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if($pendaftarans->hasPages())
                    <div class="d-flex justify-content-center mt-4">
                        {{ $pendaftarans->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
