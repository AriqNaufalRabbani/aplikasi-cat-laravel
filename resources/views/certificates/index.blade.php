@extends('layouts.app')

@section('title', 'Sertifikat Saya')

@section('content')
<div class="cat-page-header">
    <div class="cat-page-title-wrap">
        <div class="cat-page-icon" style="background:linear-gradient(135deg,#059669,#10b981);"><i class="fa-solid fa-award"></i></div>
        <div>
            <h1 class="cat-page-title">Sertifikat Kelulusan</h1>
            <p class="cat-page-subtitle">Daftar sertifikat resmi yang telah Anda peroleh dari ujian CAT (Skor minimal {{ \App\Models\ExamAttempt::PASSING_SCORE }})</p>
        </div>
    </div>
</div>

<div class="row g-3">
    @forelse($certificates as $cert)
        <div class="col-md-6 col-lg-4">
            <div class="cat-panel h-100 mb-0">
                <div class="cat-panel-body d-flex flex-column justify-content-between h-100">
                    <div>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="badge badge-soft-green rounded-pill px-3 py-2">
                                <i class="fa-solid fa-circle-check me-1"></i> LULUS
                            </span>
                            <span class="fw-bold text-primary fs-5">{{ $cert->score }}/100</span>
                        </div>
                        <h5 class="fw-bold text-dark mb-1">{{ $cert->module?->module }}</h5>
                        <p class="text-muted small mb-3">
                            Kategori {{ $cert->module?->kategori }} · Selesai {{ $cert->finished_at?->format('d M Y') }}
                        </p>
                    </div>
                    <a href="{{ route('certificates.show', $cert->id) }}" class="btn btn-success btn-sm w-100 fw-semibold">
                        <i class="fa-solid fa-print me-1"></i> Lihat &amp; Cetak Sertifikat
                    </a>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="cat-panel">
                <div class="cat-panel-body text-center py-5 text-muted">
                    <i class="fa-solid fa-award fa-3x mb-3 opacity-25"></i>
                    <p class="mb-2">Anda belum memiliki sertifikat kelulusan.</p>
                    <a href="{{ route('dashboard') }}" class="btn btn-primary btn-sm">Mulai Ujian Sekarang</a>
                </div>
            </div>
        </div>
    @endforelse
</div>
@endsection
