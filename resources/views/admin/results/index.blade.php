@extends('layouts.app')

@section('title', 'Rekap Hasil Ujian')

@section('content')
<div class="cat-page-header">
    <div class="cat-page-title-wrap">
        <div class="cat-page-icon"><i class="fa-solid fa-chart-column"></i></div>
        <div>
            <h1 class="cat-page-title">Rekap Hasil Ujian CAT</h1>
            <p class="cat-page-subtitle">Pantau nilai peserta, review jawaban, reset ujian, atau export ke CSV/Excel</p>
        </div>
    </div>
    <a href="{{ route('admin.results.export', request()->query()) }}" class="btn btn-success btn-sm px-3 fw-semibold">
        <i class="fa-solid fa-file-csv me-1"></i> Export CSV
    </a>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="cat-panel mb-0"><div class="cat-panel-body text-center">
            <div class="text-muted small fw-semibold">Total Ujian</div>
            <div class="fs-3 fw-bold text-primary">{{ $summary['total'] }}</div>
        </div></div>
    </div>
    <div class="col-6 col-md-3">
        <div class="cat-panel mb-0"><div class="cat-panel-body text-center">
            <div class="text-muted small fw-semibold">Lulus</div>
            <div class="fs-3 fw-bold text-success">{{ $summary['lulus'] }}</div>
        </div></div>
    </div>
    <div class="col-6 col-md-3">
        <div class="cat-panel mb-0"><div class="cat-panel-body text-center">
            <div class="text-muted small fw-semibold">Tidak Lulus</div>
            <div class="fs-3 fw-bold text-danger">{{ $summary['tidak_lulus'] }}</div>
        </div></div>
    </div>
    <div class="col-6 col-md-3">
        <div class="cat-panel mb-0"><div class="cat-panel-body text-center">
            <div class="text-muted small fw-semibold">Rata-rata Skor</div>
            <div class="fs-3 fw-bold text-dark">{{ $summary['avg_score'] }}</div>
        </div></div>
    </div>
</div>

<div class="cat-panel">
    <div class="cat-panel-header">
        <h2 class="cat-panel-title"><i class="fa-solid fa-table"></i> Data Hasil Ujian</h2>
        <form method="GET" class="d-flex gap-2 flex-wrap">
            <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="Cari peserta..." style="width:180px;">
            <select name="module_id" class="form-select form-select-sm" style="width:200px;">
                <option value="">Semua Modul</option>
                @foreach($modules as $m)
                    <option value="{{ $m->id }}" @selected(request('module_id') === $m->id)>{{ $m->module }}</option>
                @endforeach
            </select>
            <select name="status" class="form-select form-select-sm" style="width:140px;">
                <option value="">Semua Status</option>
                <option value="lulus" @selected(request('status') === 'lulus')>Lulus</option>
                <option value="tidak_lulus" @selected(request('status') === 'tidak_lulus')>Tidak Lulus</option>
            </select>
            <button type="submit" class="btn btn-sm btn-outline-primary"><i class="fa-solid fa-filter me-1"></i>Filter</button>
            @if(request()->hasAny(['search', 'module_id', 'status']))
                <a href="{{ route('admin.results.index') }}" class="btn btn-sm btn-light border">Reset</a>
            @endif
        </form>
    </div>
    <div class="cat-panel-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 small">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">Peserta</th>
                        <th>Modul Ujian</th>
                        <th class="text-center">Benar / Total</th>
                        <th class="text-center">Skor</th>
                        <th class="text-center">Status</th>
                        <th>Selesai</th>
                        <th class="pe-3 text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($attempts as $att)
                        <tr>
                            <td class="ps-3">
                                <div class="fw-bold">{{ $att->user?->fullname ?? '-' }}</div>
                                <div class="text-muted" style="font-size:11px;">{{ $att->user?->username }} · {{ $att->user?->email }}</div>
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $att->module?->module ?? '-' }}</div>
                                <span class="badge badge-soft-{{ $att->module?->kategoriRef?->color ?? 'blue' }}" style="font-size:10px;">{{ $att->module?->kategori }}</span>
                            </td>
                            <td class="text-center">{{ $att->correct_count }} / {{ $att->total_question }}</td>
                            <td class="text-center fw-bold fs-6">{{ $att->score }}</td>
                            <td class="text-center">
                                @if($att->isPassed())
                                    <span class="badge badge-soft-green rounded-pill px-2">Lulus</span>
                                @else
                                    <span class="badge badge-soft-red rounded-pill px-2">Tidak Lulus</span>
                                @endif
                            </td>
                            <td>{{ $att->finished_at?->format('d M Y H:i') }}</td>
                            <td class="pe-3 text-end">
                                <a href="{{ route('admin.results.show', $att->id) }}" class="btn btn-sm btn-outline-primary" title="Detail Jawaban">
                                    <i class="fa-solid fa-eye"></i>
                                </a>
                                @if($att->isPassed())
                                    <a href="{{ route('certificates.show', $att->id) }}" class="btn btn-sm btn-outline-success" title="Lihat Sertifikat">
                                        <i class="fa-solid fa-award"></i>
                                    </a>
                                @endif
                                <form action="{{ route('admin.results.destroy', $att->id) }}" method="POST" class="d-inline">
                                    @csrf @method('DELETE')
                                    <button type="button" class="btn btn-sm btn-outline-danger btn-reset-attempt"
                                            data-name="{{ $att->user?->fullname }} ({{ $att->module?->module }})" title="Reset / Hapus Ujian">
                                        <i class="fa-solid fa-rotate-left"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">Belum ada data hasil ujian yang sesuai filter.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.querySelectorAll('.btn-reset-attempt').forEach(btn => {
    btn.addEventListener('click', function () {
        const form = this.closest('form');
        Swal.fire({
            title: 'Reset Hasil Ujian?',
            text: `Hasil ujian ${this.dataset.name} akan dihapus sehingga peserta dapat mengerjakan ulang.`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc2626',
            confirmButtonText: 'Ya, Reset',
            cancelButtonText: 'Batal'
        }).then(r => { if (r.isConfirmed) form.submit(); });
    });
});
</script>
@endpush
