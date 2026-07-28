@extends('layouts.app')

@section('title', 'Data Hewan Qurban')

@section('content')
<div class="dashboard-wrapper">
    @include('partials.sidebar', ['activePage' => 'hewan-qurban'])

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
                    <h1 class="topbar-title">Data Hewan Qurban 🐄</h1>
                    <p class="topbar-subtitle">Kelola data hewan qurban dengan mudah</p>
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
            {{-- Flash Message --}}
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
                <div>
                    @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                    @endforeach
                </div>
                <button onclick="this.parentElement.style.display='none'" class="flash-close">&times;</button>
            </div>
            @endif

            {{-- Page Header with Add Button --}}
            <div class="page-header-bar">
                <div class="page-header-info">
                    <h2 class="page-header-title">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10 2v7.31"/><path d="M14 9.3V1.99"/><path d="M8.5 2h7"/><path d="M14 9.3a6.5 6.5 0 1 1-4 0"/><path d="M5.58 16.5h12.85"/></svg>
                        Daftar Hewan Qurban
                    </h2>
                    <p class="page-header-subtitle">Total: <strong>{{ $hewanQurbans->count() }}</strong> hewan terdaftar</p>
                </div>
                <button class="btn-add-hewan" id="btn-add-hewan" onclick="openAddModal()">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" x2="12" y1="5" y2="19"/><line x1="5" x2="19" y1="12" y2="12"/></svg>
                    <span>Tambah Hewan</span>
                </button>
            </div>

            {{-- Filter Bar --}}
            <div class="filter-bar" id="filter-bar">
                <button class="filter-chip active" data-filter="all" onclick="filterHewan('all', this)">
                    <span>Semua</span>
                    <span class="chip-count">{{ $hewanQurbans->count() }}</span>
                </button>
                <button class="filter-chip" data-filter="sapi" onclick="filterHewan('sapi', this)">
                    <span>🐄 Sapi</span>
                    <span class="chip-count">{{ $hewanQurbans->where('jenis', 'sapi')->count() }}</span>
                </button>
                <button class="filter-chip" data-filter="kambing" onclick="filterHewan('kambing', this)">
                    <span>🐐 Kambing</span>
                    <span class="chip-count">{{ $hewanQurbans->where('jenis', 'kambing')->count() }}</span>
                </button>
                <button class="filter-chip" data-filter="domba" onclick="filterHewan('domba', this)">
                    <span>🐑 Domba</span>
                    <span class="chip-count">{{ $hewanQurbans->where('jenis', 'domba')->count() }}</span>
                </button>
                <button class="filter-chip" data-filter="kerbau" onclick="filterHewan('kerbau', this)">
                    <span>🐃 Kerbau</span>
                    <span class="chip-count">{{ $hewanQurbans->where('jenis', 'kerbau')->count() }}</span>
                </button>
            </div>

            {{-- Hewan Cards Grid --}}
            @if($hewanQurbans->count() > 0)
            <div class="hewan-grid" id="hewan-grid">
                @foreach($hewanQurbans as $hewan)
                <div class="hewan-card" data-jenis="{{ $hewan->jenis }}" onclick="openDetailModal({{ $hewan->id }})">
                    <div class="hewan-card-image">
                        @if($hewan->gambar && file_exists(public_path('img/hewan/' . $hewan->gambar)))
                            <img src="{{ asset('img/hewan/' . $hewan->gambar) }}" alt="{{ $hewan->nama }}" loading="lazy">
                        @else
                            <div class="hewan-card-placeholder">
                                @if($hewan->jenis === 'sapi')
                                    <span class="placeholder-emoji">🐄</span>
                                @elseif($hewan->jenis === 'kambing')
                                    <span class="placeholder-emoji">🐐</span>
                                @elseif($hewan->jenis === 'domba')
                                    <span class="placeholder-emoji">🐑</span>
                                @else
                                    <span class="placeholder-emoji">🐃</span>
                                @endif
                                <span class="placeholder-text">Belum ada foto</span>
                            </div>
                        @endif
                        <div class="hewan-card-badge badge-{{ $hewan->status }}">
                            {{ ucfirst($hewan->status) }}
                        </div>
                        <div class="hewan-card-type">
                            {{ ucfirst($hewan->jenis) }}
                        </div>
                    </div>
                    <div class="hewan-card-body">
                        <h3 class="hewan-card-name">{{ $hewan->nama }}</h3>
                        <div class="hewan-card-details">
                            <div class="hewan-detail-item">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                                <span class="detail-price">{{ $hewan->harga_formatted }}</span>
                            </div>
                            <div class="hewan-detail-item">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.24 12.24a6 6 0 0 0-8.49-8.49L5 10.5V19h8.5z"/></svg>
                                <span>{{ $hewan->berat_formatted }}</span>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <div class="empty-state">
                <div class="empty-state-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round"><path d="M10 2v7.31"/><path d="M14 9.3V1.99"/><path d="M8.5 2h7"/><path d="M14 9.3a6.5 6.5 0 1 1-4 0"/><path d="M5.58 16.5h12.85"/></svg>
                </div>
                <h3>Belum ada data hewan qurban</h3>
                <p>Mulai tambahkan data hewan qurban pertama Anda</p>
                <button class="btn-add-hewan" onclick="openAddModal()">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" x2="12" y1="5" y2="19"/><line x1="5" x2="19" y1="12" y2="12"/></svg>
                    <span>Tambah Hewan Pertama</span>
                </button>
            </div>
            @endif
        </div>
    </main>
