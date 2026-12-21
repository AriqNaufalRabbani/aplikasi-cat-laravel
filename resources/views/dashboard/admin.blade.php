@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="cat-page-header">
    <div class="cat-page-title-wrap">
        <div class="cat-page-icon"><i class="fa-solid fa-gauge-high"></i></div>
        <div>
            <h1 class="cat-page-title">Dashboard Administrator</h1>
            <p class="cat-page-subtitle">Ringkasan pelaksanaan Computer Assisted Test (CAT) Perumda Tirta Benteng</p>
        </div>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.modules.index') }}" class="btn btn-primary btn-sm px-3 fw-semibold">
            <i class="fa-solid fa-plus me-1"></i> Kelola Modul &amp; Soal
        </a>
        <a href="{{ route('admin.results.export') }}" class="btn btn-success btn-sm px-3 fw-semibold">
            <i class="fa-solid fa-file-csv me-1"></i> Export Rekap CSV
        </a>
    </div>
</div>

<!-- KPI Cards -->
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="cat-panel mb-0">
            <div class="cat-panel-body d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold">Peserta Aktif</div>
                    <div class="fs-3 fw-bold text-dark mt-1">{{ $stats['total_peserta'] }}</div>
                </div>
                <div class="rounded-3 d-flex align-items-center justify-content-center" style="width:48px;height:48px;background:#dbeafe;color:#2563eb;">
                    <i class="fa-solid fa-users fa-lg"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="cat-panel mb-0">
            <div class="cat-panel-body d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold">Modul &amp; Bank Soal</div>
                    <div class="fs-3 fw-bold text-dark mt-1">{{ $stats['total_modul'] }} <span class="fs-6 text-muted fw-normal">/ {{ $stats['total_soal'] }} soal</span></div>
                </div>
                <div class="rounded-3 d-flex align-items-center justify-content-center" style="width:48px;height:48px;background:#cffafe;color:#0891b2;">
                    <i class="fa-solid fa-layer-group fa-lg"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="cat-panel mb-0">
            <div class="cat-panel-body d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold">Ujian Selesai</div>
                    <div class="fs-3 fw-bold text-dark mt-1">{{ $stats['total_ujian_selesai'] }}</div>
                </div>
                <div class="rounded-3 d-flex align-items-center justify-content-center" style="width:48px;height:48px;background:#dcfce7;color:#16a34a;">
                    <i class="fa-solid fa-clipboard-check fa-lg"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="cat-panel mb-0">
            <div class="cat-panel-body d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold">Rata-rata / Kelulusan</div>
                    <div class="fs-3 fw-bold text-dark mt-1">{{ $stats['rata_rata_nilai'] }} <span class="fs-6 text-success fw-semibold">({{ $stats['tingkat_kelulusan'] }}%)</span></div>
                </div>
                <div class="rounded-3 d-flex align-items-center justify-content-center" style="width:48px;height:48px;background:#fef3c7;color:#d97706;">
                    <i class="fa-solid fa-trophy fa-lg"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <!-- Recent Exam Attempts -->
    <div class="col-lg-7">
        <div class="cat-panel">
            <div class="cat-panel-header">
                <h2 class="cat-panel-title"><i class="fa-solid fa-clock-rotate-left"></i> Hasil Ujian Terbaru</h2>
                <a href="{{ route('admin.results.index') }}" class="btn btn-outline-primary btn-sm">Lihat Semua</a>
            </div>
            <div class="cat-panel-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 small">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">Peserta</th>
                                <th>Modul</th>
                                <th class="text-center">Benar/Total</th>
                                <th class="text-center">Skor</th>
                                <th class="text-center">Status</th>
                                <th class="pe-3 text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentAttempts as $att)
                                <tr>
                                    <td class="ps-3">
                                        <div class="fw-semibold">{{ $att->user?->fullname ?? '-' }}</div>
                                        <div class="text-muted" style="font-size:11px;">{{ $att->finished_at?->format('d M Y H:i') }}</div>
                                    </td>
                                    <td>{{ $att->module?->module ?? '-' }}</td>
                                    <td class="text-center">{{ $att->correct_count }}/{{ $att->total_question }}</td>
                                    <td class="text-center fw-bold">{{ $att->score }}</td>
                                    <td class="text-center">
                                        @if($att->isPassed())
                                            <span class="badge badge-soft-green rounded-pill px-2">Lulus</span>
                                        @else
                                            <span class="badge badge-soft-red rounded-pill px-2">Tidak Lulus</span>
                                        @endif
                                    </td>
                                    <td class="pe-3 text-end">
                                        <a href="{{ route('admin.results.show', $att->id) }}" class="btn btn-sm btn-light border">
                                            <i class="fa-solid fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted">Belum ada peserta yang menyelesaikan ujian.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Module Summary -->
    <div class="col-lg-5">
        <div class="cat-panel">
            <div class="cat-panel-header">
                <h2 class="cat-panel-title"><i class="fa-solid fa-book-open"></i> Ringkasan Modul</h2>
                <a href="{{ route('admin.modules.index') }}" class="btn btn-outline-primary btn-sm">Kelola</a>
            </div>
            <div class="cat-panel-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 small">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">Modul</th>
                                <th class="text-center">Soal</th>
                                <th class="text-center">Peserta</th>
                                <th class="pe-3 text-center">Avg</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($moduleStats as $m)
                                <tr>
                                    <td class="ps-3">
                                        <div class="fw-semibold">{{ $m->module }}</div>
                                        <span class="badge badge-soft-{{ $m->kategoriRef?->color ?? 'blue' }}" style="font-size:10px;">{{ $m->kategori }}</span>
                                    </td>
                                    <td class="text-center">{{ $m->questions_count }}</td>
                                    <td class="text-center">{{ $m->finished_attempts_count }}</td>
                                    <td class="pe-3 text-center fw-bold">{{ $m->avg_score !== null ? round($m->avg_score, 1) : '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
