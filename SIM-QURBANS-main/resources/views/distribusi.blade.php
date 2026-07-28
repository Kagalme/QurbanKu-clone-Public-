@extends('layouts.app')

@section('title', 'Distribusi Daging Qurban')

@section('content')
<div class="dashboard-wrapper">
    @include('partials.sidebar', ['activePage' => 'distribusi'])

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
                    <h1 class="topbar-title">Distribusi Daging Qurban 🥩</h1>
                    <p class="topbar-subtitle">Kelola distribusi daging qurban kepada warga dan shohibul</p>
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

            {{-- Summary Cards --}}
            <div class="distribusi-summary">
                <div class="summary-card summary-total">
                    <div class="summary-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                    </div>
                    <div class="summary-info">
                        <span class="summary-number">{{ $totalPenerima }}</span>
                        <span class="summary-label">Total Penerima</span>
                    </div>
                </div>
                <div class="summary-card summary-sudah">
                    <div class="summary-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                    </div>
                    <div class="summary-info">
                        <span class="summary-number">{{ $totalSudah }}</span>
                        <span class="summary-label">Sudah Terima</span>
                    </div>
                </div>
                <div class="summary-card summary-belum">
                    <div class="summary-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                    </div>
                    <div class="summary-info">
                        <span class="summary-number">{{ $totalBelum }}</span>
                        <span class="summary-label">Belum Terima</span>
                    </div>
                </div>
                <div class="summary-card summary-persen">
                    <div class="summary-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="5" x2="5" y2="19"/><circle cx="6.5" cy="6.5" r="2.5"/><circle cx="17.5" cy="17.5" r="2.5"/></svg>
                    </div>
                    <div class="summary-info">
                        <span class="summary-number">{{ $persentase }}%</span>
                        <span class="summary-label">Terdistribusi</span>
                    </div>
                    <div class="summary-progress">
                        <div class="progress-bar">
                            <div class="progress-fill" style="width: {{ $persentase }}%"></div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Tab Navigation --}}
            <div class="distribusi-tabs">
                <a href="{{ route('distribusi.index', ['tab' => 'warga']) }}" class="tab-btn {{ $tab === 'warga' ? 'active' : '' }}" id="tab-warga">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                    <span>Data Warga</span>
                    <span class="tab-count">{{ $totalWarga }}</span>
                </a>
                <a href="{{ route('distribusi.index', ['tab' => 'shohibul']) }}" class="tab-btn {{ $tab === 'shohibul' ? 'active' : '' }}" id="tab-shohibul">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><line x1="19" x2="19" y1="8" y2="14"/><line x1="22" x2="16" y1="11" y2="11"/></svg>
                    <span>Data Shohibul</span>
                    <span class="tab-count">{{ $totalShohibul }}</span>
                </a>
            </div>

            {{-- TAB: WARGA --}}
            @if($tab === 'warga')
            <div class="tab-content" id="content-warga">
                {{-- Search & Filter --}}
                <div class="distribusi-filter-bar">
                    <form method="GET" action="{{ route('distribusi.index') }}" class="filter-form" id="filter-form-warga">
                        <input type="hidden" name="tab" value="warga">
                        <div class="filter-search-wrap">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                            <input type="text" name="search" class="filter-search-input" id="search-distribusi" placeholder="Cari berdasarkan nama..." value="{{ request('search') }}">
                        </div>
                        <div class="filter-selects">
                            <select name="filter_rt" class="filter-select" id="filter-rt" onchange="document.getElementById('filter-form-warga').submit()">
                                <option value="">Semua RT</option>
                                @foreach($rtList as $rt)
                                <option value="{{ $rt }}" {{ request('filter_rt') == $rt ? 'selected' : '' }}>RT {{ $rt }}</option>
                                @endforeach
                            </select>
                            <select name="filter_rw" class="filter-select" id="filter-rw" onchange="document.getElementById('filter-form-warga').submit()">
                                <option value="">Semua RW</option>
                                @foreach($rwList as $rw)
                                <option value="{{ $rw }}" {{ request('filter_rw') == $rw ? 'selected' : '' }}>RW {{ $rw }}</option>
                                @endforeach
                            </select>
                        </div>
                        <button type="submit" class="filter-btn">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                            Cari
                        </button>
                        @if(request('search') || request('filter_rt') || request('filter_rw'))
                        <a href="{{ route('distribusi.index', ['tab' => 'warga']) }}" class="filter-reset-btn">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 12a9 9 0 0 1 9-9 9.75 9.75 0 0 1 6.74 2.74L21 8"/><path d="M21 3v5h-5"/><path d="M21 12a9 9 0 0 1-9 9 9.75 9.75 0 0 1-6.74-2.74L3 16"/><path d="M8 16H3v5"/></svg>
                            Reset
                        </a>
                        @endif
                    </form>
                </div>

                {{-- Warga Table --}}
                @if($wargas->count() > 0)
                <div class="table-card">
                    <div class="table-responsive">
                        <table class="data-table" id="distribusi-warga-table">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama</th>
                                    <th>RT/RW</th>
                                    <th>Status Distribusi</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($wargas as $index => $warga)
                                <tr class="table-row">
                                    <td class="td-num">{{ $index + 1 }}</td>
                                    <td>
                                        <div class="td-user">
                                            <div class="td-avatar">{{ strtoupper(substr($warga->nama, 0, 1)) }}</div>
                                            <span class="td-name">{{ $warga->nama }}</span>
                                        </div>
                                    </td>
                                    <td>
                                        @if($warga->rt || $warga->rw)
                                            <span class="td-badge">RT {{ $warga->rt ?? '-' }} / RW {{ $warga->rw ?? '-' }}</span>
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td>
                                        @if($warga->status_distribusi === 'sudah_terima')
                                            <span class="status-badge status-sudah">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                                                Sudah Terima
                                            </span>
                                        @else
                                            <span class="status-badge status-belum">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                                                Belum Terima
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        @php
                                            $canEdit = false;
                                            if ($user->role === 'admin' || $user->role === 'panitia') {
                                                $canEdit = true;
                                            } elseif ($user->role === 'petugas' && $user->rw === $warga->rw) {
                                                $canEdit = true;
                                            }
                                        @endphp

                                        @if($canEdit)
                                        <form method="POST" action="{{ route('distribusi.warga.update', $warga) }}" class="inline-form">
                                            @csrf
                                            @method('PATCH')
                                            @if($warga->status_distribusi === 'belum_terima')
                                                <input type="hidden" name="status_distribusi" value="sudah_terima">
                                                <button type="submit" class="btn-status btn-mark-sudah" title="Tandai Sudah Terima" onclick="return confirm('Tandai {{ $warga->nama }} sudah menerima daging qurban?')">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                                                    <span>Sudah Terima</span>
                                                </button>
                                            @else
                                                <input type="hidden" name="status_distribusi" value="belum_terima">
                                                <button type="submit" class="btn-status btn-mark-belum" title="Batalkan Penerimaan" onclick="return confirm('Batalkan penerimaan daging {{ $warga->nama }}?')">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                                                    <span>Batalkan</span>
                                                </button>
                                            @endif
                                        </form>
                                        @else
                                        <span class="text-muted-small">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="11" x="3" y="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                                            Bukan RW Anda
                                        </span>
                                        @endif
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
                    <h3>Tidak ada data warga ditemukan</h3>
                    <p>Coba ubah filter pencarian atau tambahkan data warga terlebih dahulu</p>
                </div>
                @endif
            </div>
            @endif

            {{-- TAB: SHOHIBUL --}}
            @if($tab === 'shohibul')
            <div class="tab-content" id="content-shohibul">
                @if($shohibuls->count() > 0)
                <div class="table-card">
                    <div class="table-responsive">
                        <table class="data-table" id="distribusi-shohibul-table">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama</th>
                                    <th>Alamat</th>
                                    <th>Status Distribusi</th>
                                    <th>Bukti Penerimaan</th>
                                    @if($user->role === 'panitia' || $user->role === 'admin')
                                    <th>Aksi</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($shohibuls as $index => $shohibul)
                                <tr class="table-row">
                                    <td class="td-num">{{ $index + 1 }}</td>
                                    <td>
                                        <div class="td-user">
                                            <div class="td-avatar td-avatar-shohibul">{{ strtoupper(substr($shohibul->nama, 0, 1)) }}</div>
                                            <span class="td-name">{{ $shohibul->nama }}</span>
                                        </div>
                                    </td>
                                    <td class="td-alamat">{{ $shohibul->alamat ?: '-' }}</td>
                                    <td>
                                        @if($shohibul->status_distribusi === 'sudah_terima')
                                            <span class="status-badge status-sudah">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                                                Sudah Terima
                                            </span>
                                        @else
                                            <span class="status-badge status-belum">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                                                Belum Terima
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($shohibul->bukti_penerimaan)
                                            <div class="bukti-preview-cell">
                                                <img src="{{ asset('storage/' . $shohibul->bukti_penerimaan) }}" alt="Bukti" class="bukti-thumb" onclick="openImagePreview(this.src, '{{ $shohibul->nama }}')">
                                                <span class="bukti-label">Lihat Foto</span>
                                            </div>
                                        @else
                                            <span class="text-muted-small">Belum ada</span>
                                        @endif
                                    </td>
                                    @if($user->role === 'panitia' || $user->role === 'admin')
                                    <td>
                                        <div class="td-actions">
                                            <button class="btn-status btn-mark-upload" onclick="openShohibulModal({{ $shohibul->id }})" title="Ubah Status & Upload Bukti">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                                <span>Ubah</span>
                                            </button>
                                            @if($shohibul->bukti_penerimaan)
                                            <form method="POST" action="{{ route('distribusi.shohibul.deleteBukti', $shohibul) }}" class="inline-form" onsubmit="return confirm('Hapus bukti penerimaan {{ $shohibul->nama }}?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-action-delete" title="Hapus Bukti">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                                                </button>
                                            </form>
                                            @endif
                                        </div>
                                    </td>
                                    @endif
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
                    <p>Tambahkan data shohibul terlebih dahulu melalui menu Data Shohibul</p>
                </div>
                @endif
            </div>
            @endif

        </div>
    </main>
