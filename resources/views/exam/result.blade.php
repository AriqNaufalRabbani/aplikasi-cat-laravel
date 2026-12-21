@extends('layouts.app')

@section('title', 'Hasil Ujian — ' . ($attempt->module?->module ?? 'CAT'))

@section('content')
@php($passed = $attempt->isPassed())
<div class="cat-page-header">
    <div class="cat-page-title-wrap">
        <div class="cat-page-icon" style="background:{{ $passed ? 'linear-gradient(135deg,#059669,#10b981)' : 'linear-gradient(135deg,#dc2626,#ef4444)' }};">
            <i class="fa-solid {{ $passed ? 'fa-award' : 'fa-clipboard-list' }}"></i>
        </div>
        <div>
            <h1 class="cat-page-title">Hasil Ujian CAT</h1>
            <p class="cat-page-subtitle">{{ $attempt->module?->module }} · Selesai {{ $attempt->finished_at?->format('d M Y, H:i') }} WIB</p>
        </div>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('dashboard') }}" class="btn btn-light border btn-sm px-3">
            <i class="fa-solid fa-house me-1"></i> Beranda
        </a>
        @if($passed)
            <a href="{{ route('certificates.show', $attempt->id) }}" class="btn btn-success btn-sm px-3 fw-semibold">
                <i class="fa-solid fa-certificate me-1"></i> Cetak Sertifikat
            </a>
        @endif
    </div>
</div>

<!-- Score Summary -->
<div class="cat-panel">
    <div class="cat-panel-body">
        <div class="row align-items-center g-4">
            <div class="col-md-4 text-center">
                <div class="mx-auto rounded-circle d-flex flex-column align-items-center justify-content-center text-white shadow"
                     style="width:140px;height:140px;background:{{ $passed ? 'linear-gradient(135deg,#1e3a8a,#2563eb)' : 'linear-gradient(135deg,#991b1b,#dc2626)' }};">
                    <span style="font-size:2.6rem;font-weight:800;line-height:1;">{{ $attempt->score }}</span>
                    <span class="small opacity-75">dari 100</span>
                </div>
                <div class="mt-3">
                    @if($passed)
                        <span class="badge badge-soft-green rounded-pill px-3 py-2 fs-6">
                            <i class="fa-solid fa-circle-check me-1"></i> LULUS (Min. {{ \App\Models\ExamAttempt::PASSING_SCORE }})
                        </span>
                    @else
                        <span class="badge badge-soft-red rounded-pill px-3 py-2 fs-6">
                            <i class="fa-solid fa-circle-xmark me-1"></i> BELUM LULUS (Min. {{ \App\Models\ExamAttempt::PASSING_SCORE }})
                        </span>
                    @endif
                </div>
            </div>
            <div class="col-md-8">
                <h5 class="fw-bold mb-1">{{ $attempt->module?->module }}</h5>
                <p class="text-muted small mb-3">Peserta: <strong>{{ $attempt->user?->fullname }}</strong> ({{ $attempt->user?->username }})</p>
                <div class="row g-3">
                    <div class="col-4">
                        <div class="p-3 rounded-3 text-center" style="background:#eff6ff;border:1px solid #bfdbfe;">
                            <div class="fs-4 fw-bold text-primary">{{ $attempt->total_question }}</div>
                            <div class="small text-muted fw-semibold">Total Soal</div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="p-3 rounded-3 text-center" style="background:#dcfce7;border:1px solid #86efac;">
                            <div class="fs-4 fw-bold text-success">{{ $attempt->correct_count }}</div>
                            <div class="small text-success fw-semibold">Benar</div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="p-3 rounded-3 text-center" style="background:#fee2e2;border:1px solid #fca5a5;">
                            <div class="fs-4 fw-bold text-danger">{{ $attempt->wrong_count }}</div>
                            <div class="small text-danger fw-semibold">Salah / Kosong</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Review Answers -->
<div class="cat-panel">
    <div class="cat-panel-header">
        <h2 class="cat-panel-title"><i class="fa-solid fa-magnifying-glass-chart"></i> Pembahasan &amp; Review Jawaban</h2>
    </div>
    <div class="cat-panel-body">
        @foreach($questions as $idx => $q)
            @php($ua = $userAnswers->get($q->id))
            <div class="p-3 mb-3 rounded-3 border {{ $ua && $ua->is_correct ? 'border-success-subtle bg-success-subtle bg-opacity-10' : 'border-danger-subtle bg-danger-subtle bg-opacity-10' }}">
                <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                    <div class="fw-bold small">{{ $idx + 1 }}. {{ $q->question }}</div>
                    @if($ua && $ua->is_correct)
                        <span class="badge badge-soft-green flex-shrink-0"><i class="fa-solid fa-check me-1"></i>Benar</span>
                    @elseif($ua)
                        <span class="badge badge-soft-red flex-shrink-0"><i class="fa-solid fa-xmark me-1"></i>Salah</span>
                    @else
                        <span class="badge badge-soft-amber flex-shrink-0">Tidak Dijawab</span>
                    @endif
                </div>
                <div class="d-flex flex-column gap-1 small">
                    @foreach($q->answers as $aIdx => $a)
                        @php($isPicked = $ua && $ua->answer_id === $a->id)
                        @php($isKey = $q->key_answer === $a->id)
                        <div class="px-2 py-1 rounded {{ $isKey ? 'bg-success text-white fw-semibold' : ($isPicked ? 'bg-danger text-white' : 'text-secondary') }}">
                            <strong class="me-1">{{ chr(65 + $aIdx) }}.</strong> {{ $a->answer }}
                            @if($isKey) <span class="ms-2 badge bg-white text-success">Kunci Jawaban</span> @endif
                            @if($isPicked && !$isKey) <span class="ms-2 badge bg-white text-danger">Jawaban Anda</span> @endif
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
