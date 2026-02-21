@extends('layouts.app')

@section('title', 'Detail Analisa')

@section('content')
    <!-- Page Header -->
    <div class="page-header">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('history.index') }}">Riwayat</a></li>
                <li class="breadcrumb-item active">{{ $activity->title }}</li>
            </ol>
        </nav>
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <h1>{{ $activity->title }}</h1>
            <span class="lozenge lozenge-success" style="font-size: 12px;">Selesai</span>
        </div>
    </div>

    <div class="page-content">
        <!-- Stats -->
        <div class="row g-3 mb-4">
            <div class="col-md-3 col-6">
                <div class="stat-panel">
                    <div class="stat-icon-wrap" style="background: var(--B50); color: var(--B400);">
                        <i class="bi bi-receipt"></i>
                    </div>
                    <div class="stat-content">
                        <div class="stat-value">{{ number_format($activity->total_transactions) }}</div>
                        <div class="stat-label">Transaksi</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-panel">
                    <div class="stat-icon-wrap" style="background: var(--P50); color: var(--P400);">
                        <i class="bi bi-diagram-3-fill"></i>
                    </div>
                    <div class="stat-content">
                        <div class="stat-value">{{ number_format($activity->total_rules) }}</div>
                        <div class="stat-label">Association Rules</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-panel">
                    <div class="stat-icon-wrap" style="background: var(--N20); color: var(--N400);">
                        <i class="bi bi-file-earmark-spreadsheet"></i>
                    </div>
                    <div class="stat-content">
                        <div style="font-size: 14px; font-weight: 500; color: var(--N800);">{{ $activity->file_name }}</div>
                        <div class="stat-label">Sumber Data</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-panel">
                    <div class="stat-icon-wrap" style="background: var(--N20); color: var(--N400);">
                        <i class="bi bi-calendar3"></i>
                    </div>
                    <div class="stat-content">
                        <div style="font-size: 14px; font-weight: 500; color: var(--N800);">
                            {{ $activity->created_at->locale('id')->isoFormat('D MMM Y') }}</div>
                        <div class="stat-label">Tanggal Analisa</div>
                    </div>
                </div>
            </div>
        </div>

        @if($activity->report)
            @php $insights = $activity->report->insights ?? []; @endphp

            @if(!empty($insights))
                <div class="row g-3 mb-4">
                    @if(!empty($insights['insights'] ?? []))
                        <div class="col-md-6">
                            <div class="atl-card h-100">
                                <div class="card-header">
                                    <span><i class="bi bi-lightbulb me-2" style="color: var(--Y300);"></i>Insight Bisnis</span>
                                </div>
                                <div class="card-body" style="padding: 0;">
                                    @foreach($insights['insights'] as $i => $insight)
                                        <div
                                            style="padding: 10px 16px; border-bottom: 1px solid var(--N20); font-size: 14px; color: var(--N800); display: flex; gap: 10px; align-items: flex-start;">
                                            <span class="lozenge lozenge-info"
                                                style="font-size: 10px; padding: 0 5px; flex-shrink:0;">{{ $i + 1 }}</span>
                                            {{ $insight }}
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endif

                    @if(!empty($insights['recommendations'] ?? []))
                        <div class="col-md-6">
                            <div class="atl-card h-100">
                                <div class="card-header">
                                    <span><i class="bi bi-rocket-takeoff me-2" style="color: var(--G300);"></i>Rekomendasi
                                        Strategi</span>
                                </div>
                                <div class="card-body" style="padding: 0;">
                                    @foreach($insights['recommendations'] as $i => $rec)
                                        <div
                                            style="padding: 10px 16px; border-bottom: 1px solid var(--N20); font-size: 14px; color: var(--N800); display: flex; gap: 10px; align-items: flex-start;">
                                            <i class="bi bi-check-circle-fill"
                                                style="color: var(--G300); flex-shrink: 0; margin-top: 2px;"></i>
                                            {{ $rec }}
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            @endif
        @endif

        <!-- Association Rules Table -->
        <div class="atl-card mb-4">
            <div class="card-header">
                <span><i class="bi bi-diagram-3 me-2"></i>Association Rules</span>
                <span class="lozenge lozenge-default">{{ $activity->total_rules }} rules</span>
            </div>
            <div class="table-responsive">
                <table class="atl-table">
                    <thead>
                        <tr>
                            <th style="width: 40px;">#</th>
                            <th>Antecedents (Jika Membeli)</th>
                            <th style="width: 30px;"></th>
                            <th>Consequents (Maka Membeli)</th>
                            <th>Support</th>
                            <th>Confidence</th>
                            <th>Lift</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($activity->rules->take(50) as $index => $rule)
                            <tr>
                                <td style="color: var(--N200);">{{ $index + 1 }}</td>
                                <td>
                                    @foreach(explode(', ', $rule->antecedents) as $item)
                                        <span class="lozenge lozenge-default" style="margin-right: 4px;">{{ $item }}</span>
                                    @endforeach
                                </td>
                                <td style="text-align: center; color: var(--N80);"><i class="bi bi-arrow-right"></i></td>
                                <td>
                                    @foreach(explode(', ', $rule->consequents) as $item)
                                        <span class="lozenge lozenge-info" style="margin-right: 4px;">{{ $item }}</span>
                                    @endforeach
                                </td>
                                <td style="font-variant-numeric: tabular-nums;">{{ number_format($rule->support * 100, 2) }}%
                                </td>
                                <td style="font-variant-numeric: tabular-nums;">{{ number_format($rule->confidence * 100, 2) }}%
                                </td>
                                <td>
                                    <span
                                        style="font-weight: 500; font-variant-numeric: tabular-nums; color: {{ $rule->lift > 1 ? 'var(--G400)' : 'var(--R400)' }};">
                                        {{ number_format($rule->lift, 3) }}
                                        @if($rule->lift > 1)<i class="bi bi-caret-up-fill" style="font-size: 11px;"></i>@else<i
                                        class="bi bi-caret-down-fill" style="font-size: 11px;"></i>@endif
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center" style="padding: 32px; color: var(--N200);">
                                    Tidak ada association rules ditemukan
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($activity->rules->count() > 50)
                <div
                    style="padding: 8px 16px; border-top: 1px solid var(--N30); font-size: 12px; color: var(--N200); text-align: center;">
                    Menampilkan 50 dari {{ $activity->rules->count() }} rules
                </div>
            @endif
        </div>

        @if($activity->report)
            <!-- Narrative Report -->
            <div class="atl-card mb-4">
                <div class="card-header">
                    <span><i class="bi bi-file-text me-2"></i>Laporan Analisa</span>
                </div>
                <div class="card-body report-content">
                    {!! $activity->report->report_text !!}
                </div>
            </div>
        @endif

        <!-- Footer Actions -->
        <div style="display: flex; gap: 8px; justify-content: flex-end; margin-bottom: 24px;">
            <a href="{{ route('history.index') }}" class="btn-atl-default">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
            <a href="{{ route('analisa.create') }}" class="btn-atl-primary">
                <i class="bi bi-plus"></i> Analisa Baru
            </a>
        </div>
    </div>

    @push('styles')
        <style>
            .report-content {
                line-height: 1.714;
                color: var(--N800);
                font-size: 14px;
            }

            .report-content h3 {
                font-size: 16px;
                font-weight: 600;
                color: var(--N900);
                margin: 24px 0 8px;
                padding-bottom: 8px;
                border-bottom: 1px solid var(--N30);
            }

            .report-content h3:first-child {
                margin-top: 0;
            }

            .report-content p {
                margin-bottom: 12px;
            }

            .report-content ul,
            .report-content ol {
                padding-left: 20px;
                margin-bottom: 12px;
            }

            .report-content li {
                margin-bottom: 4px;
            }

            .report-content strong {
                color: var(--N900);
            }
        </style>
    @endpush
@endsection