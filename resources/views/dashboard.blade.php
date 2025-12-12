@extends('templates.dashboard')
{{-- @section('title', 'Dashboard User')
@section('page-title', 'Dashboard User') --}}
@section('content')
<div class="row">
    <div class="col-12">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i></i>Daftar Beasiswa Tersedia</h5>
            </div>
            <div class="card-body">
                <p class="text-muted mb-4">Berikut adalah daftar beasiswa yang tersedia untuk pendaftaran.</p>
                @if($beasiswa->count() > 0)
                    <div class="row">
                        @foreach ($beasiswa as $item)
                            <div class="col-md-6 mb-4">
                                <div class="card shadow-sm border-0 h-100">
                                    <div class="card-body">
                                        <h5 class="card-title text-primary fw-bold">{{ $item->nama }}</h5>
                                        <p class="card-text text-muted">{{ Str::limit($item->deskripsi, 150) }}</p>
                                        <a href="{{ route('pendaftaran.create', $item->id) }}" class="btn btn-primary btn-sm">
                                            <i class="fas fa-plus me-1"></i>Daftar Beasiswa
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="fas fa-graduation-cap fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">Belum ada beasiswa tersedia</h5>
                        <p class="text-muted">Silakan hubungi administrator untuk informasi lebih lanjut.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
