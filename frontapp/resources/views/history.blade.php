@extends('layouts.app')

@section('title', 'Riwayat Analisa')

@section('content')
    <!-- Page Header -->
    <div class="page-header" style="display: flex; align-items: flex-end; justify-content: space-between;">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Riwayat</li>
                </ol>
            </nav>
            <h1>Riwayat Analisa</h1>
        </div>
        <div style="padding-bottom: 4px;">
            <a href="{{ route('analisa.create') }}" class="btn-atl-primary">
                <i class="bi bi-plus"></i> Analisa Baru
            </a>
        </div>
    </div>

    <div class="page-content">
        <div class="atl-card">
            @if($activities->count() > 0)
                <table class="atl-table">
                    <thead>
                        <tr>
                            <th style="width: 40px;">#</th>
                            <th>Judul</th>
                            <th>Transaksi</th>
                            <th>Rules</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                            <th style="width: 80px;"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($activities as $index => $activity)
                            <tr class="{{ $activity->isCompleted() ? 'clickable-row' : '' }}" @if($activity->isCompleted())
                            onclick="window.location='{{ route('activity.show', $activity->id) }}'" @endif>
                                <td style="color: var(--N200);">{{ $activities->firstItem() + $index }}</td>
                                <td>
                                    <div style="font-weight: 500;">
                                        @if($activity->isCompleted())
                                            <a href="{{ route('activity.show', $activity->id) }}"
                                                style="color: var(--N800);">{{ $activity->title }}</a>
                                        @else
                                            {{ $activity->title }}
                                        @endif
                                    </div>
                                    <div style="font-size: 12px; color: var(--N200);">
                                        <i class="bi bi-file-earmark me-1"></i>{{ $activity->file_name }}
                                    </div>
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
                                    {{ $activity->created_at->locale('id')->isoFormat('D MMM Y, HH:mm') }}</td>
                                <td>
                                    @if($activity->isCompleted())
                                        <a href="{{ route('activity.show', $activity->id) }}" class="btn-atl-subtle"
                                            title="Lihat detail">
                                            <i class="bi bi-arrow-right"></i>
                                        </a>
                                    @elseif($activity->status === 'failed')
                                        <button class="btn-atl-subtle" style="color: var(--R300);"
                                            onclick="event.stopPropagation(); showError('Error', '{{ addslashes($activity->error_message) }}')">
                                            <i class="bi bi-exclamation-triangle"></i>
                                        </button>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                @if($activities->hasPages())
                    <div style="padding: 12px 16px; border-top: 1px solid var(--N30); display: flex; justify-content: center;">
                        {{ $activities->links() }}
                    </div>
                @endif
            @else
                <div class="empty-state">
                    <div class="empty-icon"><i class="bi bi-inbox"></i></div>
                    <h3>Belum ada riwayat analisa</h3>
                    <p>Mulai analisa pertama Anda dengan mengupload file data penjualan</p>
                    <a href="{{ route('analisa.create') }}" class="btn-atl-primary">
                        <i class="bi bi-plus"></i> Analisa Baru
                    </a>
                </div>
            @endif
        </div>
    </div>
@endsection