</div>

{{-- Shohibul Modal --}}
@if($user->role === 'panitia' || $user->role === 'admin')
<div class="modal-overlay" id="shohibul-modal">
    <div class="modal-container modal-form">
        <div class="modal-header">
            <h2 class="modal-title" id="shohibul-modal-title">Update Status Shohibul</h2>
            <button class="modal-close-btn" onclick="closeShohibulModal()">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        </div>
        <form id="shohibul-form" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PATCH')
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label" for="shohibul-status">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                        Status Distribusi <span class="required">*</span>
                    </label>
                    <select class="form-input" name="status_distribusi" id="shohibul-status" required>
                        <option value="belum_terima">Belum Terima</option>
                        <option value="sudah_terima">Sudah Terima</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label" for="shohibul-bukti">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="3" rx="2" ry="2"/><circle cx="9" cy="9" r="2"/><path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21"/></svg>
                        Bukti Penerimaan (Foto)
                    </label>
                    <div class="upload-area" id="upload-area" onclick="document.getElementById('shohibul-bukti').click()">
                        <div class="upload-placeholder" id="upload-placeholder">
                            <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                            <p>Klik untuk ambil foto atau pilih dari galeri</p>
                            <span>Format: JPG, PNG, WebP (Maks. 5MB)</span>
                        </div>
                        <img src="" alt="Preview" class="upload-preview-img" id="upload-preview" style="display:none;">
                    </div>
                    <input type="file" name="bukti_penerimaan" id="shohibul-bukti" accept="image/*" capture="environment" style="display:none;" onchange="previewUpload(this)">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-cancel" onclick="closeShohibulModal()">Batal</button>
                <button type="submit" class="btn-submit">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                    <span>Simpan Perubahan</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endif

{{-- Image Preview Modal --}}
<div class="modal-overlay" id="image-preview-modal" onclick="closeImagePreview()">
    <div class="image-preview-container" onclick="event.stopPropagation()">
        <button class="modal-close-btn image-preview-close" onclick="closeImagePreview()">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </button>
        <h3 class="image-preview-title" id="image-preview-title"></h3>
        <img src="" alt="Preview" id="image-preview-img" class="image-preview-full">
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

    // Shohibul data for modal
    const shohibulData = @json($shohibuls->keyBy('id'));

    function openShohibulModal(id) {
        const s = shohibulData[id];
        if (!s) return;
        document.getElementById('shohibul-modal-title').textContent = 'Update Status: ' + s.nama;
        document.getElementById('shohibul-form').action = `/distribusi/shohibul/${id}`;
        document.getElementById('shohibul-status').value = s.status_distribusi || 'belum_terima';

        // Reset upload preview
        document.getElementById('upload-preview').style.display = 'none';
        document.getElementById('upload-placeholder').style.display = 'flex';
        document.getElementById('shohibul-bukti').value = '';

        document.getElementById('shohibul-modal').classList.add('modal-active');
        document.body.style.overflow = 'hidden';
    }

    function closeShohibulModal() {
        document.getElementById('shohibul-modal').classList.remove('modal-active');
        document.body.style.overflow = '';
    }

    document.getElementById('shohibul-modal')?.addEventListener('click', function(e) {
        if (e.target === this) closeShohibulModal();
    });

    // Upload preview
    function previewUpload(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const preview = document.getElementById('upload-preview');
                preview.src = e.target.result;
                preview.style.display = 'block';
                document.getElementById('upload-placeholder').style.display = 'none';
            };
            reader.readAsDataURL(input.files[0]);
        }
    }

    // Image preview modal
    function openImagePreview(src, name) {
        document.getElementById('image-preview-img').src = src;
        document.getElementById('image-preview-title').textContent = 'Bukti Penerimaan: ' + name;
        document.getElementById('image-preview-modal').classList.add('modal-active');
        document.body.style.overflow = 'hidden';
    }

    function closeImagePreview() {
        document.getElementById('image-preview-modal').classList.remove('modal-active');
        document.body.style.overflow = '';
    }

    // Auto-hide flash messages
    setTimeout(() => { const f = document.getElementById('flash-success'); if (f) f.style.display = 'none'; }, 5000);
    setTimeout(() => { const f = document.getElementById('flash-error'); if (f) f.style.display = 'none'; }, 5000);
</script>
@endsection
