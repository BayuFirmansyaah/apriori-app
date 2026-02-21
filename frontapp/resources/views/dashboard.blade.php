@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <!-- Page Header -->
    <div class="page-header">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item active">Dashboard</li>
            </ol>
        </nav>
        <h1>Dashboard Analisis</h1>
    </div>

    <div class="page-content">
        <!-- Stats Row -->
        <div class="row g-3 mb-4">
            <div class="col-md-3 col-sm-6">
                <div class="stat-panel">
                    <div class="stat-icon-wrap" style="background: var(--B50); color: var(--B400);">
                        <i class="bi bi-bar-chart-line-fill"></i>
                    </div>
                    <div class="stat-content">
                        <div class="stat-value">{{ number_format($totalActivities) }}</div>
                        <div class="stat-label">Total Analisa</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="stat-panel">
                    <div class="stat-icon-wrap" style="background: var(--G50); color: var(--G400);">
                        <i class="bi bi-receipt"></i>
                    </div>
                    <div class="stat-content">
                        <div class="stat-value">{{ number_format($totalTransactions) }}</div>
                        <div class="stat-label">Total Transaksi</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="stat-panel">
                    <div class="stat-icon-wrap" style="background: var(--P50); color: var(--P400);">
                        <i class="bi bi-diagram-3-fill"></i>
                    </div>
                    <div class="stat-content">
                        <div class="stat-value">{{ number_format($totalRules) }}</div>
                        <div class="stat-label">Association Rules</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="stat-panel">
                    <div class="stat-icon-wrap" style="background: var(--G50); color: var(--G400);">
                        <i class="bi bi-check2-circle"></i>
                    </div>
                    <div class="stat-content">
                        <div class="stat-value">{{ number_format($completedActivities) }}</div>
                        <div class="stat-label">Selesai</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <!-- Quick Start Card -->
            <div class="col-lg-4">
                <div class="atl-card h-100">
                    <div class="card-header">
                        <span>Mulai Cepat</span>
                    </div>
                    <div class="card-body">
                        <p style="color: var(--N300); font-size: 13px; margin-bottom: 16px;">
                            Upload file data penjualan Anda (CSV/Excel) dan dapatkan insight asosiasi produk secara otomatis
                            menggunakan algoritma Apriori.
                        </p>
                        <a href="{{ route('analisa.create') }}" class="btn-atl-primary"
                            style="width: 100%; justify-content: center; padding: 10px;">
                            <i class="bi bi-plus"></i> Buat Analisa Baru
                        </a>

                        <div style="margin-top: 20px; padding-top: 16px; border-top: 1px solid var(--N30);">
                            <div
                                style="font-size: 12px; font-weight: 600; color: var(--N200); text-transform: uppercase; letter-spacing: 0.04em; margin-bottom: 8px;">
                                Cara Kerja</div>
                            <div class="d-flex align-items-start gap-2 mb-2" style="font-size: 13px; color: var(--N400);">
                                <span class="lozenge lozenge-info" style="font-size: 10px; padding: 0 6px;">1</span>
                                Upload file data penjualan
                            </div>
                            <div class="d-flex align-items-start gap-2 mb-2" style="font-size: 13px; color: var(--N400);">
                                <span class="lozenge lozenge-info" style="font-size: 10px; padding: 0 6px;">2</span>
                                AI membersihkan & menormalisasi data
                            </div>
                            <div class="d-flex align-items-start gap-2 mb-2" style="font-size: 13px; color: var(--N400);">
                                <span class="lozenge lozenge-info" style="font-size: 10px; padding: 0 6px;">3</span>
                                Algoritma Apriori berjalan otomatis
                            </div>
                            <div class="d-flex align-items-start gap-2" style="font-size: 13px; color: var(--N400);">
                                <span class="lozenge lozenge-info" style="font-size: 10px; padding: 0 6px;">4</span>
                                Dapatkan insight & rekomendasi bisnis
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Activities -->
            <div class="col-lg-8">
                <div class="atl-card">
                    <div class="card-header">
                        <span>Aktivitas Terbaru</span>
                        <a href="{{ route('history.index') }}" class="btn-atl-subtle" style="font-size: 13px;">
                            Lihat Semua <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                    @if($recentActivities->count() > 0)
                        <table class="atl-table">
                            <thead>
                                <tr>
                                    <th>Judul</th>
                                    <th>Transaksi</th>
                                    <th>Rules</th>
                                    <th>Status</th>
                                    <th>Tanggal</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentActivities as $activity)
                                    <tr>
                                        <td>
                                            <div style="font-weight: 500;">{{ $activity->title }}</div>
                                            <div style="font-size: 12px; color: var(--N200);">{{ $activity->file_name }}</div>
                                        </td>
                                        <td>{{ number_format($activity->total_transactions) }}</td>
                                        <td>{{ number_format($activity->total_rules) }}</td>
                                        <td>
                                            @if($activity->status === 'completed')
                                                <span class="lozenge lozenge-success">Selesai</span>
                                            @elseif($activity->status === 'processing')
                                                <span class="lozenge lozenge-info">Diproses</span>
                                            @elseif($activity->status === 'failed')
                                                <span class="lozenge lozenge-danger">Gagal</span>
                                            @else
                                                <span class="lozenge lozenge-default">Menunggu</span>
                                            @endif
                                        </td>
                                        <td style="color: var(--N200); font-size: 13px;">
                                            {{ $activity->created_at->locale('id')->diffForHumans() }}</td>
                                        <td>
                                            @if($activity->isCompleted())
                                                <a href="{{ route('activity.show', $activity->id) }}" class="btn-atl-subtle">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <div class="empty-state">
                            <div class="empty-icon"><i class="bi bi-inbox"></i></div>
                            <h3>Belum ada aktivitas</h3>
                            <p>Mulai analisa pertama Anda dengan mengupload file data penjualan</p>
                            <a href="{{ route('analisa.create') }}" class="btn-atl-primary">
                                <i class="bi bi-plus"></i> Buat Analisa Baru
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection