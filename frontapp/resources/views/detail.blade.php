@extends('layouts.app')

@section('title', 'Detail Analisa')
@section('page-title', $activity->title)

@section('content')
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('history.index') }}">Riwayat</a></li>
            <li class="breadcrumb-item active">{{ $activity->title }}</li>
        </ol>
    </nav>

    <!-- Stats Cards -->
    <div class="row g-4 mb-4">
        <div class="col-md-3 col-sm-6">
            <div class="stat-card">
                <div class="stat-label">Total Transaksi</div>
                <div class="stat-value">{{ number_format($activity->total_transactions) }}</div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="stat-card">
                <div class="stat-label">Association Rules</div>
                <div class="stat-value">{{ number_format($activity->total_rules) }}</div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="stat-card">
                <div class="stat-label">File</div>
                <div class="fw-medium mt-1" style="font-size: 0.9rem;">
                    <i class="bi bi-file-earmark-spreadsheet text-primary me-1"></i>{{ $activity->file_name }}
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="stat-card">
                <div class="stat-label">Tanggal Analisa</div>
                <div class="fw-medium mt-1" style="font-size: 0.9rem;">
                    <i
                        class="bi bi-calendar3 text-primary me-1"></i>{{ $activity->created_at->locale('id')->isoFormat('D MMMM Y, HH:mm') }}
                </div>
            </div>
        </div>
    </div>

    @if($activity->report)
        <!-- Insights & Rekomendasi -->
        @php
            $insights = $activity->report->insights ?? [];
        @endphp

        @if(!empty($insights))
            <div class="row g-4 mb-4">
                @if(!empty($insights['insights'] ?? []))
                    <div class="col-md-6">
                        <div class="table-card h-100">
                            <div class="card-header">
                                <i class="bi bi-lightbulb-fill text-warning me-2"></i>Insight Bisnis
                            </div>
                            <div class="card-body p-3">
                                <ul class="list-group list-group-flush">
                                    @foreach($insights['insights'] as $insight)
                                        <li class="list-group-item border-0 px-0">
                                            <i class="bi bi-arrow-right-circle-fill text-primary me-2"></i>{{ $insight }}
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                @endif

                @if(!empty($insights['recommendations'] ?? []))
                    <div class="col-md-6">
                        <div class="table-card h-100">
                            <div class="card-header">
                                <i class="bi bi-rocket-takeoff-fill text-primary me-2"></i>Rekomendasi Strategi
                            </div>
                            <div class="card-body p-3">
                                <ul class="list-group list-group-flush">
                                    @foreach($insights['recommendations'] as $rec)
                                        <li class="list-group-item border-0 px-0">
                                            <i class="bi bi-check-circle-fill text-success me-2"></i>{{ $rec }}
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        @endif
    @endif

    <!-- Association Rules Table -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="table-card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-diagram-3-fill me-2"></i>Association Rules (Apriori)</span>
                    <span class="badge bg-primary">{{ $activity->total_rules }} rules</span>
                </div>
                <div class="table-responsive">
                    <table class="table" id="rulesTable">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Jika Membeli (Antecedents)</th>
                                <th></th>
                                <th>Maka Membeli (Consequents)</th>
                                <th>Support</th>
                                <th>Confidence</th>
                                <th>Lift</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($activity->rules->take(50) as $index => $rule)
                                <tr>
                                    <td class="text-muted">{{ $index + 1 }}</td>
                                    <td>
                                        @foreach(explode(', ', $rule->antecedents) as $item)
                                            <span class="badge bg-light text-dark border me-1">{{ $item }}</span>
                                        @endforeach
                                    </td>
                                    <td class="text-center">
                                        <i class="bi bi-arrow-right text-primary"></i>
                                    </td>
                                    <td>
                                        @foreach(explode(', ', $rule->consequents) as $item)
                                            <span
                                                class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 me-1">{{ $item }}</span>
                                        @endforeach
                                    </td>
                                    <td>
                                        <span class="fw-medium">{{ number_format($rule->support * 100, 2) }}%</span>
                                    </td>
                                    <td>
                                        <span class="fw-medium">{{ number_format($rule->confidence * 100, 2) }}%</span>
                                    </td>
                                    <td>
                                        <span class="fw-medium {{ $rule->lift > 1 ? 'text-success' : 'text-danger' }}">
                                            {{ number_format($rule->lift, 3) }}
                                            @if($rule->lift > 1)
                                                <i class="bi bi-arrow-up"></i>
                                            @else
                                                <i class="bi bi-arrow-down"></i>
                                            @endif
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-4">
                                        Tidak ada association rules ditemukan
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if($activity->rules->count() > 50)
                    <div class="card-footer bg-white text-center text-muted small">
                        Menampilkan 50 dari {{ $activity->rules->count() }} rules (diurutkan berdasarkan lift tertinggi)
                    </div>
                @endif
            </div>
        </div>
    </div>

    @if($activity->report)
        <!-- Narrative Report -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="table-card">
                    <div class="card-header">
                        <i class="bi bi-file-text-fill me-2"></i>Laporan Analisa
                    </div>
                    <div class="card-body p-4">
                        <div class="report-content">
                            {!! $activity->report->report_text !!}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Back Button -->
    <div class="text-center mb-4">
        <a href="{{ route('history.index') }}" class="btn btn-outline-secondary me-2">
            <i class="bi bi-arrow-left me-1"></i>Kembali ke Riwayat
        </a>
        <a href="{{ route('analisa.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i>Analisa Baru
        </a>
    </div>

    @push('styles')
        <style>
            .report-content {
                line-height: 1.8;
                color: #374151;
            }

            .report-content h3 {
                color: var(--dark);
                font-size: 1.25rem;
                font-weight: 600;
                margin-top: 1.5rem;
                margin-bottom: 0.75rem;
                padding-bottom: 0.5rem;
                border-bottom: 2px solid #e5e7eb;
            }

            .report-content h3:first-child {
                margin-top: 0;
            }

            .report-content p {
                margin-bottom: 1rem;
            }

            .report-content ul,
            .report-content ol {
                padding-left: 1.5rem;
                margin-bottom: 1rem;
            }

            .report-content li {
                margin-bottom: 0.5rem;
            }

            .report-content strong {
                color: var(--dark);
            }
        </style>
    @endpush
@endsection