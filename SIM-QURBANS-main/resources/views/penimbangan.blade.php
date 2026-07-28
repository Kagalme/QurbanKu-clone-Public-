@extends('layouts.app')

@section('title', 'Penimbangan Daging')

@section('content')
<div class="dashboard-wrapper">
    @include('partials.sidebar', ['activePage' => 'penimbangan'])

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
                    <h1 class="topbar-title">Pencatatan Berat Bersih Daging ⚖️</h1>
                    <p class="topbar-subtitle">Timbang dan catat berat daging qurban per hewan</p>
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
                <div>
                    @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                    @endforeach
                </div>
                <button onclick="this.parentElement.style.display='none'" class="flash-close">&times;</button>
            </div>
            @endif

            {{-- Page Header --}}
            <div class="page-header-bar">
                <div class="page-header-info">
                    <h2 class="page-header-title">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 2H8a2 2 0 0 0-2 2v1.5a.5.5 0 0 0 .5.5h11a.5.5 0 0 0 .5-.5V4a2 2 0 0 0-2-2z"/><path d="M3 10a1 1 0 0 1 1-1h16a1 1 0 0 1 1 1v1a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1v-1z"/><path d="M5 12v6a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-6"/><path d="M12 6v3"/></svg>
                        Hewan Disembelih
                    </h2>
                    <p class="page-header-subtitle">Pilih hewan untuk mencatat berat daging — <strong>{{ $hewanDisembelih->count() }}</strong> hewan siap ditimbang</p>
                </div>
            </div>

            @if($hewanDisembelih->count() > 0)
            {{-- Hewan Cards Grid --}}
            <div class="penimbangan-grid" id="penimbangan-grid">
                @foreach($hewanDisembelih as $hewan)
                <div class="penimbangan-card {{ request('selected') == $hewan->id ? 'selected' : '' }}"
                     data-id="{{ $hewan->id }}"
                     onclick="selectHewan({{ $hewan->id }})" id="card-hewan-{{ $hewan->id }}">
                    <div class="penimbangan-card-top">
                        <div class="penimbangan-card-emoji">
                            @if($hewan->jenis === 'sapi') 🐄
                            @elseif($hewan->jenis === 'kambing') 🐐
                            @elseif($hewan->jenis === 'domba') 🐑
                            @else 🐃
                            @endif
                        </div>
                        <span class="penimbangan-card-type">{{ ucfirst($hewan->jenis) }}</span>
                    </div>
                    <h3 class="penimbangan-card-name">{{ $hewan->nama }}</h3>
                    <div class="penimbangan-card-stats">
                        <div class="penimbangan-stat">
                            <span class="penimbangan-stat-label">Berat Hidup</span>
                            <span class="penimbangan-stat-value">{{ $hewan->berat_formatted }}</span>
                        </div>
                        <div class="penimbangan-stat">
                            <span class="penimbangan-stat-label">Berat Bersih</span>
                            <span class="penimbangan-stat-value penimbangan-stat-accent">{{ $hewan->total_berat_bersih_formatted }}</span>
                        </div>
                    </div>
                    <div class="penimbangan-card-count">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                        <span>{{ $hewan->logPenimbangan->count() }} catatan</span>
                    </div>
                </div>
                @endforeach
            </div>

            {{-- Detail Panel (shows when hewan is selected) --}}
            @foreach($hewanDisembelih as $hewan)
            <div class="penimbangan-panel" id="panel-{{ $hewan->id }}" style="display: {{ request('selected') == $hewan->id ? 'block' : 'none' }};">
                {{-- Panel Header --}}
                <div class="penimbangan-panel-header">
                    <div class="penimbangan-panel-info">
                        <div class="penimbangan-panel-emoji">
                            @if($hewan->jenis === 'sapi') 🐄
                            @elseif($hewan->jenis === 'kambing') 🐐
                            @elseif($hewan->jenis === 'domba') 🐑
                            @else 🐃
                            @endif
                        </div>
                        <div>
                            <h3 class="penimbangan-panel-name">{{ $hewan->nama }}</h3>
                            <p class="penimbangan-panel-meta">{{ ucfirst($hewan->jenis) }} · Berat Hidup: {{ $hewan->berat_formatted }}</p>
                        </div>
                    </div>
                    <div class="penimbangan-total-badge">
                        <span class="total-label">Total Berat Bersih</span>
                        <span class="total-value" id="total-{{ $hewan->id }}">{{ $hewan->total_berat_bersih_formatted }}</span>
                    </div>
                </div>

                {{-- Input Form --}}
                <div class="penimbangan-form-wrapper">
                    <h4 class="penimbangan-form-title">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" x2="12" y1="5" y2="19"/><line x1="5" x2="19" y1="12" y2="12"/></svg>
                        Tambah Data Timbangan
                    </h4>
                    <form method="POST" action="{{ route('penimbangan.store') }}" class="penimbangan-form">
                        @csrf
                        <input type="hidden" name="hewan_qurban_id" value="{{ $hewan->id }}">
                        <div class="penimbangan-form-row">
                            <div class="penimbangan-form-group">
                                <label class="form-label" for="berat-{{ $hewan->id }}">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.24 12.24a6 6 0 0 0-8.49-8.49L5 10.5V19h8.5z"/></svg>
                                    Berat (Kg) <span class="required">*</span>
                                </label>
                                <input type="number" step="0.01" min="0.01" class="form-input" name="berat_kg" id="berat-{{ $hewan->id }}" placeholder="Contoh: 5.50" required>
                            </div>
                            <div class="penimbangan-form-group penimbangan-form-group-wide">
                                <label class="form-label" for="ket-{{ $hewan->id }}">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="17" x2="7" y1="10" y2="10"/><line x1="21" x2="3" y1="6" y2="6"/><line x1="21" x2="3" y1="14" y2="14"/><line x1="17" x2="7" y1="18" y2="18"/></svg>
                                    Keterangan
                                </label>
                                <input type="text" class="form-input" name="keterangan" id="ket-{{ $hewan->id }}" placeholder="Opsional, misal: Paha depan">
                            </div>
                            <div class="penimbangan-form-action">
                                <button type="submit" class="btn-timbang" id="btn-timbang-{{ $hewan->id }}">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                                    Simpan
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

                {{-- Log Table --}}
                <div class="penimbangan-table-wrapper">
                    <h4 class="penimbangan-table-title">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                        Riwayat Penimbangan
                    </h4>
                    @if($hewan->logPenimbangan->count() > 0)
                    <div class="timbangan-table-container">
                        <table class="timbangan-table" id="table-{{ $hewan->id }}">
                            <thead>
                                <tr>
                                    <th class="th-ke">Ke</th>
                                    <th class="th-berat">Berat / Kg</th>
                                    <th class="th-keterangan">Keterangan</th>
                                    <th class="th-waktu">Waktu</th>
                                    <th class="th-aksi">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($hewan->logPenimbangan as $index => $log)
                                <tr id="row-log-{{ $log->id }}">
                                    <td class="td-ke">
                                        <span class="ke-badge">{{ $index + 1 }}</span>
                                    </td>
                                    <td class="td-berat">
                                        <span class="berat-value">{{ $log->berat_formatted }}</span>
                                    </td>
                                    <td class="td-keterangan">{{ $log->keterangan ?? '-' }}</td>
                                    <td class="td-waktu">{{ $log->created_at->format('d/m/Y H:i') }}</td>
                                    <td class="td-aksi">
                                        <div class="aksi-buttons">
                                            <button type="button" class="btn-edit-log" onclick="openEditLog({{ $log->id }}, {{ $log->berat_kg }}, '{{ addslashes($log->keterangan ?? '') }}')" title="Edit">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                            </button>
                                            <form method="POST" action="{{ route('penimbangan.destroy', $log->id) }}" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus catatan timbangan ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-delete-log" title="Hapus">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr class="tfoot-total">
                                    <td colspan="1" class="tfoot-label">Total</td>
                                    <td class="tfoot-value" colspan="4">{{ $hewan->total_berat_bersih_formatted }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                    @else
                    <div class="penimbangan-empty">
                        <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                        <p>Belum ada data penimbangan untuk hewan ini</p>
                        <span>Mulai input berat daging di form atas</span>
                    </div>
                    @endif
                </div>
            </div>
            @endforeach

            @else
            {{-- Empty State --}}
            <div class="empty-state">
                <div class="empty-state-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round"><path d="M16 2H8a2 2 0 0 0-2 2v1.5a.5.5 0 0 0 .5.5h11a.5.5 0 0 0 .5-.5V4a2 2 0 0 0-2-2z"/><path d="M3 10a1 1 0 0 1 1-1h16a1 1 0 0 1 1 1v1a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1v-1z"/><path d="M5 12v6a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-6"/><path d="M12 6v3"/></svg>
                </div>
                <h3>Belum ada hewan yang disembelih</h3>
                <p>Ubah status hewan menjadi "Disembelih" di halaman Data Hewan untuk memulai penimbangan.</p>
                <a href="{{ route('hewan-qurban.index') }}" class="btn-add-hewan" style="text-decoration:none;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10 2v7.31"/><path d="M14 9.3V1.99"/><path d="M8.5 2h7"/><path d="M14 9.3a6.5 6.5 0 1 1-4 0"/><path d="M5.58 16.5h12.85"/></svg>
                    <span>Ke Halaman Data Hewan</span>
                </a>
            </div>
            @endif
        </div>
    </main>
</div>

{{-- Edit Log Modal --}}
<div class="modal-overlay" id="edit-log-modal">
    <div class="modal-container modal-form modal-compact">
        <div class="modal-header">
            <h2 class="modal-title">Edit Data Timbangan</h2>
            <button class="modal-close-btn" onclick="closeEditLog()">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        </div>
        <form id="edit-log-form" method="POST">
            @csrf
            @method('PUT')
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label" for="edit-berat">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.24 12.24a6 6 0 0 0-8.49-8.49L5 10.5V19h8.5z"/></svg>
                        Berat (Kg) <span class="required">*</span>
                    </label>
                    <input type="number" step="0.01" min="0.01" class="form-input" name="berat_kg" id="edit-berat" required>
                </div>
                <div class="form-group">
                    <label class="form-label" for="edit-keterangan">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="17" x2="7" y1="10" y2="10"/><line x1="21" x2="3" y1="6" y2="6"/><line x1="21" x2="3" y1="14" y2="14"/><line x1="17" x2="7" y1="18" y2="18"/></svg>
                        Keterangan
                    </label>
                    <input type="text" class="form-input" name="keterangan" id="edit-keterangan" placeholder="Opsional">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-cancel" onclick="closeEditLog()">Batal</button>
                <button type="submit" class="btn-submit">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                    <span>Perbarui</span>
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
    // Select Hewan
    // ==========================================
    let selectedHewanId = {{ request('selected') ?: 'null' }};

    function selectHewan(id) {
        // Deselect all cards
        document.querySelectorAll('.penimbangan-card').forEach(card => {
            card.classList.remove('selected');
        });

        // Hide all panels
        document.querySelectorAll('.penimbangan-panel').forEach(panel => {
            panel.style.display = 'none';
        });

        // If clicking the same card again, deselect
        if (selectedHewanId === id) {
            selectedHewanId = null;
            return;
        }

        // Select the clicked card
        selectedHewanId = id;
        const card = document.getElementById('card-hewan-' + id);
        if (card) card.classList.add('selected');

        // Show the panel
        const panel = document.getElementById('panel-' + id);
        if (panel) {
            panel.style.display = 'block';
            panel.style.animation = 'panelSlideIn 0.4s ease-out';
            // Scroll to panel smoothly
            setTimeout(() => {
                panel.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }, 100);
        }
    }

    // ==========================================
    // Edit Log Modal
    // ==========================================
    function openEditLog(logId, berat, keterangan) {
        document.getElementById('edit-log-form').action = '/penimbangan/' + logId;
        document.getElementById('edit-berat').value = berat;
        document.getElementById('edit-keterangan').value = keterangan;
        document.getElementById('edit-log-modal').classList.add('modal-active');
        document.body.style.overflow = 'hidden';
    }

    function closeEditLog() {
        document.getElementById('edit-log-modal').classList.remove('modal-active');
        document.body.style.overflow = '';
    }

    // Close modal on overlay click
    document.getElementById('edit-log-modal').addEventListener('click', function(e) {
        if (e.target === this) closeEditLog();
    });

    // Auto-select if there is a selected param
    document.addEventListener('DOMContentLoaded', function() {
        if (selectedHewanId) {
            const card = document.getElementById('card-hewan-' + selectedHewanId);
            if (card) card.classList.add('selected');
        }
    });

    // Auto-hide flash messages
    setTimeout(() => {
        const flash = document.getElementById('flash-success');
        if (flash) flash.style.display = 'none';
    }, 5000);
</script>
@endsection
