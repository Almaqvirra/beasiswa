@extends('templates.dashboard')
{{-- @section('title', 'Daftar Beasiswa') --}}
@section('content')
<div class="container mt-5">
    <h2 class="text-primary fw-bold mb-4 text-center">Daftar Beasiswa SMK Wikrama Bogor</h2>
    <p class="text-muted text-center mb-5">Berikut berbagai jenis beasiswa yang tersedia untuk siswa berprestasi dan bersemangat belajar.</p>
    <div class="row">
        @foreach ($beasiswa as $item)
            <div class="col-md-6 mb-4">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body">
                        <h5 class="card-title text-primary fw-bold">{{ $item->nama }}</h5>
                        <p class="card-text text-muted">{{ $item->deskripsi }}</p>
                        <a href="{{ route('pendaftaran.create', $item->id) }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-plus me-1"></i>Daftar
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
