@extends('layouts.app')

@section('title', 'Riwayat Ujian')

@section('content')
<div class="cat-page-header">
    <div class="cat-page-title-wrap">
        <div class="cat-page-icon"><i class="fa-solid fa-clock-rotate-left"></i></div>
        <div>
            <h1 class="cat-page-title">Riwayat Ujian Saya</h1>
            <p class="cat-page-subtitle">Daftar seluruh ujian CAT yang pernah dan sedang Anda kerjakan</p>
        </div>
    </div>
</div>

<div class="cat-panel">
    <div class="cat-panel-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 small">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">Modul Ujian</th>
                        <th>Mulai</th>
                        <th>Selesai</th>
                        <th class="text-center">Benar / Total</th>
                        <th class="text-center">Skor</th>
                        <th class="text-center">Status</th>
                        <th class="pe-3 text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($attempts as $att)
                        <tr>
                            <td class="ps-3">
                                <div class="fw-bold">{{ $att->module?->module ?? '-' }}</div>
                                <span class="badge badge-soft-{{ $att->module?->kategoriRef?->color ?? 'blue' }}" style="font-size:10px;">
                                    {{ $att->module?->kategori }}
                                </span>
                            </td>
                            <td>{{ $att->crtdt?->format('d M Y H:i') }}</td>
                            <td>{{ $att->finished_at ? $att->finished_at->format('d M Y H:i') : 'Berlangsung' }}</td>
                            <td class="text-center">{{ $att->correct_count }} / {{ $att->total_question }}</td>
                            <td class="text-center fw-bold fs-6">{{ $att->isFinished() ? $att->score : '-' }}</td>
                            <td class="text-center">
                                @if(!$att->isFinished())
                                    <span class="badge badge-soft-amber rounded-pill px-2">Berlangsung</span>
                                @elseif($att->isPassed())
                                    <span class="badge badge-soft-green rounded-pill px-2">Lulus</span>
                                @else
                                    <span class="badge badge-soft-red rounded-pill px-2">Belum Lulus</span>
                                @endif
                            </td>
                            <td class="pe-3 text-end">
                                @if(!$att->isFinished())
                                    <a href="{{ route('exam.start', $att->module_id) }}" class="btn btn-sm btn-primary">
                                        <i class="fa-solid fa-play me-1"></i> Lanjutkan
                                    </a>
                                @else
                                    <a href="{{ route('exam.result', $att->id) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="fa-solid fa-eye me-1"></i> Hasil
                                    </a>
                                    @if($att->isPassed())
                                        <a href="{{ route('certificates.show', $att->id) }}" class="btn btn-sm btn-success">
                                            <i class="fa-solid fa-award me-1"></i> Sertifikat
                                        </a>
                                    @endif
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                Anda belum memiliki riwayat ujian. <a href="{{ route('dashboard') }}">Mulai ujian dari Beranda</a>.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
