@extends('templates.dashboard')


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
                        <h5 class="mb-0 d-inline"><i></i>Daftar Beasiswa</h5>
                    </div>
                    <div class="d-flex gap-2 align-items-center">
                        <div class="btn-group">
                            <button type="button" class="btn btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fas fa-file-export me-1"></i>Export
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <a class="dropdown-item" href="{{ route('admin.beasiswa.export-pdf') }}">
                                        <i class="fas fa-file-pdf me-2 text-danger"></i>Export PDF
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('admin.beasiswa.export-excel') }}">
                                        <i class="fas fa-file-excel me-2 text-success"></i>Export Excel
                                    </a>
                                </li>
                            </ul>
                        </div>

                        <a href="{{ route('admin.beasiswa.trashed') }}" class="btn btn-outline-secondary me-2">
                            <i class="fas fa-trash me-1"></i>Data Sampah
                        </a>
                        <a href="{{ route('admin.beasiswa.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus me-2"></i>Tambah Beasiswa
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
                                    <th>#</th>
                                    <th>Nama Beasiswa</th>
                                    <th>Deskripsi</th>
                                    <th>Dibuat</th>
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
                                        <td>{{ $item->created_at->format('d M Y') }}</td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('admin.beasiswa.edit', $item->id) }}" class="btn btn-sm btn-outline-primary">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <form action="{{ route('admin.beasiswa.destroy', $item->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-4">
                                            <i class="fas fa-graduation-cap fa-2x mb-2"></i>
                                            <br>Belum ada beasiswa yang ditambahkan.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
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
