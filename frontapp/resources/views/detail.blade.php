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
            @if($activity->status === 'completed')
                <span class="lozenge lozenge-success" style="font-size: 12px;">Selesai</span>
            @elseif($activity->status === 'failed')
                <span class="lozenge lozenge-danger" style="font-size: 12px;">Gagal</span>
            @elseif($activity->status === 'processing')
                <span class="lozenge lozenge-info" style="font-size: 12px;">Diproses</span>
            @endif
        </div>
    </div>

    <div class="page-content">
        <!-- Tab Navigation -->
        <div class="detail-tabs">
            <button class="tab-btn active" data-tab="overview">
                <i class="bi bi-bar-chart-line"></i> Overview
            </button>
            <button class="tab-btn" data-tab="rules">
                <i class="bi bi-diagram-3"></i> Rules <span class="tab-count">{{ $activity->total_rules }}</span>
            </button>
            <button class="tab-btn" data-tab="report">
                <i class="bi bi-file-text"></i> Laporan
            </button>
            <button class="tab-btn" data-tab="debug">
                <i class="bi bi-bug"></i> Debug Profiling <span
                    class="tab-count">{{ $activity->pipelineLogs->count() }}</span>
            </button>
        </div>

        <!-- ==================== TAB: OVERVIEW ==================== -->
        <div class="tab-content active" id="tab-overview">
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
                            <div style="font-size: 14px; font-weight: 500; color: var(--N800);">{{ $activity->file_name }}
                            </div>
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
                                {{ $activity->created_at->locale('id')->isoFormat('D MMM Y') }}
                            </div>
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
        </div>

        <div class="tab-content" id="tab-rules">
            <div class="atl-card mb-4">
                <div class="card-header">
                    <span><i class="bi bi-diagram-3 me-2"></i>Association Rules</span>
                    <span class="lozenge lozenge-default">{{ $activity->total_rules }} rules</span>
                </div>

                {{-- Toolbar: Search + Per Page --}}
                <div
                    style="display: flex; justify-content: space-between; align-items: center; padding: 10px 16px; border-bottom: 1px solid var(--N30); gap: 12px; flex-wrap: wrap;">
                    <div style="position: relative; flex: 1; max-width: 320px;">
                        <i class="bi bi-search"
                            style="position: absolute; left: 10px; top: 50%; transform: translateY(-50%); color: var(--N200); font-size: 13px;"></i>
                        <input type="text" id="rules-search" placeholder="Cari item..."
                            style="width: 100%; padding: 6px 10px 6px 32px; border: 1px solid var(--N40); border-radius: 3px; font-size: 13px; color: var(--N800); background: var(--N0); outline: none;"
                            onfocus="this.style.borderColor='var(--B200)'" onblur="this.style.borderColor='var(--N40)'">
                    </div>
                    <div style="display: flex; align-items: center; gap: 8px; font-size: 13px; color: var(--N400);">
                        <span>Tampilkan</span>
                        <select id="rules-per-page"
                            style="padding: 4px 8px; border: 1px solid var(--N40); border-radius: 3px; font-size: 13px; background: var(--N0); color: var(--N800);">
                            <option value="25" selected>25</option>
                            <option value="50">50</option>
                            <option value="100">100</option>
                            <option value="all">Semua</option>
                        </select>
                        <span>per halaman</span>
                    </div>
                </div>

                {{-- Sortable Table --}}
                <div class="table-responsive">
                    <table class="atl-table" id="rules-table">
                        <thead>
                            <tr>
                                <th style="width: 40px;">#</th>
                                <th>Antecedents (Jika Membeli)</th>
                                <th style="width: 30px;"></th>
                                <th>Consequents (Maka Membeli)</th>
                                <th class="rules-sortable" data-sort="support" style="cursor: pointer; user-select: none;">
                                    Support <i class="bi bi-chevron-expand" style="font-size: 10px;"></i>
                                </th>
                                <th class="rules-sortable" data-sort="confidence"
                                    style="cursor: pointer; user-select: none;">
                                    Confidence <i class="bi bi-chevron-expand" style="font-size: 10px;"></i>
                                </th>
                                <th class="rules-sortable" data-sort="lift" style="cursor: pointer; user-select: none;">
                                    Lift <i class="bi bi-chevron-expand" style="font-size: 10px;"></i>
                                </th>
                            </tr>
                        </thead>
                        <tbody id="rules-tbody">
                        </tbody>
                    </table>
                </div>

                {{-- Pagination Footer --}}
                <div id="rules-pagination"
                    style="display: flex; justify-content: space-between; align-items: center; padding: 10px 16px; border-top: 1px solid var(--N30); font-size: 13px; color: var(--N400); flex-wrap: wrap; gap: 8px;">
                    <div id="rules-info"></div>
                    <div id="rules-pages" style="display: flex; gap: 4px; align-items: center;"></div>
                </div>
            </div>

            {{-- Hidden data store --}}
            @php
                $rulesJson = $activity->rules->map(function ($rule) {
                    return [
                        'antecedents' => $rule->antecedents,
                        'consequents' => $rule->consequents,
                        'support' => $rule->support,
                        'confidence' => $rule->confidence,
                        'lift' => $rule->lift,
                    ];
                })->values();
            @endphp
            <script id="rules-data" type="application/json">{!! json_encode($rulesJson) !!}</script>
        </div>

        <!-- ==================== TAB: REPORT ==================== -->
        <div class="tab-content" id="tab-report">
            @if($activity->report)
                <div class="atl-card mb-4">
                    <div class="card-header">
                        <span><i class="bi bi-file-text me-2"></i>Laporan Analisa</span>
                    </div>
                    <div class="card-body report-content">
                        {!! $activity->report->report_text !!}
                    </div>
                </div>
            @else
                <div class="atl-card">
                    <div class="empty-state">
                        <div class="empty-icon"><i class="bi bi-file-text"></i></div>
                        <h3>Laporan belum tersedia</h3>
                        <p>Laporan akan dibuat setelah analisa selesai</p>
                    </div>
                </div>
            @endif
        </div>

        <!-- ==================== TAB: DEBUG PROFILING ==================== -->
        <div class="tab-content" id="tab-debug">
            @php
                $logs = $activity->pipelineLogs;
                $errorLogs = $logs->whereIn('level', ['error', 'critical']);
                $warnLogs = $logs->where('level', 'warning');
                $timedLogs = $logs->whereNotNull('duration_ms');
                $totalDuration = $timedLogs->sum('duration_ms');
                $peakMemory = $logs->max('memory_mb') ?? 0;

                $stepColors = [
                    'system' => '#6554C0',
                    'read_file' => '#0065FF',
                    'normalize' => '#00B8D9',
                    'clean' => '#36B37E',
                    'apriori' => '#FFAB00',
                    'report' => '#FF5630',
                ];

                $stepLabels = [
                    'system' => 'System',
                    'read_file' => 'Baca File',
                    'normalize' => 'Normalisasi',
                    'clean' => 'Pembersihan',
                    'apriori' => 'Apriori',
                    'report' => 'Laporan',
                ];

                // Group timed operations by step for waterfall
                $stepDurations = $timedLogs->groupBy('step')->map(function ($group) {
                    return $group->sum('duration_ms');
                });
            @endphp

            @if($logs->count() > 0)
                <!-- Profiling Overview Bar -->
                <div class="atl-card mb-3">
                    <div class="card-body" style="padding: 12px 16px;">
                        <div class="profiling-overview">
                            <div class="profiling-stat">
                                <i class="bi bi-stopwatch" style="color: var(--B400);"></i>
                                <div>
                                    <div class="profiling-stat-value">
                                        {{ $totalDuration > 0 ? ($totalDuration >= 1000 ? number_format($totalDuration / 1000, 2) . 's' : number_format($totalDuration, 0) . 'ms') : '—' }}
                                    </div>
                                    <div class="profiling-stat-label">Total Durasi</div>
                                </div>
                            </div>
                            <div class="profiling-stat">
                                <i class="bi bi-memory" style="color: var(--P400);"></i>
                                <div>
                                    <div class="profiling-stat-value">
                                        {{ $peakMemory > 0 ? number_format($peakMemory, 1) . ' MB' : '—' }}
                                    </div>
                                    <div class="profiling-stat-label">Peak Memory</div>
                                </div>
                            </div>
                            <div class="profiling-stat">
                                <i class="bi bi-list-check" style="color: var(--G400);"></i>
                                <div>
                                    <div class="profiling-stat-value">{{ $logs->count() }}</div>
                                    <div class="profiling-stat-label">Log Entries</div>
                                </div>
                            </div>
                            <div class="profiling-stat">
                                <i class="bi bi-exclamation-triangle"
                                    style="color: {{ $errorLogs->count() > 0 ? 'var(--R400)' : 'var(--N200)' }};"></i>
                                <div>
                                    <div class="profiling-stat-value"
                                        style="{{ $errorLogs->count() > 0 ? 'color: var(--R400);' : '' }}">
                                        {{ $errorLogs->count() }}
                                    </div>
                                    <div class="profiling-stat-label">Errors</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Step Waterfall Chart -->
                @if($stepDurations->count() > 0 && $totalDuration > 0)
                    <div class="atl-card mb-3">
                        <div class="card-header">
                            <span><i class="bi bi-water me-2"></i>Waterfall Timeline</span>
                        </div>
                        <div class="card-body" style="padding: 16px;">
                            <div class="waterfall-chart">
                                @foreach($stepDurations as $step => $duration)
                                    @php
                                        $percent = $totalDuration > 0 ? ($duration / $totalDuration) * 100 : 0;
                                        $color = $stepColors[$step] ?? '#97A0AF';
                                        $label = $stepLabels[$step] ?? ucfirst($step);
                                        $durationFormatted = $duration >= 1000 ? number_format($duration / 1000, 2) . 's' : number_format($duration, 0) . 'ms';
                                    @endphp
                                    <div class="waterfall-row">
                                        <div class="waterfall-label">
                                            <span class="waterfall-dot" style="background: {{ $color }};"></span>
                                            {{ $label }}
                                        </div>
                                        <div class="waterfall-bar-wrap">
                                            <div class="waterfall-bar"
                                                style="width: {{ max($percent, 2) }}%; background: {{ $color }};"></div>
                                        </div>
                                        <div class="waterfall-duration">{{ $durationFormatted }}</div>
                                        <div class="waterfall-percent">{{ number_format($percent, 1) }}%</div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Log Filter Controls -->
                <div class="atl-card mb-3">
                    <div class="card-header">
                        <span><i class="bi bi-terminal me-2"></i>Pipeline Log Trail</span>
                        <div class="log-filters">
                            <button class="filter-btn active" data-filter="all">All</button>
                            <button class="filter-btn" data-filter="error">
                                <span class="filter-dot" style="background: var(--R400);"></span> Errors
                                {{ $errorLogs->count() > 0 ? '(' . $errorLogs->count() . ')' : '' }}
                            </button>
                            <button class="filter-btn" data-filter="warning">
                                <span class="filter-dot" style="background: var(--Y300);"></span> Warnings
                            </button>
                            <button class="filter-btn" data-filter="info">
                                <span class="filter-dot" style="background: var(--B400);"></span> Info
                            </button>
                            <button class="filter-btn" data-filter="debug">
                                <span class="filter-dot" style="background: var(--N200);"></span> Debug
                            </button>
                        </div>
                    </div>
                    <div class="log-trail">
                        @foreach($logs as $index => $logEntry)
                            @php
                                $stepColor = $stepColors[$logEntry->step] ?? '#97A0AF';
                                $levelIcon = match ($logEntry->level) {
                                    'debug' => 'bi-code-square',
                                    'info' => 'bi-info-circle-fill',
                                    'warning' => 'bi-exclamation-triangle-fill',
                                    'error' => 'bi-x-circle-fill',
                                    'critical' => 'bi-fire',
                                    default => 'bi-circle',
                                };
                                $levelColor = match ($logEntry->level) {
                                    'debug' => 'var(--N200)',
                                    'info' => 'var(--B400)',
                                    'warning' => '#974F0C',
                                    'error' => 'var(--R400)',
                                    'critical' => 'var(--R400)',
                                    default => 'var(--N200)',
                                };
                                $levelBg = match ($logEntry->level) {
                                    'error', 'critical' => 'var(--R50)',
                                    'warning' => 'var(--Y50)',
                                    default => 'transparent',
                                };
                                $context = $logEntry->context ?? [];
                            @endphp
                            <div class="log-entry" data-level="{{ $logEntry->level }}" data-step="{{ $logEntry->step }}"
                                style="background: {{ $levelBg }};">
                                <!-- Timeline connector -->
                                <div class="log-timeline">
                                    <div class="log-timeline-line" style="background: {{ $stepColor }};"></div>
                                    <div class="log-timeline-dot"
                                        style="border-color: {{ $stepColor }}; {{ in_array($logEntry->level, ['error', 'critical']) ? 'background: var(--R400); border-color: var(--R400);' : '' }}">
                                    </div>
                                </div>

                                <div class="log-body">
                                    <div class="log-header">
                                        <div class="log-meta">
                                            <i class="bi {{ $levelIcon }}" style="color: {{ $levelColor }}; font-size: 13px;"></i>
                                            <span class="log-step-badge"
                                                style="background: {{ $stepColor }};">{{ $stepLabels[$logEntry->step] ?? ucfirst($logEntry->step ?? '—') }}</span>
                                            @if($logEntry->duration_ms)
                                                <span class="log-duration">
                                                    <i class="bi bi-stopwatch"></i>
                                                    {{ $logEntry->duration_ms >= 1000 ? number_format($logEntry->duration_ms / 1000, 2) . 's' : number_format($logEntry->duration_ms, 0) . 'ms' }}
                                                </span>
                                            @endif
                                            @if($logEntry->memory_mb)
                                                <span class="log-memory">
                                                    <i class="bi bi-memory"></i> {{ number_format($logEntry->memory_mb, 1) }} MB
                                                </span>
                                            @endif
                                        </div>
                                        <span
                                            class="log-time">{{ $logEntry->logged_at ? $logEntry->logged_at->format('H:i:s.v') : '' }}</span>
                                    </div>

                                    <div class="log-message">{{ $logEntry->message }}</div>

                                    @if(!empty($context))
                                        <div class="log-context-toggle"
                                            onclick="this.nextElementSibling.classList.toggle('expanded'); this.querySelector('.toggle-icon').classList.toggle('rotated');">
                                            <i class="bi bi-chevron-right toggle-icon"></i>
                                            <span>Context ({{ count($context) }} fields)</span>
                                        </div>
                                        <div class="log-context">
                                            @foreach($context as $key => $value)
                                                <div class="ctx-row">
                                                    <span class="ctx-key">{{ $key }}</span>
                                                    <span
                                                        class="ctx-value">@if(is_array($value)){{ json_encode($value, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}@elseif(strlen((string) $value) > 300)
                                                        <pre class="ctx-code">{{ $value }}</pre>@else{{ $value }}@endif
                                                    </span>
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @else
                <div class="atl-card">
                    <div class="empty-state">
                        <div class="empty-icon"><i class="bi bi-bug"></i></div>
                        <h3>Belum ada log pipeline</h3>
                        <p>Log akan muncul saat analisa dijalankan melalui pipeline Python</p>
                    </div>
                </div>
            @endif
        </div>

        <!-- Footer Actions -->
        <div style="display: flex; gap: 8px; justify-content: flex-end; margin-bottom: 24px; margin-top: 16px;">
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
            /* ============ TABS ============ */
            .detail-tabs {
                display: flex;
                gap: 0;
                border-bottom: 2px solid var(--N30);
                margin-bottom: 20px;
            }

            .tab-btn {
                background: none;
                border: none;
                padding: 10px 16px;
                font-size: 14px;
                font-weight: 500;
                color: var(--N300);
                cursor: pointer;
                border-bottom: 2px solid transparent;
                margin-bottom: -2px;
                display: flex;
                align-items: center;
                gap: 6px;
                transition: color 0.15s, border-color 0.15s;
            }

            .tab-btn:hover {
                color: var(--N800);
            }

            .tab-btn.active {
                color: var(--B400);
                border-bottom-color: var(--B400);
            }

            .tab-count {
                background: var(--N30);
                color: var(--N400);
                font-size: 11px;
                font-weight: 600;
                padding: 1px 6px;
                border-radius: 10px;
            }

            .tab-btn.active .tab-count {
                background: var(--B50);
                color: var(--B400);
            }

            .tab-content {
                display: none;
            }

            .tab-content.active {
                display: block;
            }

            /* ============ REPORT ============ */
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

            /* ============ PROFILING OVERVIEW ============ */
            .profiling-overview {
                display: flex;
                gap: 32px;
                flex-wrap: wrap;
            }

            .profiling-stat {
                display: flex;
                align-items: center;
                gap: 10px;
            }

            .profiling-stat i {
                font-size: 20px;
            }

            .profiling-stat-value {
                font-size: 18px;
                font-weight: 600;
                color: var(--N900);
                font-variant-numeric: tabular-nums;
                line-height: 1.2;
            }

            .profiling-stat-label {
                font-size: 11px;
                color: var(--N200);
                text-transform: uppercase;
                letter-spacing: 0.04em;
                font-weight: 600;
            }

            /* ============ WATERFALL CHART ============ */
            .waterfall-chart {
                display: flex;
                flex-direction: column;
                gap: 6px;
            }

            .waterfall-row {
                display: flex;
                align-items: center;
                gap: 12px;
            }

            .waterfall-label {
                width: 110px;
                font-size: 13px;
                font-weight: 500;
                color: var(--N500);
                display: flex;
                align-items: center;
                gap: 6px;
                flex-shrink: 0;
            }

            .waterfall-dot {
                width: 8px;
                height: 8px;
                border-radius: 2px;
                flex-shrink: 0;
            }

            .waterfall-bar-wrap {
                flex: 1;
                height: 20px;
                background: var(--N20);
                border-radius: 3px;
                overflow: hidden;
            }

            .waterfall-bar {
                height: 100%;
                border-radius: 3px;
                min-width: 3px;
                transition: width 0.5s ease;
            }

            .waterfall-duration {
                width: 70px;
                font-size: 13px;
                font-weight: 600;
                color: var(--N800);
                font-variant-numeric: tabular-nums;
                text-align: right;
                flex-shrink: 0;
            }

            .waterfall-percent {
                width: 50px;
                font-size: 12px;
                color: var(--N200);
                font-variant-numeric: tabular-nums;
                text-align: right;
                flex-shrink: 0;
            }

            /* ============ LOG FILTERS ============ */
            .log-filters {
                display: flex;
                gap: 4px;
            }

            .filter-btn {
                background: var(--N20);
                border: none;
                padding: 3px 10px;
                font-size: 12px;
                font-weight: 500;
                color: var(--N400);
                border-radius: 3px;
                cursor: pointer;
                display: flex;
                align-items: center;
                gap: 4px;
                transition: all 0.1s;
            }

            .filter-btn:hover {
                background: var(--N30);
                color: var(--N800);
            }

            .filter-btn.active {
                background: var(--B50);
                color: var(--B400);
            }

            .filter-dot {
                width: 6px;
                height: 6px;
                border-radius: 50%;
            }

            /* ============ LOG TRAIL (Sentry-style) ============ */
            .log-trail {
                max-height: 800px;
                overflow-y: auto;
            }

            .log-entry {
                display: flex;
                padding: 0;
                border-bottom: 1px solid var(--N20);
                transition: background 0.1s;
            }

            .log-entry:hover {
                background: var(--N10) !important;
            }

            .log-entry[data-level="error"],
            .log-entry[data-level="critical"] {
                border-left: 3px solid var(--R400);
            }

            .log-entry[data-level="warning"] {
                border-left: 3px solid var(--Y300);
            }

            /* Timeline */
            .log-timeline {
                width: 28px;
                display: flex;
                flex-direction: column;
                align-items: center;
                position: relative;
                flex-shrink: 0;
                padding-top: 14px;
            }

            .log-timeline-line {
                position: absolute;
                top: 0;
                bottom: 0;
                width: 2px;
                opacity: 0.3;
            }

            .log-timeline-dot {
                width: 8px;
                height: 8px;
                border-radius: 50%;
                border: 2px solid;
                background: var(--N0);
                z-index: 1;
                flex-shrink: 0;
            }

            /* Log body */
            .log-body {
                flex: 1;
                padding: 8px 12px 8px 0;
                min-width: 0;
            }

            .log-header {
                display: flex;
                justify-content: space-between;
                align-items: center;
                margin-bottom: 2px;
            }

            .log-meta {
                display: flex;
                align-items: center;
                gap: 6px;
                flex-wrap: wrap;
            }

            .log-step-badge {
                font-size: 10px;
                font-weight: 700;
                color: white;
                padding: 1px 6px;
                border-radius: 2px;
                text-transform: uppercase;
                letter-spacing: 0.04em;
            }

            .log-duration,
            .log-memory {
                font-size: 11px;
                color: var(--N200);
                font-variant-numeric: tabular-nums;
                display: flex;
                align-items: center;
                gap: 3px;
            }

            .log-time {
                font-size: 11px;
                color: var(--N200);
                font-family: 'SF Mono', 'Fira Code', 'Cascadia Code', monospace;
                font-variant-numeric: tabular-nums;
                flex-shrink: 0;
            }

            .log-message {
                font-size: 13px;
                color: var(--N800);
                line-height: 1.5;
                word-break: break-word;
            }

            /* Context */
            .log-context-toggle {
                font-size: 12px;
                color: var(--B400);
                cursor: pointer;
                display: flex;
                align-items: center;
                gap: 4px;
                margin-top: 4px;
                user-select: none;
            }

            .log-context-toggle:hover {
                text-decoration: underline;
            }

            .toggle-icon {
                transition: transform 0.15s;
                font-size: 10px;
            }

            .toggle-icon.rotated {
                transform: rotate(90deg);
            }

            .log-context {
                display: none;
                margin-top: 6px;
                padding: 8px 10px;
                background: var(--N900);
                border-radius: 3px;
                font-family: 'SF Mono', 'Fira Code', 'Cascadia Code', monospace;
                font-size: 12px;
                max-height: 300px;
                overflow-y: auto;
            }

            .log-context.expanded {
                display: block;
            }

            .ctx-row {
                display: flex;
                gap: 8px;
                padding: 2px 0;
                border-bottom: 1px solid rgba(255, 255, 255, 0.06);
            }

            .ctx-row:last-child {
                border-bottom: none;
            }

            .ctx-key {
                color: #79B8FF;
                flex-shrink: 0;
                min-width: 120px;
            }

            .ctx-key::after {
                content: ':';
                color: var(--N300);
            }

            .ctx-value {
                color: #E1E4E8;
                word-break: break-all;
            }

            .ctx-code {
                margin: 4px 0 0;
                white-space: pre-wrap;
                color: #ABF5D1;
                font-size: 11px;
                max-height: 150px;
                overflow-y: auto;
            }

            /* ============ PAGINATION ============ */
            .pg-btn {
                background: var(--N0);
                border: 1px solid var(--N40);
                padding: 4px 10px;
                font-size: 13px;
                color: var(--N600);
                border-radius: 3px;
                cursor: pointer;
                transition: all 0.1s;
                min-width: 32px;
                text-align: center;
            }

            .pg-btn:hover:not(:disabled) {
                background: var(--N20);
                border-color: var(--N60);
            }

            .pg-btn.pg-active {
                background: var(--B400);
                border-color: var(--B400);
                color: white;
            }

            .pg-btn:disabled {
                opacity: 0.4;
                cursor: not-allowed;
            }

            .rules-sortable:hover {
                background: var(--N10);
            }
        </style>
    @endpush

    @push('scripts')
        <script>
            // Tab switching
            document.querySelectorAll('.tab-btn').forEach(btn => {
                btn.addEventListener('click', () => {
                    document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
                    document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
                    btn.classList.add('active');
                    document.getElementById('tab-' + btn.dataset.tab).classList.add('active');
                });
            });

            // Log level filtering
            document.querySelectorAll('.filter-btn').forEach(btn => {
                btn.addEventListener('click', () => {
                    document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
                    btn.classList.add('active');
                    const filter = btn.dataset.filter;
                    document.querySelectorAll('.log-entry').forEach(entry => {
                        if (filter === 'all') {
                            entry.style.display = '';
                        } else if (filter === 'error') {
                            entry.style.display = (entry.dataset.level === 'error' || entry.dataset.level === 'critical') ? '' : 'non                 e';
                        } else {
                            entry.style.display = entry.dataset.level === filter ? '' : 'none';
                        }
                    });
                });
            });

            // ========== RULES PAGINATION ==========
            (function () {
                const allRules = JSON.parse(document.getElementById('rules-data').textContent || '[]');
                let filtered = [...allRules];
                let currentPage = 1;
                let perPage = 25;
                let sortKey = null;
                let sortAsc = true;

                const tbody = document.getElementById('rules-tbody');
                const infoEl = document.getElementById('rules-info');
                const pagesEl = document.getElementById('rules-pages');
                const searchInput = document.getElementById('rules-search');
                const perPageSelect = document.getElementById('rules-per-page');

                function makeLozenge(items, type) {
                    return items.split(', ').map(item =>
                        `<span class="lozenge lozenge-${type}" style="margin-right:4px;">${item}</span>`
                    ).join('');
                }

                function renderTable() {
                    const total = filtered.length;
                    const isAll = perPage === 'all';
                    const pp = isAll ? total : perPage;
                    const totalPages = isAll ? 1 : Math.ceil(total / pp);
                    if (currentPage > totalPages) currentPage = totalPages || 1;

                    const start = (currentPage - 1) * pp;
                    const pageData = filtered.slice(start, start + pp);

                    if (pageData.length === 0) {
                        tbody.innerHTML = `<tr><td colspan="7" style="padding:32px;color:var(--N200);text-align:center;">
                                                        ${allRules.length === 0 ? 'Tidak ada association rules ditemukan' : 'Tidak ada rules yang cocok dengan pencarian'}
                                                    </td></tr>`;
                    } else {
                        tbody.innerHTML = pageData.map((r, i) => {
                            const idx = start + i + 1;
                            const liftColor = r.lift > 1 ? 'var(--G400)' : 'var(--R400)';
                            const liftIcon = r.lift > 1 ? 'bi-caret-up-fill' : 'bi-caret-down-fill';
                            return `<tr>
                                                            <td style="color:var(--N200);">${idx}</td>
                                                            <td>${makeLozenge(r.antecedents, 'default')}</td>
                                                            <td style="text-align:center;color:var(--N80);"><i class="bi bi-arrow-right"></i></td>
                                                            <td>${makeLozenge(r.consequents, 'info')}</td>
                                                            <td style="font-variant-numeric:tabular-nums;">${(r.support * 100).toFixed(2)}%</td>
                                                            <td style="font-variant-numeric:tabular-nums;">${(r.confidence * 100).toFixed(2)}%</td>
                                                            <td><span style="font-weight:500;font-variant-numeric:tabular-nums;color:${liftColor};">
                                                                ${r.lift.toFixed(3)} <i class="bi ${liftIcon}" style="font-size:11px;"></i>
                                                            </span></td>
                                                        </tr>`;
                        }).join('');
                    }

                    // Info text
                    if (total > 0) {
                        infoEl.textContent = `Menampilkan ${start + 1}–${Math.min(start + pp, total)} dari ${total} rules`;
                    } else {
                        infoEl.textContent = '';
                    }

                    // Pagination buttons
                    if (totalPages <= 1) {
                        pagesEl.innerHTML = '';
                        return;
                    }

                    let html = '';
                    html += `<button class="pg-btn" ${currentPage === 1 ? 'disabled' : ''} data-page="${currentPage - 1}">
                                                    <i class="bi bi-chevron-left"></i></button>`;

                    const maxVisible = 7;
                    let pages = [];
                    if (totalPages <= maxVisible) {
                        for (let i = 1; i <= totalPages; i++) pages.push(i);
                    } else {
                        pages.push(1);
                        if (currentPage > 3) pages.push('...');
                        for (let i = Math.max(2, currentPage - 1); i <= Math.min(totalPages - 1, currentPage + 1); i++) pages.push(i);
                        if (currentPage < totalPages - 2) pages.push('...');
                        pages.push(totalPages);
                    }

                    pages.forEach(p => {
                        if (p === '...') {
                            html += `<span style="padding:0 4px;color:var(--N200);">…</span>`;
                        } else {
                            html += `<button class="pg-btn ${p === currentPage ? 'pg-active' : ''}" data-page="${p}">${p}</button>`;
                        }
                    });

                    html += `<button class="pg-btn" ${currentPage === totalPages ? 'disabled' : ''} data-page="${currentPage + 1}">
                                                    <i class="bi bi-chevron-right"></i></button>`;

                    pagesEl.innerHTML = html;
                    pagesEl.querySelectorAll('.pg-btn').forEach(btn => {
                        btn.addEventListener('click', () => {
                            if (!btn.disabled) {
                                currentPage = parseInt(btn.dataset.page);
                                renderTable();
                            }
                        });
                    });
                }

                function applyFilter() {
                    const q = searchInput.value.toLowerCase().trim();
                    filtered = q ? allRules.filter(r =>
                        r.antecedents.toLowerCase().includes(q) || r.consequents.toLowerCase().includes(q)
                    ) : [...allRules];
                    if (sortKey) applySort();
                    currentPage = 1;
                    renderTable();
                }

                function applySort() {
                    filtered.sort((a, b) => {
                        const diff = a[sortKey] - b[sortKey];
                        return sortAsc ? diff : -diff;
                    });
                }

                // Events
                searchInput.addEventListener('input', applyFilter);

                perPageSelect.addEventListener('change', () => {
                    const val = perPageSelect.value;
                    perPage = val === 'all' ? 'all' : parseInt(val);
                    currentPage = 1;
                    renderTable();
                });

                document.querySelectorAll('.rules-sortable').forEach(th => {
                    th.addEventListener('click', () => {
                        const key = th.dataset.sort;
                        if (sortKey === key) { sortAsc = !sortAsc; }
                        else { sortKey = key; sortAsc = false; } // default descending

                        // Update icons
                        document.querySelectorAll('.rules-sortable i').forEach(icon => {
                            icon.className = 'bi bi-chevron-expand';
                            icon.style.fontSize = '10px';
                        });
                        th.querySelector('i').className = sortAsc ? 'bi bi-chevron-up' : 'bi bi-chevron-down';

                        applySort();
                        renderTable();
                    });
                });

                // Initial render
                renderTable();
            })();
        </script>
    @endpush
@endsection