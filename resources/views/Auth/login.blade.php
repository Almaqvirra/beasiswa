@extends('templates.app')
{{-- @section('title', 'Login') --}}
@section('content')
<div class="d-flex justify-content-center align-items-center" style="min-height: 80vh;">
    <div class="card shadow p-4" style="width: 400px; border-radius: 15px;">
        <h3 class="text-center text-primary fw-bold mb-3">Login ke Akun Anda</h3>
        <p class="text-center text-muted mb-4">Masuk untuk mengakses portal beasiswa SMK Wikrama Bogor</p>
 @if(session('error'))
            <div class="alert alert-danger text-center">
                {{ session('error') }}
            </div>
        @endif
       <form action="{{ route('login.post') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="email" class="form-label fw-semibold">Email</label>
                <input type="email" class="form-control" id="email" name="email" placeholder="Masukkan email anda" required>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label fw-semibold">Password</label>
                <input type="password" class="form-control" id="password" name="password" placeholder="Masukkan password" required>
            </div>
            <button type="submit" class="btn btn-primary w-100 fw-semibold">Login</button>
        </form>
        <div class="text-center mt-3">
            <small class="text-muted">Belum punya akun? 
                <a href="{{ route('register') }}" class="text-primary fw-semibold text-decoration-none">Daftar Sekarang</a>
            </small>
        </div>
    </div>
</div>
@endsection
