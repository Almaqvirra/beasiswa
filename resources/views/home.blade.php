@extends('templates.app')

{{-- @section('title', 'Home - Portal Beasiswa SMK Wikrama Bogor') --}}

@section('content')
@if(session('logout'))
    <div class="alert alert-info fade show" role="alert">
        <i class="fas fa-info-circle me-2"></i>{{ session('logout') }}
    </div>
@endif

@section('hero')
<div class="position-relative mb-5 pb-5">
    <img src="https://spmb.smkwikrama.sch.id/assets/landing%20page/images/Gedung.jpg"
         alt="Banner Beasiswa"
         class="img-fluid w-100"
         style="height: 450px; object-fit: cover; filter: brightness(70%);">
    <div class="position-absolute top-50 start-50 translate-middle text-center text-white">
        <h1 class="fw-bold display-5">Selamat Datang di Portal Beasiswa SMK</h1>
        <p class="mt-2 fs-5">Wujudkan cita-citamu bersama kami!
Melalui program beasiswa ini, kami berkomitmen mendukung setiap siswa berprestasi agar dapat terus belajar, berkembang, dan meraih masa depan gemilang tanpa terkendala biaya.</p>
    </div>
</div>
@endsection

<div class="card-body mt-4">
    <section  id="informasi" class="mb-4">
        <h3 class="text-primary fw-bold">Definisi</h3>
        <p class="text-muted">
            Beasiswa adalah bentuk bantuan dana yang diberikan kepada siswa untuk membantu biaya pendidikan, 
            baik berdasarkan prestasi akademik, non-akademik, maupun kondisi ekonomi. 
            Program ini bertujuan untuk memberikan kesempatan yang sama kepada seluruh siswa agar dapat terus berprestasi tanpa terkendala biaya.
        </p>
    </section>
        <p class="text-muted">
            Paket Beasiswa adalah sebuah penawaran Beasiswa dengan syarat dan ketentuan yang berlaku.
        </p>
        <p class="text-muted">
Pelamar/Pendaftar Beasiswa adalah seseorang yang membutuhkan Dukungan biaya pendidikan dan biaya penunjang pendidikan
        </p>
        <p class="text-muted">
            Penerima Beasiswa adalah Pelamar/Pendaftar Beasiswa yang sudah disetujui oleh Pengelola dan Pendonor dari suatu Paket Beasiswa.
        </p>
    </section>
    <section>
        <h3 class="text-primary fw-bold">Macam-Macam Beasiswa di Sekolah Menengah Kejuruan (SMK)</h3>
        <ul class="text-muted">
            <li><strong>Beasiswa Prestasi Akademik:</strong> Diberikan kepada siswa yang memiliki nilai akademik tinggi dan berprestasi di kelas.</li><br>
            <li><strong>Beasiswa Non-Akademik:</strong> Untuk siswa yang berprestasi dalam bidang olahraga, seni, atau kegiatan ekstrakurikuler lainnya.</li><br>
            <li><strong>Beasiswa Bantuan Ekonomi:</strong> Ditujukan bagi siswa dari keluarga kurang mampu untuk membantu biaya sekolah.</li><br>
            <li><strong>Beasiswa Pemerintah / Swasta:</strong> Beasiswa yang diselenggarakan oleh instansi pemerintah atau perusahaan mitra sekolah.</li><br>
            <li><strong>Beasiswa Alumni / Yayasan:</strong> Bantuan dari alumni atau lembaga yayasan pendidikan yang bekerja sama dengan sekolah.</li><br>
            <li><strong>Beasiswa Pertukaran Pelajar:</strong> Program ke luar negeri (Amerika, Jepang, dll.) dengan pembiayaan penuh, seperti AFS, Fulbright ETA (untuk membantu guru Inggris).</li><br>
            <li><strong>Beasiswa Bidik Anak Negeri (PPIH):</strong> Donasi dari PPI Hiroshima untuk siswa X-XI yang kurang mampu dan berprestasi (Rp 1jt per siswa).</li><br>
            <li><strong>Beasiswa Astra:</strong> Dukungan untuk pelajar yang ingin berkembang, bisa untuk D3/D4 di Politeknik Astra.</li><br>
            <li><strong>Beasiswa BCA (PPBP & PPTI):</strong> Program pendidikan D3/D4 untuk lulusan SMA/SMK berprestasi di bidang bisnis atau teknik.</li><br>
            <li><strong>Beasiswa Unggulan Kemendikbudristek:</strong> Untuk masyarakat berprestasi, penyandang disabilitas, atau pegawai Kemendikbudristek.</li><br>
            <li><strong>Beasiswa Program Indonesia Pintar:</strong>	Bantuan biaya sekolah untuk jenjang SD, SMP, SMA/SMK, termasuk uang saku tahunan.</li><br>
        </ul>
    </section>
</div>
@endsection
