@extends('layouts.app')

@section('title', 'Beranda Peserta')

@section('content')
<!-- Hero -->
<div class="sikat-hero">
    <div class="sikat-hero-deco">
        <i class="fa-solid fa-graduation-cap" style="font-size: 64px; color: rgba(255, 255, 255, 0.7)"></i>
    </div>
    <div class="sikat-hero-label">
        <i class="fa-solid fa-star"></i> Selamat Datang
    </div>
    <div class="sikat-hero-name">{{ auth()->user()->fullname }}</div>
    <div class="sikat-hero-meta">
        <i class="fa-solid fa-building-columns" style="opacity: 0.6"></i>
        <span>{{ auth()->user()->role }} · Perumda Tirta Benteng Kota Tangerang</span>
    </div>
    <div class="sikat-stats-row">
        <div class="sikat-stat-card">
            <div class="sikat-stat-value">{{ $stats['modul_selesai'] }}</div>
            <div class="sikat-stat-label">Modul Selesai</div>
        </div>
        <div class="sikat-stat-card">
            <div class="sikat-stat-value">{{ $stats['rata_rata_nilai'] }}</div>
            <div class="sikat-stat-label">Rata-rata Nilai</div>
        </div>
        <div class="sikat-stat-card">
            <div class="sikat-stat-value">{{ $stats['sertifikat_diterima'] }}</div>
            <div class="sikat-stat-label">Sertifikat Lulus</div>
        </div>
        <div class="sikat-stat-card">
            <div class="sikat-stat-value">{{ $stats['modul_tersedia'] }}</div>
            <div class="sikat-stat-label">Modul Tersedia</div>
        </div>
    </div>
</div>

<!-- Section Header -->
<div class="sikat-section-header">
    <div class="sikat-section-title">
        <div class="sikat-section-icon">
            <i class="fa-solid fa-layer-group"></i>
        </div>
        Modul Ujian CAT
    </div>
    <span class="sikat-section-badge">{{ $modules->count() }} MODUL</span>
</div>

