@extends('templates.dashboard')

@section('content')
<div class="row">
    <!-- Statistics Cards -->
    <div class="col-md-3 mb-4">
        <div class="card shadow-sm border-0">
            <div class="card-body text-center">
                <div class="text-primary mb-2">
                    <i class="fas fa-users fa-2x"></i>
                </div>
                <h4 class="card-title mb-1">{{ $totalPendaftaran }}</h4>
                <p class="card-text text-muted">Total Pendaftaran</p>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="card shadow-sm border-0">
            <div class="card-body text-center">
                <div class="text-warning mb-2">
                    <i class="fas fa-clock fa-2x"></i>
                </div>
                <h4 class="card-title mb-1">{{ $pendingPendaftaran }}</h4>
                <p class="card-text text-muted">Menunggu Konfirmasi</p>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="card shadow-sm border-0">
            <div class="card-body text-center">
                <div class="text-success mb-2">
                    <i class="fas fa-check fa-2x"></i>
                </div>
                <h4 class="card-title mb-1">{{ $approvedPendaftaran }}</h4>
                <p class="card-text text-muted">Disetujui</p>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="card shadow-sm border-0">
            <div class="card-body text-center">
                <div class="text-danger mb-2">
                    <i class="fas fa-times fa-2x"></i>
                </div>
                <h4 class="card-title mb-1">{{ $rejectedPendaftaran }}</h4>
                <p class="card-text text-muted">Ditolak</p>
            </div>
        </div>
    </div>
</div>

<!-- Chart: Pendaftaran status -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i></i>Status Pendaftaran</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div style="position: relative; height: 300px;">
                            <canvas id="pendaftaranChart"></canvas>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <ul class="list-group">
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                Total
                                <span id="stat-total" class="badge bg-primary rounded-pill">{{ $totalPendaftaran }}</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                Menunggu
                                <span id="stat-pending" class="badge bg-warning rounded-pill">{{ $pendingPendaftaran }}</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                Disetujui
                                <span id="stat-approved" class="badge bg-success rounded-pill">{{ $approvedPendaftaran }}</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                Ditolak
                                <span id="stat-rejected" class="badge bg-danger rounded-pill">{{ $rejectedPendaftaran }}</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Pendaftaran -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white">
                <h5 class="mb-0">Pendaftaran Terbaru</h5>
            </div>
            <div class="card-body">
                @if($recentPendaftarans->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Nama Siswa</th>
                                    <th>Beasiswa</th>
                                    <th>Status</th>
                                    <th>Tanggal</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentPendaftarans as $pendaftaran)
                                    <tr>
                                        <td>{{ $pendaftaran->user->name ?? 'N/A' }}</td>
                                        <td>{{ $pendaftaran->beasiswa->nama ?? 'N/A' }}</td>
                                        <td>
                                            @if($pendaftaran->status == 'pending')
                                                <span class="badge bg-warning">Menunggu</span>
                                            @elseif($pendaftaran->status == 'approved')
                                                <span class="badge bg-success">Disetujui</span>
                                            @elseif($pendaftaran->status == 'rejected')
                                                <span class="badge bg-danger">Ditolak</span>
                                            @endif
                                        </td>
                                        <td>{{ $pendaftaran->created_at->format('d M Y') }}</td>
                                        <td>
                                            <a href="{{ route('admin.pendaftaran.show', $pendaftaran->id) }}" class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center text-muted py-4">
                        <i class="fas fa-inbox fa-2x mb-2"></i>
                        <br>Belum ada pendaftaran.
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row">
    <div class="col-12">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white">
                <h5 class="mb-0"></h5>
            </div>
            <div class="card-body">
                <div class="row justify-content-center">
                    <div class="col-md-3 mb-3">
                        <a href="{{ route('admin.beasiswa.create') }}" class="btn btn-primary w-100">
                            <i class="fas fa-plus me-2"></i>Tambah Beasiswa
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="{{ route('admin.beasiswa.index') }}" class="btn btn-info w-100">
                            <i class="fas fa-list me-2"></i>Kelola Beasiswa
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="{{ route('admin.pendaftaran.index') }}" class="btn btn-success w-100">
                            <i></i>Kelola Pendaftaran
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="btn-group w-100">
                            <button type="button" class="btn btn-warning w-100 dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                                <i></i>Export Data
                            </button>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="{{ route('admin.export-data') }}"><i class="fas fa-file-pdf me-2 text-danger"></i>Export PDF</a></li>
                                <li><a class="dropdown-item" href="{{ route('admin.export-excel') }}"><i class="fas fa-file-excel me-2 text-success"></i>Export Excel</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function(){
        const ctx = document.getElementById('pendaftaranChart');
        if(!ctx) return;
        const chart = new Chart(ctx.getContext('2d'), {
            type: 'doughnut',
            data: {
                labels: ['Menunggu','Disetujui',''],
                datasets: [{
                    label: 'Pendaftaran',
                    data: [{{ $pendingPendaftaran }}, {{ $approvedPendaftaran }}, {{ $rejectedPendaftaran }}],
                    backgroundColor: ['#f59e0b','#10b981','#ef4444'],
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
            }
        });
        async function fetchStats(){
            try{
                const res = await fetch("{{ route('admin.pendaftaran.stats') }}", { headers: { 'Accept': 'application/json' } });
                if(!res.ok) return;
                const data = await res.json();
                document.getElementById('stat-total').textContent = data.total;
                document.getElementById('stat-pending').textContent = data.pending;
                document.getElementById('stat-approved').textContent = data.approved;
                document.getElementById('stat-rejected').textContent = data.rejected;
                chart.data.datasets[0].data = [data.pending, data.approved, data.rejected];
                chart.update();
            }catch(err){
                console.error('Failed to fetch stats', err);
            }
        }
        // Poll every 10 seconds
        setInterval(fetchStats, 10000);
    });
</script>
@endsection
