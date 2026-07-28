@extends('layouts.app')

@section('title', 'Kelola Pengguna')

@section('content')
<div class="dashboard-wrapper">
    @include('partials.sidebar', ['activePage' => 'users'])

    {{-- Main Content --}}
    <main class="main-content">
        {{-- Top bar --}}
        <header class="topbar">
            <div class="topbar-left">
                <button class="hamburger" id="hamburger" onclick="toggleSidebar()" title="Toggle Sidebar">
                    <svg class="hamburger-icon-open" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="4" x2="20" y1="12" y2="12"/><line x1="4" x2="20" y1="6" y2="6"/><line x1="4" x2="20" y1="18" y2="18"/></svg>
                    <svg class="hamburger-icon-close" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="7" height="9" x="3" y="3" rx="1"/><rect width="7" height="5" x="14" y="3" rx="1"/><rect width="7" height="9" x="14" y="12" rx="1"/><rect width="7" height="5" x="3" y="16" rx="1"/></svg>
                </button>
                <div class="topbar-greeting">
                    <h1 class="topbar-title">Kelola Pengguna 👤</h1>
                    <p class="topbar-subtitle">Kelola akun pengguna dan petugas RW</p>
                </div>
            </div>
            <div class="topbar-right">
                <div class="topbar-datetime" id="topbar-datetime">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                    <span id="current-datetime"></span>
                </div>
            </div>
        </header>

        {{-- Page Content --}}
        <div class="dashboard-content">
            {{-- Flash Messages --}}
            @if(session('success'))
            <div class="alert-success-flash" id="flash-success">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                <span>{{ session('success') }}</span>
                <button onclick="this.parentElement.style.display='none'" class="flash-close">&times;</button>
            </div>
            @endif

            @if(session('error'))
            <div class="alert-error-flash" id="flash-error">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                <span>{{ session('error') }}</span>
                <button onclick="this.parentElement.style.display='none'" class="flash-close">&times;</button>
            </div>
            @endif

            @if($errors->any())
            <div class="alert-error-flash" id="flash-error-validation">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                <div>@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>
                <button onclick="this.parentElement.style.display='none'" class="flash-close">&times;</button>
            </div>
            @endif

            {{-- Page Header --}}
            <div class="page-header-bar">
                <div class="page-header-info">
                    <h2 class="page-header-title">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                        Daftar Pengguna
                    </h2>
                    <p class="page-header-subtitle">Total: <strong>{{ $users->count() }}</strong> pengguna terdaftar</p>
                </div>
                <button class="btn-add-hewan" id="btn-add-user" onclick="openAddUserModal()">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" x2="12" y1="5" y2="19"/><line x1="5" x2="19" y1="12" y2="12"/></svg>
                    <span>Tambah Pengguna</span>
                </button>
            </div>

            {{-- Table --}}
            @if($users->count() > 0)
            <div class="table-card">
                <div class="table-responsive">
                    <table class="data-table" id="users-table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>RW</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($users as $index => $u)
                            <tr class="table-row">
                                <td class="td-num">{{ $index + 1 }}</td>
                                <td>
                                    <div class="td-user td-user-clickable" onclick="openUserDetail({{ $u->id }})" title="Lihat informasi akun">
                                        <div class="td-avatar td-avatar-{{ $u->role }}">{{ strtoupper(substr($u->name, 0, 1)) }}</div>
                                        <div class="td-user-info">
                                            <span class="td-name">{{ $u->name }}</span>
                                            @if($u->id === $user->id)
                                                <span class="td-you-badge">Anda</span>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="td-email">{{ $u->email }}</td>
                                <td>
                                    <span class="role-badge role-badge-{{ $u->role }}">
                                        @if($u->role === 'admin')
                                            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/><path d="M12 9v4"/><path d="M12 17h.01"/></svg>
                                        @elseif($u->role === 'panitia')
                                            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
                                        @else
                                            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                                        @endif
                                        {{ ucfirst($u->role) }}
                                    </span>
                                </td>
                                <td>
                                    @if($u->role === 'petugas' && $u->rw)
                                        <span class="td-badge">RW {{ $u->rw }}</span>
                                    @else
                                        <span class="text-muted-small">-</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="td-actions">
                                        <button class="btn-action-edit" onclick="openEditUserModal({{ $u->id }})" title="Edit">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                        </button>
                                        @if($u->id !== $user->id)
                                        <form method="POST" action="{{ route('users.destroy', $u) }}" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus pengguna {{ $u->name }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-action-delete" title="Hapus">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                                            </button>
                                        </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            @else
            <div class="empty-state">
                <div class="empty-state-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                </div>
                <h3>Belum ada pengguna</h3>
                <p>Mulai tambahkan pengguna pertama</p>
            </div>
            @endif
        </div>
    </main>
</div>

{{-- Add/Edit Modal --}}
<div class="modal-overlay" id="user-form-modal">
    <div class="modal-container modal-form">
        <div class="modal-header">
            <h2 class="modal-title" id="user-form-modal-title">Tambah Pengguna</h2>
            <button class="modal-close-btn" onclick="closeUserFormModal()">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        </div>
        <form id="user-form" method="POST">
            @csrf
            <input type="hidden" name="_method" id="user-form-method" value="POST">
            <div class="modal-body">
                <div class="form-grid">
                    <div class="form-group" style="grid-column: 1 / -1;">
                        <label class="form-label" for="user-input-name">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                            Nama Lengkap <span class="required">*</span>
                        </label>
                        <input type="text" class="form-input" name="name" id="user-input-name" placeholder="Masukkan nama lengkap" required>
                    </div>
                    <div class="form-group" style="grid-column: 1 / -1;">
                        <label class="form-label" for="user-input-email">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
                            Email <span class="required">*</span>
                        </label>
                        <input type="email" class="form-input" name="email" id="user-input-email" placeholder="contoh@email.com" required>
                    </div>
                    <div class="form-group" style="grid-column: 1 / -1;">
                        <label class="form-label" for="user-input-password">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="11" x="3" y="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                            Password <span class="required" id="password-required">*</span>
                        </label>
                        <input type="password" class="form-input" name="password" id="user-input-password" placeholder="Minimal 6 karakter">
                        <small class="form-hint" id="password-hint" style="display:none;">Kosongkan jika tidak ingin mengubah password</small>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="user-input-role">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10"/></svg>
                            Role <span class="required">*</span>
                        </label>
                        <select class="form-input" name="role" id="user-input-role" required onchange="toggleRwField()">
                            <option value="admin">Admin</option>
                            <option value="panitia">Panitia</option>
                            <option value="petugas">Petugas</option>
                        </select>
                    </div>
                    <div class="form-group" id="rw-field-group" style="display:none;">
                        <label class="form-label" for="user-input-rw">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                            RW <span class="required">*</span>
                        </label>
                        <select class="form-input" name="rw" id="user-input-rw">
                            <option value="">Pilih RW</option>
                            <option value="01">RW 01</option>
                            <option value="02">RW 02</option>
                            <option value="03">RW 03</option>
                            <option value="04">RW 04</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-cancel" onclick="closeUserFormModal()">Batal</button>
                <button type="submit" class="btn-submit">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                    <span id="user-btn-submit-text">Simpan Data</span>
                </button>
            </div>
        </form>
    </div>
</div>

{{-- User Detail Modal --}}
<div class="modal-overlay" id="user-detail-modal">
    <div class="modal-container modal-form modal-compact">
        <div class="modal-close" onclick="closeUserDetail()">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </div>
        <div class="modal-body" style="padding-top: 1.5rem;">
            <div style="text-align:center; margin-bottom:1.25rem;">
                <div class="user-detail-avatar" id="user-detail-avatar">A</div>
                <h3 class="user-detail-name" id="user-detail-name">Nama</h3>
                <span class="user-detail-role" id="user-detail-role">Role</span>
            </div>
            <div class="info-list">
                <div class="info-item">
                    <span class="info-label">Email</span>
                    <span class="info-value" id="user-detail-email">-</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Role</span>
                    <span class="info-value" id="user-detail-role-text">-</span>
                </div>
                <div class="info-item" id="user-detail-rw-row" style="display:none;">
                    <span class="info-label">RW</span>
                    <span class="info-value" id="user-detail-rw">-</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Status</span>
                    <span class="info-value">
                        <span class="status-badge status-active">
                            <span class="status-dot"></span>
                            Aktif
                        </span>
                    </span>
                </div>
                <div class="info-item">
                    <span class="info-label">Terdaftar Sejak</span>
                    <span class="info-value" id="user-detail-created">-</span>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // DateTime
    function updateDateTime() {
        const now = new Date();
        const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric', hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: false };
        document.getElementById('current-datetime').textContent = now.toLocaleDateString('id-ID', options);
    }
    updateDateTime();
    setInterval(updateDateTime, 1000);

    // User data for edit
    const userData = @json($users->keyBy('id'));

    function toggleRwField() {
        const role = document.getElementById('user-input-role').value;
        const rwGroup = document.getElementById('rw-field-group');
        if (role === 'petugas') {
            rwGroup.style.display = '';
        } else {
            rwGroup.style.display = 'none';
            document.getElementById('user-input-rw').value = '';
        }
    }

    function openAddUserModal() {
        document.getElementById('user-form-modal-title').textContent = 'Tambah Pengguna';
        document.getElementById('user-btn-submit-text').textContent = 'Simpan Data';
        document.getElementById('user-form').action = "{{ route('users.store') }}";
        document.getElementById('user-form-method').value = 'POST';
        document.getElementById('user-form').reset();
        document.getElementById('user-input-password').required = true;
        document.getElementById('password-required').style.display = '';
        document.getElementById('password-hint').style.display = 'none';
        document.getElementById('rw-field-group').style.display = 'none';
        document.getElementById('user-form-modal').classList.add('modal-active');
        document.body.style.overflow = 'hidden';
    }

    function openEditUserModal(id) {
        const u = userData[id];
        if (!u) return;
        document.getElementById('user-form-modal-title').textContent = 'Edit Pengguna: ' + u.name;
        document.getElementById('user-btn-submit-text').textContent = 'Perbarui Data';
        document.getElementById('user-form').action = `/users/${id}`;
        document.getElementById('user-form-method').value = 'PUT';
        document.getElementById('user-input-name').value = u.name;
        document.getElementById('user-input-email').value = u.email;
        document.getElementById('user-input-password').value = '';
        document.getElementById('user-input-password').required = false;
        document.getElementById('password-required').style.display = 'none';
        document.getElementById('password-hint').style.display = 'block';
        document.getElementById('user-input-role').value = u.role;
        document.getElementById('user-input-rw').value = u.rw || '';
        toggleRwField();
        document.getElementById('user-form-modal').classList.add('modal-active');
        document.body.style.overflow = 'hidden';
    }

    function closeUserFormModal() {
        document.getElementById('user-form-modal').classList.remove('modal-active');
        document.body.style.overflow = '';
    }

    document.getElementById('user-form-modal').addEventListener('click', function(e) {
        if (e.target === this) closeUserFormModal();
    });

    // User Detail Modal
    function openUserDetail(id) {
        const u = userData[id];
        if (!u) return;

        document.getElementById('user-detail-avatar').textContent = u.name.charAt(0).toUpperCase();
        document.getElementById('user-detail-avatar').className = 'user-detail-avatar user-detail-avatar-' + u.role;
        document.getElementById('user-detail-name').textContent = u.name;

        const roleBadge = document.getElementById('user-detail-role');
        roleBadge.textContent = u.role.charAt(0).toUpperCase() + u.role.slice(1);
        roleBadge.className = 'user-detail-role role-badge-' + u.role;

        document.getElementById('user-detail-email').textContent = u.email;
        document.getElementById('user-detail-role-text').textContent = u.role.charAt(0).toUpperCase() + u.role.slice(1);

        const rwRow = document.getElementById('user-detail-rw-row');
        if (u.role === 'petugas' && u.rw) {
            rwRow.style.display = '';
            document.getElementById('user-detail-rw').textContent = 'RW ' + u.rw;
        } else {
            rwRow.style.display = 'none';
        }

        const created = u.created_at ? new Date(u.created_at) : null;
        document.getElementById('user-detail-created').textContent = created
            ? created.toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric', hour: '2-digit', minute: '2-digit' })
            : '-';

        document.getElementById('user-detail-modal').classList.add('modal-active');
        document.body.style.overflow = 'hidden';
    }

    function closeUserDetail() {
        document.getElementById('user-detail-modal').classList.remove('modal-active');
        document.body.style.overflow = '';
    }

    document.getElementById('user-detail-modal').addEventListener('click', function(e) {
        if (e.target === this) closeUserDetail();
    });

    // Auto-hide flash
    setTimeout(() => { const f = document.getElementById('flash-success'); if (f) f.style.display = 'none'; }, 5000);
    setTimeout(() => { const f = document.getElementById('flash-error'); if (f) f.style.display = 'none'; }, 5000);
</script>
@endsection
