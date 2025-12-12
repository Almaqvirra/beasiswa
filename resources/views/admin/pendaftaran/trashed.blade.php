@extends('templates.dashboard')
{{-- @section('title', 'Data Sampah Pendaftaran')
@section('page-title', 'Data Sampah Pendaftaran Beasiswa') --}}
@section('content')
<div class="row">
    <div class="col-12">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-secondary text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-trash me-2"></i>
                    Data Sampah Pendaftaran Beasiswa
                </h5>
                <div class="d-flex gap-2">
                    <a href="{{ route('admin.pendaftaran.index') }}" class="btn btn-light btn-sm">
                        <i class="fas fa-arrow-left me-1"></i>Kembali ke Daftar Pendaftaran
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
                                <th>Beasiswa</th>
                                <th>Tanggal Dihapus</th>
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
                                    <td>{{ $pendaftaran->beasiswa->nama }}</td>
                                    <td>{{ $pendaftaran->deleted_at->format('d M Y H:i') }}</td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <form action="{{ route('admin.pendaftaran.restore', $pendaftaran->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn btn-sm btn-outline-success" title="Kembalikan">
                                                    <i class="fas fa-undo"></i>
                                                </button>
                                            </form>
                                            <form action="{{ route('admin.pendaftaran.force-delete', $pendaftaran->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus Permanen"
                                                        onclick="return confirm('Apakah Anda yakin ingin menghapus data ini secara permanen?')">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4">
                                        <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                        <h5 class="text-muted">Data sampah kosong</h5>
                                        <p class="text-muted">Belum ada data pendaftaran yang dihapus.</p>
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
