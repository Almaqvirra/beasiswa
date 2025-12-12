@extends('templates.dashboard')
{{-- @section('title', 'Pilih Beasiswa') --}}
@section('content')
<div class="container mt-5">
    <h2 class="text-primary fw-bold mb-4 text-center">Pilih Jenis Beasiswa</h2>
    <p class="text-muted text-center mb-5">Pilih jenis beasiswa yang ingin Anda daftarkan. Pastikan Anda memenuhi persyaratan yang ditentukan.</p>
    <div class="row">
        @foreach ($beasiswa as $item)
            <div class="col-md-6 mb-4">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title text-primary fw-bold">{{ $item->nama }}</h5>
                        <p class="card-text text-muted flex-grow-1">{{ $item->deskripsi }}</p>
                        <div class="mt-auto">
                            <a href="{{ route('pendaftaran.create', $item->id) }}" class="btn btn-primary w-100">
                                <i class="fas fa-plus me-1"></i>Daftar Beasiswa Ini
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    <div class="text-center mt-4">
        <a href="{{ route('beasiswa.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-2"></i>Kembali ke Daftar Beasiswa
        </a>
    </div>
</div>
@endsection
