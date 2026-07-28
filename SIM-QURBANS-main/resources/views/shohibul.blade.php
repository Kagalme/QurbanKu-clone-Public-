@extends('layouts.app')

@section('title', 'Data Shohibul Qurban')

@section('content')
<div class="dashboard-wrapper">
    @include('partials.sidebar', ['activePage' => 'shohibul'])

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
                    <h1 class="topbar-title">Data Shohibul Qurban 🕌</h1>
                    <p class="topbar-subtitle">Kelola data peserta qurban</p>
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

            @if($errors->any())
            <div class="alert-error-flash" id="flash-error">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                <div>@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>
                <button onclick="this.parentElement.style.display='none'" class="flash-close">&times;</button>
            </div>
            @endif

            {{-- Page Header --}}
            <div class="page-header-bar">
                <div class="page-header-info">
                    <h2 class="page-header-title">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><line x1="19" x2="19" y1="8" y2="14"/><line x1="22" x2="16" y1="11" y2="11"/></svg>
                        Daftar Shohibul Qurban
                    </h2>
                    <p class="page-header-subtitle">Total: <strong>{{ $shohibuls->count() }}</strong> peserta terdaftar</p>
                </div>
                <button class="btn-add-hewan" id="btn-add-shohibul" onclick="openAddModal()">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" x2="12" y1="5" y2="19"/><line x1="5" x2="19" y1="12" y2="12"/></svg>
                    <span>Tambah Shohibul</span>
                </button>
            </div>

            {{-- Filter Chips --}}
            <div class="filter-bar" id="filter-bar">
                <button class="filter-chip active" onclick="filterShohibul('all', this)">
                    <span>Semua</span>
                    <span class="chip-count">{{ $shohibuls->count() }}</span>
                </button>
                <button class="filter-chip" onclick="filterShohibul('belum_bayar', this)">
                    <span>🔴 Belum Bayar</span>
                    <span class="chip-count">{{ $shohibuls->where('status_pembayaran', 'belum_bayar')->count() }}</span>
                </button>
                <button class="filter-chip" onclick="filterShohibul('dp', this)">
                    <span>🟡 DP</span>
                    <span class="chip-count">{{ $shohibuls->where('status_pembayaran', 'dp')->count() }}</span>
                </button>
                <button class="filter-chip" onclick="filterShohibul('lunas', this)">
                    <span>🟢 Lunas</span>
                    <span class="chip-count">{{ $shohibuls->where('status_pembayaran', 'lunas')->count() }}</span>
                </button>
            </div>

            {{-- Search Bar --}}
            <div class="search-bar-wrap">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                <input type="text" class="search-input" id="search-shohibul" placeholder="Cari shohibul berdasarkan nama, alamat..." oninput="searchTable(this.value)">
            </div>

            {{-- Table --}}
            @if($shohibuls->count() > 0)
            <div class="table-card">
                <div class="table-responsive">
                    <table class="data-table" id="shohibul-table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Nomor</th>
                                <th>Alamat</th>
                                <th>Status Pembayaran</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($shohibuls as $index => $shohibul)
                            <tr class="table-row" data-status="{{ $shohibul->status_pembayaran }}" data-search="{{ strtolower($shohibul->nama . ' ' . $shohibul->alamat) }}">
                                <td class="td-num">{{ $index + 1 }}</td>
                                <td>
                                    <div class="td-user">
                                        <div class="td-avatar td-avatar-shohibul">{{ strtoupper(substr($shohibul->nama, 0, 1)) }}</div>
                                        <span class="td-name">{{ $shohibul->nama }}</span>
                                    </div>
                                </td>
                                <td>{{ $shohibul->nomor ?: '-' }}</td>
                                <td class="td-alamat">{{ $shohibul->alamat ?: '-' }}</td>
                                <td>
                                    <span class="status-pill status-{{ $shohibul->status_pembayaran }}">
                                        @if($shohibul->status_pembayaran === 'belum_bayar')
                                            🔴 Belum Bayar
                                        @elseif($shohibul->status_pembayaran === 'dp')
                                            🟡 DP
                                        @else
                                            🟢 Lunas
                                        @endif
                                    </span>
                                </td>
                                <td>
                                    <div class="td-actions">
                                        <button class="btn-action-edit" onclick="openEditModal({{ $shohibul->id }})" title="Edit">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                        </button>
                                        <form method="POST" action="{{ route('shohibul.destroy', $shohibul) }}" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus data shohibul ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-action-delete" title="Hapus">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                                            </button>
                                        </form>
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
                    <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><line x1="19" x2="19" y1="8" y2="14"/><line x1="22" x2="16" y1="11" y2="11"/></svg>
                </div>
                <h3>Belum ada data shohibul</h3>
                <p>Mulai tambahkan data peserta qurban pertama</p>
                <button class="btn-add-hewan" onclick="openAddModal()">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" x2="12" y1="5" y2="19"/><line x1="5" x2="19" y1="12" y2="12"/></svg>
                    <span>Tambah Shohibul Pertama</span>
                </button>
            </div>
            @endif
        </div>
    </main>
</div>

{{-- Add/Edit Modal --}}
<div class="modal-overlay" id="form-modal">
    <div class="modal-container modal-form">
        <div class="modal-header">
            <h2 class="modal-title" id="form-modal-title">Tambah Data Shohibul</h2>
            <button class="modal-close-btn" onclick="closeFormModal()">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        </div>
        <form id="shohibul-form" method="POST">
            @csrf
            <input type="hidden" name="_method" id="form-method" value="POST">
            <div class="modal-body">
                <div class="form-grid">
                    <div class="form-group" style="grid-column: 1 / -1;">
                        <label class="form-label" for="input-nama">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                            Nama Shohibul <span class="required">*</span>
                        </label>
                        <input type="text" class="form-input" name="nama" id="input-nama" placeholder="Masukkan nama lengkap" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="input-nomor">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                            Nomor HP
                        </label>
                        <input type="text" class="form-input" name="nomor" id="input-nomor" placeholder="Contoh: 08123456789">
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="input-status">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                            Status Pembayaran <span class="required">*</span>
                        </label>
                        <select class="form-input" name="status_pembayaran" id="input-status" required>
                            <option value="belum_bayar">🔴 Belum Bayar</option>
                            <option value="dp">🟡 DP</option>
                            <option value="lunas">🟢 Lunas</option>
                        </select>
                    </div>
                </div>
                <div class="form-group form-full">
                    <label class="form-label" for="input-alamat">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                        Alamat
                    </label>
                    <textarea class="form-input form-textarea" name="alamat" id="input-alamat" rows="3" placeholder="Masukkan alamat..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-cancel" onclick="closeFormModal()">Batal</button>
                <button type="submit" class="btn-submit">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                    <span id="btn-submit-text">Simpan Data</span>
                </button>
            </div>
        </form>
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

    // Current filter state
    let currentFilter = 'all';
    let currentSearch = '';

    // Filter
    function filterShohibul(status, btn) {
        document.querySelectorAll('.filter-chip').forEach(c => c.classList.remove('active'));
        btn.classList.add('active');
        currentFilter = status;
        applyFilters();
    }

    // Search
    function searchTable(query) {
        currentSearch = query.toLowerCase();
        applyFilters();
    }

    // Combined filter + search
    function applyFilters() {
        document.querySelectorAll('.table-row').forEach(row => {
            const matchesFilter = currentFilter === 'all' || row.dataset.status === currentFilter;
            const matchesSearch = currentSearch === '' || row.dataset.search.includes(currentSearch);
            row.style.display = (matchesFilter && matchesSearch) ? '' : 'none';
        });
    }

    // Data for edit
    const shohibulData = @json($shohibuls->keyBy('id'));

    function openAddModal() {
        document.getElementById('form-modal-title').textContent = 'Tambah Data Shohibul';
        document.getElementById('btn-submit-text').textContent = 'Simpan Data';
        document.getElementById('shohibul-form').action = "{{ route('shohibul.store') }}";
        document.getElementById('form-method').value = 'POST';
        document.getElementById('shohibul-form').reset();
        document.getElementById('form-modal').classList.add('modal-active');
        document.body.style.overflow = 'hidden';
    }

    function openEditModal(id) {
        const s = shohibulData[id];
        if (!s) return;
        document.getElementById('form-modal-title').textContent = 'Edit Data Shohibul';
        document.getElementById('btn-submit-text').textContent = 'Perbarui Data';
        document.getElementById('shohibul-form').action = `/shohibul/${id}`;
        document.getElementById('form-method').value = 'PUT';
        document.getElementById('input-nama').value = s.nama;
        document.getElementById('input-nomor').value = s.nomor || '';
        document.getElementById('input-alamat').value = s.alamat || '';
        document.getElementById('input-status').value = s.status_pembayaran;
        document.getElementById('form-modal').classList.add('modal-active');
        document.body.style.overflow = 'hidden';
    }

    function closeFormModal() {
        document.getElementById('form-modal').classList.remove('modal-active');
        document.body.style.overflow = '';
    }

    document.getElementById('form-modal').addEventListener('click', function(e) {
        if (e.target === this) closeFormModal();
    });

    setTimeout(() => { const f = document.getElementById('flash-success'); if (f) f.style.display = 'none'; }, 5000);
</script>
@endsection
