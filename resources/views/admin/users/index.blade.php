@extends('layouts.app')

@section('title', 'Manajemen User')

@section('content')
<div class="cat-page-header">
    <div class="cat-page-title-wrap">
        <div class="cat-page-icon"><i class="fa-solid fa-users-gear"></i></div>
        <div>
            <h1 class="cat-page-title">Manajemen User &amp; Peserta</h1>
            <p class="cat-page-subtitle">Kelola akun peserta ujian, administrator, dan tim IT</p>
        </div>
    </div>
    <button class="btn btn-primary btn-sm px-3 fw-semibold" onclick="openAddUserModal()">
        <i class="fa-solid fa-user-plus me-1"></i> Tambah User
    </button>
</div>

@if($errors->any())
    <div class="alert alert-danger small">
        <ul class="mb-0">
            @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="cat-panel">
    <div class="cat-panel-header">
        <h2 class="cat-panel-title"><i class="fa-solid fa-users"></i> Daftar User ({{ $users->count() }})</h2>
        <form method="GET" class="d-flex gap-2 flex-wrap">
            <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="Cari nama / username / email..." style="width:220px;">
            <select name="role" class="form-select form-select-sm" style="width:140px;">
                <option value="">Semua Role</option>
                <option value="Peserta" @selected(request('role') === 'Peserta')>Peserta</option>
                <option value="Admin" @selected(request('role') === 'Admin')>Admin</option>
                <option value="IT" @selected(request('role') === 'IT')>IT</option>
            </select>
            <button type="submit" class="btn btn-sm btn-outline-primary"><i class="fa-solid fa-filter me-1"></i>Filter</button>
            @if(request()->hasAny(['search', 'role']))
                <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-light border">Reset</a>
            @endif
        </form>
    </div>
    <div class="cat-panel-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 small">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">Nama Lengkap</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th class="text-center">Role</th>
                        <th class="text-center">Ujian Selesai</th>
                        <th class="text-center">Status</th>
                        <th class="pe-3 text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $u)
                        <tr>
                            <td class="ps-3 fw-bold">{{ $u->fullname }}</td>
                            <td><code>{{ $u->username }}</code></td>
                            <td>{{ $u->email }}</td>
                            <td class="text-center">
                                @php($rBadge = match(strtolower($u->role)) { 'admin' => 'badge-soft-purple', 'it' => 'badge-soft-cyan', default => 'badge-soft-blue' })
                                <span class="badge {{ $rBadge }} rounded-pill px-2">{{ $u->role }}</span>
                            </td>
                            <td class="text-center fw-semibold">{{ $u->finished_exams_count }}</td>
                            <td class="text-center">
                                @if($u->aktif === 'Y')
                                    <span class="badge badge-soft-green rounded-pill px-2">Aktif</span>
                                @else
                                    <span class="badge badge-soft-red rounded-pill px-2">Nonaktif</span>
                                @endif
                            </td>
                            <td class="pe-3 text-end">
                                <button type="button" class="btn btn-sm btn-outline-warning" onclick='openEditUserModal(@json($u))'>
                                    <i class="fa-solid fa-pen"></i>
                                </button>
                                @if($u->id !== auth()->id())
                                    <form action="{{ route('admin.users.destroy', $u->id) }}" method="POST" class="d-inline">
                                        @csrf @method('DELETE')
                                        <button type="button" class="btn btn-sm btn-outline-danger btn-del-user" data-name="{{ $u->fullname }}">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal User -->
<div class="modal fade" id="userModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form id="userForm" method="POST" class="modal-content border-0 shadow">
            @csrf
            <input type="hidden" name="_method" id="userMethod" value="POST">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="userModalTitle">Tambah User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text" name="fullname" id="u_fullname" class="form-control" required maxlength="120">
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Username <span class="text-danger">*</span></label>
                        <input type="text" name="username" id="u_username" class="form-control" required maxlength="50">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Email <span class="text-danger">*</span></label>
                        <input type="email" name="email" id="u_email" class="form-control" required maxlength="120">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Kata Sandi <span id="pwdHint" class="text-muted fw-normal">(minimal 6 karakter)</span></label>
                    <input type="password" name="password" id="u_password" class="form-control" minlength="6">
                </div>
                <div class="row g-2">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Role</label>
                        <select name="role" id="u_role" class="form-select" required>
                            <option value="Peserta">Peserta</option>
                            <option value="Admin">Admin</option>
                            <option value="IT">IT</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Status</label>
                        <select name="aktif" id="u_aktif" class="form-select" required>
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
const userModal = new bootstrap.Modal(document.getElementById('userModal'));

function openAddUserModal() {
    document.getElementById('userModalTitle').textContent = 'Tambah User Baru';
    document.getElementById('userForm').action = "{{ route('admin.users.store') }}";
    document.getElementById('userMethod').value = 'POST';
    document.getElementById('u_fullname').value = '';
    document.getElementById('u_username').value = '';
    document.getElementById('u_email').value = '';
    document.getElementById('u_password').value = '';
    document.getElementById('u_password').required = true;
    document.getElementById('pwdHint').textContent = '(wajib, minimal 6 karakter)';
    document.getElementById('u_role').value = 'Peserta';
    document.getElementById('u_aktif').value = 'Y';
    userModal.show();
}

function openEditUserModal(u) {
    document.getElementById('userModalTitle').textContent = 'Edit User';
    document.getElementById('userForm').action = "{{ url('admin/users') }}/" + u.id;
    document.getElementById('userMethod').value = 'PUT';
    document.getElementById('u_fullname').value = u.fullname;
    document.getElementById('u_username').value = u.username;
    document.getElementById('u_email').value = u.email;
    document.getElementById('u_password').value = '';
    document.getElementById('u_password').required = false;
    document.getElementById('pwdHint').textContent = '(kosongkan jika tidak ingin mengubah)';
    document.getElementById('u_role').value = u.role;
    document.getElementById('u_aktif').value = u.aktif || 'Y';
    userModal.show();
}

document.querySelectorAll('.btn-del-user').forEach(btn => {
    btn.addEventListener('click', function () {
        const form = this.closest('form');
        Swal.fire({
            title: 'Hapus User?',
            text: `Yakin menghapus akun "${this.dataset.name}"?`,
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