<!-- Module Cards -->
<div class="sikat-modules-grid">
    @forelse($modules as $module)
        @php
            $color = $module->kategoriRef->color ?? 'blue';
            $attempt = $module->latest_attempt;
            $pct = $module->status_ujian;
            $hasQuestions = $module->questions_count > 0;
        @endphp
        <div class="sikat-module-card"
             data-id="{{ $module->id }}"
             data-title="{{ $module->module }}"
             data-desc="{{ $module->descr }}"
             data-pct="{{ $pct }}"
             data-questions="{{ $module->questions_count }}"
             data-durasi="{{ $module->durasi }}"
             data-score="{{ $attempt?->score ?? '' }}"
             data-attempt-id="{{ $attempt?->id ?? '' }}"
             data-passed="{{ $attempt?->isPassed() ? '1' : '0' }}">
            <div class="sikat-card-top">
                <div class="sikat-module-icon sikat-icon-{{ $color }}">
                    <i class="fa-solid {{ $module->icon ?: 'fa-book' }}"></i>
                </div>
                <div class="sikat-card-badges">
                    <span class="sikat-badge sikat-badge-{{ $color }}">{{ $module->kategori }}</span>
                    @if($attempt && $attempt->isFinished())
                        @if($attempt->isPassed())
                            <span class="sikat-badge sikat-badge-lulus"><i class="fa-solid fa-check"></i> Lulus ({{ $attempt->score }})</span>
                        @else
                            <span class="sikat-badge" style="background:#fee2e2;color:#b91c1c;"><i class="fa-solid fa-xmark"></i> Nilai {{ $attempt->score }}</span>
                        @endif
                    @endif
                </div>
            </div>
            <div class="sikat-module-title">{{ $module->module }}</div>
            <div class="sikat-module-desc">{{ $module->descr }}</div>
            <div class="sikat-card-meta">
                <span class="sikat-meta-item"><i class="fa-solid fa-file-lines"></i> {{ $module->questions_count }} Soal</span>
                <span class="sikat-meta-item"><i class="fa-regular fa-clock"></i> {{ $module->durasi }} Menit</span>
            </div>
            <div class="sikat-progress-track">
                <div class="sikat-progress-fill sikat-fill-full" data-width="{{ $pct }}"></div>
            </div>
            <div class="sikat-progress-label">
                {{ $pct }}% selesai
                @if(!$hasQuestions)
                    <span class="text-danger ms-1">(Belum ada soal)</span>
                @endif
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="cat-panel">
                <div class="cat-panel-body text-center py-5 text-muted">
                    <i class="fa-solid fa-folder-open fa-2x mb-2 opacity-50"></i>
                    <p class="mb-0">Belum ada modul ujian yang tersedia saat ini.</p>
                </div>
            </div>
        </div>
    @endforelse
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    setTimeout(() => {
        document.querySelectorAll('.sikat-progress-fill').forEach(el => {
            el.style.width = (el.dataset.width || 0) + '%';
        });
    }, 250);

    document.querySelectorAll('.sikat-module-card').forEach(card => {
        card.addEventListener('click', function () {
            const id = this.dataset.id;
            const title = this.dataset.title;
            const desc = this.dataset.desc || '';
            const pct = parseInt(this.dataset.pct || '0', 10);
            const totalSoal = parseInt(this.dataset.questions || '0', 10);
            const durasi = this.dataset.durasi;
            const score = this.dataset.score;
            const attemptId = this.dataset.attemptId;
            const passed = this.dataset.passed === '1';

            if (totalSoal === 0 && pct < 100) {
                Swal.fire({
                    title: title,
                    text: 'Modul ini belum memiliki soal ujian. Silakan hubungi panitia/admin.',
                    icon: 'warning',
                    confirmButtonColor: '#2563eb'
                });
                return;
            }

            if (pct === 100 && attemptId) {
                Swal.fire({
                    title: title,
                    html: `
                        <p style="font-size:13px;color:#64748b;margin-bottom:12px;">${desc}</p>
                        <div class="p-3 rounded-3" style="background:${passed ? '#dcfce7' : '#fee2e2'};color:${passed ? '#15803d' : '#b91c1c'};font-weight:700;">
                            <i class="fa-solid ${passed ? 'fa-circle-check' : 'fa-circle-info'} me-1"></i>
                            Ujian Selesai · Skor Anda: ${score}/100 (${passed ? 'LULUS' : 'BELUM LULUS'})
                        </div>
                    `,
                    icon: passed ? 'success' : 'info',
                    showCancelButton: true,
                    confirmButtonText: passed ? '<i class="fa-solid fa-award me-1"></i> Lihat Sertifikat' : '<i class="fa-solid fa-eye me-1"></i> Lihat Hasil',
                    confirmButtonColor: passed ? '#059669' : '#2563eb',
                    cancelButtonText: 'Tutup'
                }).then(res => {
                    if (res.isConfirmed) {
                        window.location.href = passed
                            ? `{{ url('/certificates') }}/${attemptId}`
                            : `{{ url('/exam/result') }}/${attemptId}`;
                    }
                });
                return;
            }

            const isContinue = pct > 0;
            Swal.fire({
                title: title,
                html: `
                    <p style="font-size:13px;color:#64748b;line-height:1.6;margin-bottom:12px;">${desc}</p>
                    <div class="d-flex justify-content-center gap-3 small fw-semibold text-secondary mb-2">
                        <span><i class="fa-solid fa-file-lines text-primary me-1"></i>${totalSoal} Soal</span>
                        <span><i class="fa-regular fa-clock text-primary me-1"></i>${durasi} Menit</span>
                    </div>
                    <div class="small fw-bold" style="color:${isContinue ? '#c2410c' : '#2563eb'}">
                        ${isContinue ? '<i class="fa-solid fa-hourglass-half me-1"></i>Ujian sedang berlangsung (' + pct + '%)' : '<i class="fa-solid fa-circle-play me-1"></i>Siap memulai ujian?'}
                    </div>
                `,
                icon: isContinue ? 'info' : 'question',
                showCancelButton: true,
                confirmButtonText: isContinue ? '<i class="fa-solid fa-play me-1"></i> Lanjutkan Ujian' : '<i class="fa-solid fa-rocket me-1"></i> Mulai Ujian',
                confirmButtonColor: '#2563eb',
                cancelButtonText: 'Batal'
            }).then(res => {
                if (res.isConfirmed) {
                    window.location.href = `{{ url('/exam') }}/${id}`;
                }
            });
        });
    });
});
</script>
@endpush
