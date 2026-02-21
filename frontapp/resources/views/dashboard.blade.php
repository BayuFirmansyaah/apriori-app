@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
    <!-- Stats Cards -->
    <div class="row g-4 mb-4">
        <div class="col-md-3 col-sm-6">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-label">Total Analisa</div>
                        <div class="stat-value">{{ number_format($totalActivities) }}</div>
                    </div>
                    <div class="stat-icon" style="background: linear-gradient(135deg, #4361ee, #4895ef)">
                        <i class="bi bi-bar-chart-fill"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-label">Total Transaksi</div>
                        <div class="stat-value">{{ number_format($totalTransactions) }}</div>
                    </div>
                    <div class="stat-icon" style="background: linear-gradient(135deg, #06d6a0, #0cce6b)">
                        <i class="bi bi-receipt"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-label">Total Rules</div>
                        <div class="stat-value">{{ number_format($totalRules) }}</div>
                    </div>
                    <div class="stat-icon" style="background: linear-gradient(135deg, #f72585, #b5179e)">
                        <i class="bi bi-diagram-3-fill"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-label">Analisa Selesai</div>
                        <div class="stat-value">{{ number_format($completedActivities) }}</div>
                    </div>
                    <div class="stat-icon" style="background: linear-gradient(135deg, #ffd166, #f4a261)">
                        <i class="bi bi-check-circle-fill"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Action -->
    <div class="row g-4 mb-4">
        <div class="col-12">
            <div class="stat-card text-center py-4">
                <i class="bi bi-cloud-arrow-up-fill text-primary" style="font-size: 2.5rem;"></i>
                <h4 class="mt-3 mb-2">Mulai Analisa Baru</h4>
                <p class="text-muted mb-3">Upload file data penjualan Anda dan dapatkan insight bisnis dalam hitungan menit
                </p>
                <a href="{{ route('analisa.create') }}" class="btn btn-primary btn-lg px-5">
                    <i class="bi bi-plus-circle me-2"></i>Upload & Analisa
                </a>
            </div>
        </div>
    </div>

    <!-- Recent Activities -->
    <div class="row">
        <div class="col-12">
            <div class="table-card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-clock-history me-2"></i>Aktivitas Terbaru</span>
                    <a href="{{ route('history.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
                </div>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Judul</th>
                                <th>File</th>
                                <th>Transaksi</th>
                                <th>Rules</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentActivities as $activity)
                                <tr>
                                    <td class="fw-medium">{{ $activity->title }}</td>
                                    <td class="text-muted">{{ $activity->file_name }}</td>
                                    <td>{{ number_format($activity->total_transactions) }}</td>
                                    <td>{{ number_format($activity->total_rules) }}</td>
                                    <td>
                                        <span class="badge {{ $activity->status_badge }}">
                                            {{ $activity->status_label }}
                                        </span>
                                    </td>
                                    <td class="text-muted">{{ $activity->created_at->locale('id')->diffForHumans() }}</td>
                                    <td>
                                        @if($activity->isCompleted())
                                            <a href="{{ route('activity.show', $activity->id) }}"
                                                class="btn btn-sm btn-outline-primary">
                                                <i class="bi bi-eye"></i> Detail
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-4">
                                        <i class="bi bi-inbox" style="font-size: 2rem;"></i>
                                        <p class="mt-2 mb-0">Belum ada aktivitas analisa</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection