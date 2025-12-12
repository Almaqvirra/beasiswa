@extends('templates.dashboard')
{{-- @section('title', 'Riwayat Pendaftaran')
@section('page-title', 'Riwayat Pendaftaran Beasiswa') --}}

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">
                    <i class="fas fa-history me-2"></i>
                    Riwayat Pendaftaran Beasiswa
                </h5>
            </div>
            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                @if($pendaftarans->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>No</th>
                                    <th>Beasiswa</th>
                                    <th>Tanggal Daftar</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($pendaftarans as $index => $pendaftaran)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $pendaftaran->beasiswa->name }}</td>
                                        <td>{{ $pendaftaran->created_at->format('d M Y') }}</td>
                                        <td>
                                            @if($pendaftaran->status == 'pending')
                                                <span class="badge bg-warning">Menunggu</span>
                                            @elseif($pendaftaran->status == 'approved')
                                                <span class="badge bg-success">Disetujui</span>
                                            @else
                                                <span class="badge bg-danger">Ditolak</span>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('pendaftaran.show', $pendaftaran->id) }}" class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-eye me-1"></i>Lihat
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="fas fa-file-alt fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">Belum ada pendaftaran</h5>
                        <p class="text-muted">Anda belum mendaftar ke beasiswa manapun.</p>
                        <a href="{{ route('beasiswa.index') }}" class="btn btn-primary">
                            <i class="fas fa-plus me-2"></i>Daftar Beasiswa
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
