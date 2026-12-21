@extends('layouts.app')

@section('title', 'Master Modul & Soal')

@section('content')
<div class="cat-page-header">
    <div class="cat-page-title-wrap">
        <div class="cat-page-icon"><i class="fa-solid fa-layer-group"></i></div>
        <div>
            <h1 class="cat-page-title">Master Modul &amp; Bank Soal</h1>
            <p class="cat-page-subtitle">Kelola modul ujian CAT beserta daftar pertanyaan dan kunci jawaban</p>
        </div>
    </div>
    <button class="btn btn-primary btn-sm px-3 fw-semibold" onclick="openAddModuleModal()">
        <i class="fa-solid fa-plus me-1"></i> Tambah Modul
    </button>
</div>

<div class="cat-panel">
    <div class="cat-panel-header">
        <h2 class="cat-panel-title"><i class="fa-solid fa-table-list"></i> Daftar Modul ({{ $modules->count() }})</h2>
        <form method="GET" class="d-flex gap-2 flex-wrap">
            <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="Cari modul..." style="width:200px;">
            <select name="kategori" class="form-select form-select-sm" style="width:160px;">
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->name }}" @selected(request('kategori') === $cat->name)>{{ $cat->name }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-sm btn-outline-primary"><i class="fa-solid fa-filter me-1"></i>Filter</button>
            @if(request()->hasAny(['search', 'kategori']))
                <a href="{{ route('admin.modules.index') }}" class="btn btn-sm btn-light border">Reset</a>
            @endif
        </form>
    </div>
    <div class="cat-panel-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 small">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">Modul</th>
                        <th>Kategori</th>
                        <th class="text-center">Durasi</th>
                        <th class="text-center">Jumlah Soal</th>
                        <th class="text-center">Status</th>
                        <th class="pe-3 text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($modules as $m)
                        @php($color = $m->kategoriRef?->color ?? 'blue')
                        <tr>
                            <td class="ps-3">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0 badge-soft-{{ $color }}" style="width:36px;height:36px;">
                                        <i class="fa-solid {{ $m->icon ?: 'fa-book' }}"></i>
                                    </div>
                                    <div>
                                        <div class="fw-bold text-dark">{{ $m->module }}</div>
                                        <div class="text-muted" style="font-size:12px;">{{ \Illuminate\Support\Str::limit($m->descr, 75) }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge badge-soft-{{ $color }} rounded-pill px-2">{{ $m->kategori }}</span>
                            </td>
                            <td class="text-center fw-semibold">{{ $m->durasi }} menit</td>
                            <td class="text-center">
                                <a href="{{ route('admin.modules.questions', $m->id) }}" class="badge badge-soft-blue text-decoration-none px-3 py-2">
                                    <i class="fa-solid fa-list-check me-1"></i> {{ $m->questions_count }} Soal
                                </a>
                            </td>
                            <td class="text-center">
                                @if($m->aktif === 'Y')
                                    <span class="badge badge-soft-green rounded-pill px-2">Aktif</span>
                                @else
                                    <span class="badge badge-soft-red rounded-pill px-2">Nonaktif</span>
                                @endif
                            </td>
                            <td class="pe-3 text-end">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route('admin.modules.questions', $m->id) }}" class="btn btn-sm btn-outline-primary" title="Kelola Bank Soal">
                                        <i class="fa-solid fa-file-pen"></i> Soal
                                    </a>
                                    <button type="button" class="btn btn-sm btn-outline-warning" title="Edit Modul"
                                            onclick='openEditModuleModal(@json($m))'>
                                        <i class="fa-solid fa-pen"></i>
                                    </button>
                                    <form action="{{ route('admin.modules.destroy', $m->id) }}" method="POST" class="d-inline delete-form">
                                        @csrf @method('DELETE')
                                        <button type="button" class="btn btn-sm btn-outline-danger btn-delete" data-name="{{ $m->module }}" title="Hapus Modul">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">Belum ada data modul.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Add/Edit Module -->
<div class="modal fade" id="moduleModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form id="moduleForm" method="POST" class="modal-content border-0 shadow">
            @csrf
            <input type="hidden" name="_method" id="moduleMethod" value="POST">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="moduleModalTitle">Tambah Modul</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Nama Modul <span class="text-danger">*</span></label>
                    <input type="text" name="module" id="f_module" class="form-control" required maxlength="100">
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Deskripsi</label>
                    <textarea name="descr" id="f_descr" class="form-control" rows="2" maxlength="255"></textarea>
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Kategori <span class="text-danger">*</span></label>
                        <select name="kategori" id="f_kategori" class="form-select" required>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->name }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Durasi (Menit) <span class="text-danger">*</span></label>
                        <input type="number" name="durasi" id="f_durasi" class="form-control" min="1" max="360" value="30" required>
                    </div>
                </div>
                <div class="row g-2">
                    <div class="col-md-7">
                        <label class="form-label small fw-semibold">Icon FontAwesome <span class="text-danger">*</span></label>
                        <input type="text" name="icon" id="f_icon" class="form-control" value="fa-book-open" placeholder="fa-scale-balanced" required>
                    </div>
                    <div class="col-md-5">
                        <label class="form-label small fw-semibold">Status</label>
                        <select name="aktif" id="f_aktif" class="form-select" required>
                            <option value="Y">Aktif</option>
                            <option value="N">Nonaktif</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary fw-semibold">Simpan Modul</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
const moduleModal = new bootstrap.Modal(document.getElementById('moduleModal'));

function openAddModuleModal() {
    document.getElementById('moduleModalTitle').textContent = 'Tambah Modul Baru';
    document.getElementById('moduleForm').action = "{{ route('admin.modules.store') }}";
    document.getElementById('moduleMethod').value = 'POST';
    document.getElementById('f_module').value = '';
    document.getElementById('f_descr').value = '';
    document.getElementById('f_durasi').value = 30;
    document.getElementById('f_icon').value = 'fa-book-open';
    document.getElementById('f_aktif').value = 'Y';
    moduleModal.show();
}

function openEditModuleModal(m) {
    document.getElementById('moduleModalTitle').textContent = 'Edit Modul';
    document.getElementById('moduleForm').action = "{{ url('admin/modules') }}/" + m.id;
    document.getElementById('moduleMethod').value = 'PUT';
    document.getElementById('f_module').value = m.module || '';
    document.getElementById('f_descr').value = m.descr || '';
    document.getElementById('f_kategori').value = m.kategori || '';
    document.getElementById('f_durasi').value = m.durasi || 30;
    document.getElementById('f_icon').value = m.icon || 'fa-book-open';
    document.getElementById('f_aktif').value = m.aktif || 'Y';
    moduleModal.show();
}

document.querySelectorAll('.btn-delete').forEach(btn => {
    btn.addEventListener('click', function () {
        const form = this.closest('form');
        Swal.fire({
            title: 'Hapus Modul?',
            text: `Modul "${this.dataset.name}" beserta seluruh soalnya akan dihapus permanen.`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc2626',
            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal'
        }).then(r => { if (r.isConfirmed) form.submit(); });
    });
});
</script>
@endpush