</div>

{{-- Detail Modal --}}
<div class="modal-overlay" id="detail-modal">
    <div class="modal-container modal-detail">
        <div class="modal-close" onclick="closeDetailModal()">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </div>
        <div class="modal-detail-content" id="modal-detail-content">
            {{-- Content will be injected by JS --}}
        </div>
    </div>
</div>

{{-- Add/Edit Modal --}}
<div class="modal-overlay" id="form-modal">
    <div class="modal-container modal-form">
        <div class="modal-header">
            <h2 class="modal-title" id="form-modal-title">Tambah Hewan Qurban</h2>
            <button class="modal-close-btn" onclick="closeFormModal()">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        </div>
        <form id="hewan-form" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="_method" id="form-method" value="POST">
            <div class="modal-body">
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label" for="input-jenis">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10 2v7.31"/><path d="M14 9.3V1.99"/><path d="M8.5 2h7"/><path d="M14 9.3a6.5 6.5 0 1 1-4 0"/><path d="M5.58 16.5h12.85"/></svg>
                            Jenis Hewan <span class="required">*</span>
                        </label>
                        <select class="form-input" name="jenis" id="input-jenis" required>
                            <option value="">Pilih Jenis</option>
                            <option value="sapi">🐄 Sapi</option>
                            <option value="kambing">🐐 Kambing</option>
                            <option value="domba">🐑 Domba</option>
                            <option value="kerbau">🐃 Kerbau</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="input-nama">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                            Nama / Kode <span class="required">*</span>
                        </label>
                        <input type="text" class="form-input" name="nama" id="input-nama" placeholder="Contoh: Sapi-001" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="input-berat">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.24 12.24a6 6 0 0 0-8.49-8.49L5 10.5V19h8.5z"/></svg>
                            Berat (kg) <span class="required">*</span>
                        </label>
                        <input type="number" step="0.1" class="form-input" name="berat" id="input-berat" placeholder="Contoh: 250.5" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="input-harga">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                            Harga (Rp) <span class="required">*</span>
                        </label>
                        <input type="number" class="form-input" name="harga" id="input-harga" placeholder="Contoh: 15000000" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="input-warna">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/></svg>
                            Warna
                        </label>
                        <input type="text" class="form-input" name="warna" id="input-warna" placeholder="Contoh: Coklat">
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="input-usia">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                            Usia
                        </label>
                        <input type="text" class="form-input" name="usia" id="input-usia" placeholder="Contoh: 2 Tahun">
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="input-kesehatan">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 12h-4l-3 9L9 3l-3 9H2"/></svg>
                            Kesehatan <span class="required">*</span>
                        </label>
                        <select class="form-input" name="kesehatan" id="input-kesehatan" required>
                            <option value="sehat">✅ Sehat</option>
                            <option value="sakit">❌ Sakit</option>
                            <option value="dalam_perawatan">🏥 Dalam Perawatan</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="input-status">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                            Status <span class="required">*</span>
                        </label>
                        <select class="form-input" name="status" id="input-status" required>
                            <option value="tersedia">🟢 Tersedia</option>
                            <option value="terjual">🔵 Terjual</option>
                            <option value="disembelih">🔴 Disembelih</option>
                        </select>
                    </div>
                </div>
                <div class="form-group form-full">
                    <label class="form-label" for="input-keterangan">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="17" x2="7" y1="10" y2="10"/><line x1="21" x2="3" y1="6" y2="6"/><line x1="21" x2="3" y1="14" y2="14"/><line x1="17" x2="7" y1="18" y2="18"/></svg>
                        Keterangan
                    </label>
                    <textarea class="form-input form-textarea" name="keterangan" id="input-keterangan" rows="3" placeholder="Keterangan tambahan tentang hewan qurban..."></textarea>
                </div>
                <div class="form-group form-full">
                    <label class="form-label" for="input-gambar">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="3" rx="2" ry="2"/><circle cx="9" cy="9" r="2"/><path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21"/></svg>
                        Foto Hewan
                    </label>
                    <div class="file-upload-area" id="file-upload-area" onclick="document.getElementById('input-gambar').click()">
                        <div class="file-upload-content" id="file-upload-content">
                            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" x2="12" y1="3" y2="15"/></svg>
                            <span>Klik untuk upload foto</span>
                            <small>Format: JPG, PNG, WEBP (Max: 2MB)</small>
                        </div>
                        <img id="image-preview" class="image-preview" style="display:none;" alt="Preview">
                    </div>
                    <input type="file" name="gambar" id="input-gambar" accept="image/jpeg,image/png,image/jpg,image/webp" style="display:none;" onchange="previewImage(this)">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-cancel" onclick="closeFormModal()">Batal</button>
                <button type="submit" class="btn-submit" id="btn-submit-form">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                    <span id="btn-submit-text">Simpan Data</span>
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    // ==========================================
    // DateTime
    // ==========================================
    function updateDateTime() {
        const now = new Date();
        const options = {
            weekday: 'long', year: 'numeric', month: 'long', day: 'numeric',
            hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: false
        };
        document.getElementById('current-datetime').textContent = now.toLocaleDateString('id-ID', options);
    }
    updateDateTime();
    setInterval(updateDateTime, 1000);

    // ==========================================
    // Filter Hewan
    // ==========================================
    function filterHewan(jenis, btn) {
        document.querySelectorAll('.filter-chip').forEach(c => c.classList.remove('active'));
        btn.classList.add('active');

        document.querySelectorAll('.hewan-card').forEach(card => {
            if (jenis === 'all' || card.dataset.jenis === jenis) {
                card.style.display = '';
                card.style.animation = 'cardFadeIn 0.3s ease-out';
            } else {
                card.style.display = 'none';
            }
        });
    }

    // ==========================================
    // Hewan Data (for detail modal)
    // ==========================================
    const hewanData = @json($hewanQurbans->keyBy('id'));

    // ==========================================
    // Detail Modal
    // ==========================================
    function openDetailModal(id) {
        const hewan = hewanData[id];
        if (!hewan) return;

        const statusColors = { tersedia: '#22c55e', terjual: '#3b82f6', disembelih: '#ef4444' };
        const kesehatanLabels = { sehat: '✅ Sehat', sakit: '❌ Sakit', dalam_perawatan: '🏥 Dalam Perawatan' };
        const jenisEmoji = { sapi: '🐄', kambing: '🐐', domba: '🐑', kerbau: '🐃' };

        let imageSrc = '';
        if (hewan.gambar) {
            imageSrc = `<img src="/img/hewan/${hewan.gambar}" alt="${hewan.nama}" class="detail-image" onerror="this.parentElement.innerHTML='<div class=\\'detail-placeholder\\'><span class=\\'placeholder-emoji\\'>${jenisEmoji[hewan.jenis] || '🐄'}</span></div>'">`;
        } else {
            imageSrc = `<div class="detail-placeholder"><span class="placeholder-emoji">${jenisEmoji[hewan.jenis] || '🐄'}</span></div>`;
        }

        const formatHarga = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(hewan.harga);
        const formatBerat = parseFloat(hewan.berat).toLocaleString('id-ID', { minimumFractionDigits: 1 }) + ' kg';

        const content = `
            <div class="detail-image-wrap">${imageSrc}</div>
            <div class="detail-info">
                <div class="detail-header">
                    <div>
                        <span class="detail-type-badge">${jenisEmoji[hewan.jenis] || ''} ${hewan.jenis.charAt(0).toUpperCase() + hewan.jenis.slice(1)}</span>
                        <h2 class="detail-name">${hewan.nama}</h2>
                    </div>
                    <span class="detail-status badge-${hewan.status}">${hewan.status.charAt(0).toUpperCase() + hewan.status.slice(1)}</span>
                </div>
                <div class="detail-price-row">
                    <span class="detail-price-value">${formatHarga}</span>
                </div>
                <div class="detail-specs">
                    <div class="detail-spec">
                        <span class="spec-label">Berat</span>
                        <span class="spec-value">${formatBerat}</span>
                    </div>
                    <div class="detail-spec">
                        <span class="spec-label">Warna</span>
                        <span class="spec-value">${hewan.warna || '-'}</span>
                    </div>
                    <div class="detail-spec">
                        <span class="spec-label">Usia</span>
                        <span class="spec-value">${hewan.usia || '-'}</span>
                    </div>
                    <div class="detail-spec">
                        <span class="spec-label">Kesehatan</span>
                        <span class="spec-value">${kesehatanLabels[hewan.kesehatan] || hewan.kesehatan}</span>
                    </div>
                </div>
                ${hewan.keterangan ? `<div class="detail-keterangan"><strong>Keterangan:</strong><p>${hewan.keterangan}</p></div>` : ''}
                <div class="detail-actions">
                    <button class="btn-edit-detail" onclick="openEditModal(${hewan.id}); closeDetailModal();">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                        Edit
                    </button>
                    <form method="POST" action="/hewan-qurban/${hewan.id}" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus data hewan ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-delete-detail">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                            Hapus
                        </button>
                    </form>
                </div>
            </div>
        `;

        document.getElementById('modal-detail-content').innerHTML = content;
        document.getElementById('detail-modal').classList.add('modal-active');
        document.body.style.overflow = 'hidden';
    }

    function closeDetailModal() {
        document.getElementById('detail-modal').classList.remove('modal-active');
        document.body.style.overflow = '';
    }

    // ==========================================
    // Add Modal
    // ==========================================
    function openAddModal() {
        document.getElementById('form-modal-title').textContent = 'Tambah Hewan Qurban';
        document.getElementById('btn-submit-text').textContent = 'Simpan Data';
        document.getElementById('hewan-form').action = "{{ route('hewan-qurban.store') }}";
        document.getElementById('form-method').value = 'POST';
        document.getElementById('hewan-form').reset();
        resetImagePreview();
        document.getElementById('form-modal').classList.add('modal-active');
        document.body.style.overflow = 'hidden';
    }

    // ==========================================
    // Edit Modal
    // ==========================================
    function openEditModal(id) {
        const hewan = hewanData[id];
        if (!hewan) return;

        document.getElementById('form-modal-title').textContent = 'Edit Hewan Qurban';
        document.getElementById('btn-submit-text').textContent = 'Perbarui Data';
        document.getElementById('hewan-form').action = `/hewan-qurban/${id}`;
        document.getElementById('form-method').value = 'PUT';

        document.getElementById('input-jenis').value = hewan.jenis;
        document.getElementById('input-nama').value = hewan.nama;
        document.getElementById('input-berat').value = hewan.berat;
        document.getElementById('input-harga').value = hewan.harga;
        document.getElementById('input-warna').value = hewan.warna || '';
        document.getElementById('input-usia').value = hewan.usia || '';
        document.getElementById('input-kesehatan').value = hewan.kesehatan;
        document.getElementById('input-status').value = hewan.status;
        document.getElementById('input-keterangan').value = hewan.keterangan || '';

        if (hewan.gambar) {
            const preview = document.getElementById('image-preview');
            preview.src = `/img/hewan/${hewan.gambar}`;
            preview.style.display = 'block';
            document.getElementById('file-upload-content').style.display = 'none';
        } else {
            resetImagePreview();
        }

        document.getElementById('form-modal').classList.add('modal-active');
        document.body.style.overflow = 'hidden';
    }

    function closeFormModal() {
        document.getElementById('form-modal').classList.remove('modal-active');
        document.body.style.overflow = '';
    }

    // ==========================================
    // Image Preview
    // ==========================================
    function previewImage(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const preview = document.getElementById('image-preview');
                preview.src = e.target.result;
                preview.style.display = 'block';
                document.getElementById('file-upload-content').style.display = 'none';
            };
            reader.readAsDataURL(input.files[0]);
        }
    }

    function resetImagePreview() {
        document.getElementById('image-preview').style.display = 'none';
        document.getElementById('image-preview').src = '';
        document.getElementById('file-upload-content').style.display = 'flex';
    }

    // ==========================================
    // Close modals on overlay click
    // ==========================================
    document.getElementById('detail-modal').addEventListener('click', function(e) {
        if (e.target === this) closeDetailModal();
    });
    document.getElementById('form-modal').addEventListener('click', function(e) {
        if (e.target === this) closeFormModal();
    });

    // Auto-hide flash messages
    setTimeout(() => {
        const flash = document.getElementById('flash-success');
        if (flash) flash.style.display = 'none';
    }, 5000);
</script>
@endsection
