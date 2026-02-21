@extends('layouts.app')

@section('title', 'Riwayat Analisa')
@section('page-title', 'Riwayat Analisa')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="table-card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-clock-history me-2"></i>Semua Aktivitas Analisa</span>
                    <a href="{{ route('analisa.create') }}" class="btn btn-sm btn-primary">
                        <i class="bi bi-plus-circle me-1"></i>Analisa Baru
                    </a>
                </div>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Judul</th>
                                <th>File</th>
                                <th>Transaksi</th>
                                <th>Rules</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($activities as $index => $activity)
                                <tr>
                                    <td class="text-muted">{{ $activities->firstItem() + $index }}</td>
                                    <td class="fw-medium">{{ $activity->title }}</td>
                                    <td>
                                        <span class="text-muted">
                                            <i class="bi bi-file-earmark-spreadsheet me-1"></i>{{ $activity->file_name }}
                                        </span>
                                    </td>
                                    <td>{{ number_format($activity->total_transactions) }}</td>
                                    <td>{{ number_format($activity->total_rules) }}</td>
                                    <td>
                                        <span class="badge {{ $activity->status_badge }}">
                                            {{ $activity->status_label }}
                                        </span>
                                    </td>
                                    <td class="text-muted">
                                        {{ $activity->created_at->locale('id')->isoFormat('D MMM Y, HH:mm') }}</td>
                                    <td>
                                        @if($activity->isCompleted())
                                            <a href="{{ route('activity.show', $activity->id) }}"
                                                class="btn btn-sm btn-outline-primary">
                                                <i class="bi bi-eye"></i> Detail
                                            </a>
                                        @elseif($activity->isProcessing())
                                            <span class="text-info small">
                                                <div class="spinner-border spinner-border-sm" role="status"></div>
                                                Memproses...
                                            </span>
                                        @elseif($activity->status === 'failed')
                                            <button class="btn btn-sm btn-outline-danger"
                                                onclick="showError('Gagal', '{{ $activity->error_message }}')">
                                                <i class="bi bi-info-circle"></i> Info
                                            </button>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center text-muted py-5">
                                        <i class="bi bi-inbox" style="font-size: 3rem;"></i>
                                        <p class="mt-3 mb-2 fw-medium">Belum ada riwayat analisa</p>
                                        <p class="text-muted mb-3">Mulai analisa pertama Anda sekarang!</p>
                                        <a href="{{ route('analisa.create') }}" class="btn btn-primary">
                                            <i class="bi bi-plus-circle me-2"></i>Analisa Baru
                                        </a>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($activities->hasPages())
                    <div class="card-footer bg-white border-top">
                        <div class="d-flex justify-content-center">
                            {{ $activities->links() }}
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection