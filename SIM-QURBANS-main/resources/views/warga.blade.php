@extends('layouts.app')

@section('title', 'Data Warga')

@section('content')
<div class="dashboard-wrapper">
    @include('partials.sidebar', ['activePage' => 'warga'])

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
                    <h1 class="topbar-title">Data Warga 👥</h1>
                    <p class="topbar-subtitle">Kelola data warga dengan mudah</p>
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
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                        Daftar Warga
                    </h2>
                    <p class="page-header-subtitle">Total: <strong>{{ $wargas->count() }}</strong> warga terdaftar</p>
                </div>
                <div style="display: flex; gap: 0.5rem;">
                    <button class="btn-add-hewan" id="btn-import-csv" onclick="openCsvModal()" style="background: linear-gradient(135deg, var(--info), #2563eb);">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" x2="12" y1="3" y2="15"/></svg>
                        <span>Upload CSV</span>
                    </button>
                    <button class="btn-add-hewan" id="btn-add-warga" onclick="openAddModal()">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" x2="12" y1="5" y2="19"/><line x1="5" x2="19" y1="12" y2="12"/></svg>
                        <span>Tambah Warga</span>
                    </button>
                </div>
            </div>

            {{-- Search Bar --}}
            <div class="search-bar-wrap">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                <input type="text" class="search-input" id="search-warga" placeholder="Cari warga berdasarkan nama, RT, RW..." oninput="searchTable(this.value)">
            </div>

            {{-- Table --}}
            @if($wargas->count() > 0)
            <div class="table-card">
                <div class="table-responsive">
                    <table class="data-table" id="warga-table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Nomor HP</th>
                                <th>RT/RW</th>
                                <th>Alamat</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($wargas as $index => $warga)
                            <tr class="table-row" data-search="{{ strtolower($warga->nama . ' ' . $warga->rt . ' ' . $warga->rw . ' ' . $warga->alamat) }}">
                                <td class="td-num">{{ $index + 1 }}</td>
                                <td>
                                    <div class="td-user">
                                        <div class="td-avatar">{{ strtoupper(substr($warga->nama, 0, 1)) }}</div>
                                        <span class="td-name">{{ $warga->nama }}</span>
                                    </div>
                                </td>
                                <td>{{ $warga->nomor_hp ?: '-' }}</td>
                                <td>
                                    @if($warga->rt || $warga->rw)
                                        <span class="td-badge">RT {{ $warga->rt ?? '-' }} / RW {{ $warga->rw ?? '-' }}</span>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="td-alamat">{{ $warga->alamat ?: '-' }}</td>
                                <td>
                                    <div class="td-actions">
                                        <button class="btn-action-edit" onclick="openEditModal({{ $warga->id }})" title="Edit">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                        </button>
                                        <form method="POST" action="{{ route('warga.destroy', $warga) }}" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus data warga ini?')">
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
                    <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                </div>
                <h3>Belum ada data warga</h3>
                <p>Mulai tambahkan data warga pertama Anda</p>
                <button class="btn-add-hewan" onclick="openAddModal()">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" x2="12" y1="5" y2="19"/><line x1="5" x2="19" y1="12" y2="12"/></svg>
                    <span>Tambah Warga Pertama</span>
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
            <h2 class="modal-title" id="form-modal-title">Tambah Data Warga</h2>
            <button class="modal-close-btn" onclick="closeFormModal()">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        </div>
        <form id="warga-form" method="POST">
            @csrf
            <input type="hidden" name="_method" id="form-method" value="POST">
            <div class="modal-body">
                <div class="form-grid">
                    <div class="form-group" style="grid-column: 1 / -1;">
                        <label class="form-label" for="input-nama">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                            Nama Lengkap <span class="required">*</span>
                        </label>
                        <input type="text" class="form-input" name="nama" id="input-nama" placeholder="Masukkan nama lengkap" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="input-nomor-hp">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                            Nomor HP
                        </label>
                        <input type="text" class="form-input" name="nomor_hp" id="input-nomor-hp" placeholder="Contoh: 08123456789">
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="input-rt">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                            RT
                        </label>
                        <input type="text" class="form-input" name="rt" id="input-rt" placeholder="Contoh: 01">
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="input-rw">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                            RW
                        </label>
                        <input type="text" class="form-input" name="rw" id="input-rw" placeholder="Contoh: 05">
                    </div>
                </div>
                <div class="form-group form-full">
                    <label class="form-label" for="input-alamat">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                        Alamat Lengkap
                    </label>
                    <textarea class="form-input form-textarea" name="alamat" id="input-alamat" rows="3" placeholder="Masukkan alamat lengkap..."></textarea>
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

{{-- CSV Upload Modal --}}
<div class="modal-overlay" id="csv-modal">
    <div class="modal-container modal-form">
        <div class="modal-header">
            <h2 class="modal-title">Upload Data CSV Warga</h2>
            <button class="modal-close-btn" onclick="closeCsvModal()">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        </div>
        <form id="csv-form" method="POST" action="{{ route('warga.import') }}" enctype="multipart/form-data">
            @csrf
            <div class="modal-body">
                <div class="alert-warning-flash" style="background: rgba(245, 158, 11, 0.1); border: 1px solid rgba(245, 158, 11, 0.2); color: #fcd34d; padding: 1rem; border-radius: var(--radius-md); margin-bottom: 1rem;">
                    <strong><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:inline; vertical-align:text-bottom; margin-right:4px;"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/><path d="M12 9v4"/><path d="M12 17h.01"/></svg>Peringatan!</strong>
                    <p style="margin-top: 0.5rem; font-size: 0.9rem;">Pastikan file CSV yang diupload memiliki urutan kolom (Header Opsional) yang tepat seperti berikut:</p>
                    <ol style="margin-top: 0.5rem; font-size: 0.85rem; padding-left: 1.5rem;">
                        <li><strong>Kolom 1:</strong> Nama Warga (Wajib)</li>
                        <li><strong>Kolom 2:</strong> Nomor HP</li>
                        <li><strong>Kolom 3:</strong> RT</li>
                        <li><strong>Kolom 4:</strong> RW</li>
                        <li><strong>Kolom 5:</strong> Alamat</li>
                    </ol>
                </div>
                
                <div class="form-group form-full">
                    <label class="form-label" for="csv_file">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="12" x2="12" y1="18" y2="12"/><line x1="9" x2="15" y1="15" y2="15"/></svg>
                        File CSV <span class="required">*</span>
                    </label>
                    <input type="file" class="form-input" name="csv_file" id="csv_file" accept=".csv, .txt" required style="padding: 0.5rem;">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-cancel" onclick="closeCsvModal()">Batal</button>
                <button type="submit" class="btn-submit" style="background: linear-gradient(135deg, var(--info), #2563eb);">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" x2="12" y1="3" y2="15"/></svg>
                    <span>Upload & Import</span>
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

    // Search
    function searchTable(query) {
        const q = query.toLowerCase();
        document.querySelectorAll('.table-row').forEach(row => {
            row.style.display = row.dataset.search.includes(q) ? '' : 'none';
        });
    }

    // Data for edit
    const wargaData = @json($wargas->keyBy('id'));

    function openAddModal() {
        document.getElementById('form-modal-title').textContent = 'Tambah Data Warga';
        document.getElementById('btn-submit-text').textContent = 'Simpan Data';
        document.getElementById('warga-form').action = "{{ route('warga.store') }}";
        document.getElementById('form-method').value = 'POST';
        document.getElementById('warga-form').reset();
        document.getElementById('form-modal').classList.add('modal-active');
        document.body.style.overflow = 'hidden';
    }

    function openEditModal(id) {
        const w = wargaData[id];
        if (!w) return;
        document.getElementById('form-modal-title').textContent = 'Edit Data Warga';
        document.getElementById('btn-submit-text').textContent = 'Perbarui Data';
        document.getElementById('warga-form').action = `/warga/${id}`;
        document.getElementById('form-method').value = 'PUT';
        document.getElementById('input-nama').value = w.nama;
        document.getElementById('input-nomor-hp').value = w.nomor_hp || '';
        document.getElementById('input-rt').value = w.rt || '';
        document.getElementById('input-rw').value = w.rw || '';
        document.getElementById('input-alamat').value = w.alamat || '';
        document.getElementById('form-modal').classList.add('modal-active');
        document.body.style.overflow = 'hidden';
    }

    function closeFormModal() {
        document.getElementById('form-modal').classList.remove('modal-active');
        document.body.style.overflow = '';
    }

    function openCsvModal() {
        document.getElementById('csv-form').reset();
        document.getElementById('csv-modal').classList.add('modal-active');
        document.body.style.overflow = 'hidden';
    }

    function closeCsvModal() {
        document.getElementById('csv-modal').classList.remove('modal-active');
        document.body.style.overflow = '';
    }

    document.getElementById('form-modal').addEventListener('click', function(e) {
        if (e.target === this) closeFormModal();
    });

    document.getElementById('csv-modal').addEventListener('click', function(e) {
        if (e.target === this) closeCsvModal();
    });

    setTimeout(() => { const f = document.getElementById('flash-success'); if (f) f.style.display = 'none'; }, 5000);
</script>
@endsection
