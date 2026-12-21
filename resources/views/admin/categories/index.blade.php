@extends('layouts.app')

@section('title', 'Master Kategori')

@section('content')
<div class="cat-page-header">
    <div class="cat-page-title-wrap">
        <div class="cat-page-icon"><i class="fa-solid fa-tags"></i></div>
        <div>
            <h1 class="cat-page-title">Master Kategori Modul</h1>
            <p class="cat-page-subtitle">Kelola kategori dan warna badge untuk pengelompokan modul ujian CAT</p>
        </div>
    </div>
    <button class="btn btn-primary btn-sm px-3 fw-semibold" onclick="openAddCatModal()">
        <i class="fa-solid fa-plus me-1"></i> Tambah Kategori
    </button>
</div>

<div class="cat-panel">
    <div class="cat-panel-header">
        <h2 class="cat-panel-title"><i class="fa-solid fa-list"></i> Daftar Kategori ({{ $categories->count() }})</h2>
    </div>
    <div class="cat-panel-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 small">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3" style="width:60px;">ID</th>
                        <th>Nama Kategori</th>
                        <th>Warna Badge</th>
                        <th class="text-center">Jumlah Modul</th>
                        <th class="text-center">Status</th>
                        <th class="pe-3 text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($categories as $cat)
                        <tr>
                            <td class="ps-3 text-muted">#{{ $cat->id }}</td>
                            <td class="fw-bold">{{ $cat->name }}</td>
                            <td>
                                <span class="badge badge-soft-{{ $cat->color }} rounded-pill px-3 py-2">{{ strtoupper($cat->color) }}</span>
                            </td>
                            <td class="text-center fw-semibold">{{ $cat->modules_count }} Modul</td>
                            <td class="text-center">
                                @if($cat->aktif === 'Y')
                                    <span class="badge badge-soft-green rounded-pill px-2">Aktif</span>
                                @else
                                    <span class="badge badge-soft-red rounded-pill px-2">Nonaktif</span>
                                @endif
                            </td>
                            <td class="pe-3 text-end">
                                <button type="button" class="btn btn-sm btn-outline-warning" onclick='openEditCatModal(@json($cat))'>
                                    <i class="fa-solid fa-pen"></i>
                                </button>
                                <form action="{{ route('admin.categories.destroy', $cat->id) }}" method="POST" class="d-inline">
                                    @csrf @method('DELETE')
                                    <button type="button" class="btn btn-sm btn-outline-danger btn-del-cat" data-name="{{ $cat->name }}">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Kategori -->
<div class="modal fade" id="catModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form id="catForm" method="POST" class="modal-content border-0 shadow">
            @csrf
            <input type="hidden" name="_method" id="catMethod" value="POST">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="catModalTitle">Tambah Kategori</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Nama Kategori <span class="text-danger">*</span></label>
                    <input type="text" name="name" id="c_name" class="form-control" required maxlength="100" placeholder="Contoh: MANAJERIAL">
                </div>
                <div class="row g-2">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Warna</label>
                        <select name="color" id="c_color" class="form-select" required>
                            @foreach($colors as $clr)
                                <option value="{{ $clr }}">{{ ucfirst($clr) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Status</label>
                        <select name="aktif" id="c_aktif" class="form-select" required>
                            <option value="Y">Aktif</option>
                            <option value="N">Nonaktif</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary fw-semibold">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
const catModal = new bootstrap.Modal(document.getElementById('catModal'));

function openAddCatModal() {
    document.getElementById('catModalTitle').textContent = 'Tambah Kategori';
    document.getElementById('catForm').action = "{{ route('admin.categories.store') }}";
    document.getElementById('catMethod').value = 'POST';
    document.getElementById('c_name').value = '';
    document.getElementById('c_color').value = 'blue';
    document.getElementById('c_aktif').value = 'Y';
    catModal.show();
}

function openEditCatModal(c) {
    document.getElementById('catModalTitle').textContent = 'Edit Kategori';
    document.getElementById('catForm').action = "{{ url('admin/categories') }}/" + c.id;
    document.getElementById('catMethod').value = 'PUT';
    document.getElementById('c_name').value = c.name;
    document.getElementById('c_color').value = c.color;
    document.getElementById('c_aktif').value = c.aktif || 'Y';
    catModal.show();
}

document.querySelectorAll('.btn-del-cat').forEach(btn => {
    btn.addEventListener('click', function () {
        const form = this.closest('form');
        Swal.fire({
            title: 'Hapus Kategori?',
            text: `Yakin menghapus kategori "${this.dataset.name}"?`,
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
