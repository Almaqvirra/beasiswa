@extends('templates.dashboard')
{{-- @section('title', 'Data Sampah Beasiswa')
@section('page-title', 'Data Sampah Beasiswa') --}}
@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <div>
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary me-2">
                            <i class="fas fa-arrow-left me-1"></i>Kembali ke Dashboard
                        </a>
                        <h5 class="mb-0 d-inline"><i class="fas fa-trash me-2"></i>Data Sampah Beasiswa</h5>
                    </div>
                    <a href="{{ route('admin.beasiswa.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Kembali
                    </a>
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
                                    <th>#</th>
                                    <th>Nama Beasiswa</th>
                                    <th>Deskripsi</th>
                                    <th>Dihapus Pada</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($beasiswa as $item)
                                    <tr>
                                        <td>{{ $loop->iteration + ($beasiswa->currentPage() - 1) * $beasiswa->perPage() }}</td>
                                        <td>
                                            <strong>{{ $item->nama }}</strong>
                                        </td>
                                        <td>
                                            <span class="text-muted">{{ Str::limit($item->deskripsi, 100) }}</span>
                                        </td>
                                        <td>{{ $item->deleted_at->format('d M Y H:i') }}</td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <form action="{{ route('admin.beasiswa.restore', $item->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="btn btn-sm btn-outline-success" title="Kembalikan">
                                                        <i class="fas fa-undo"></i>
                                                    </button>
                                                </form>
                                                <form action="{{ route('admin.beasiswa.force-delete', $item->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus Permanen">
                                                        <i class="fas fa-times"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-4">
                                            <i class="fas fa-trash fa-2x mb-2"></i>
                                            <br>Data sampah kosong.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    @if($beasiswa->hasPages())
                        <div class="d-flex justify-content-center mt-4">
                            {{ $beasiswa->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
