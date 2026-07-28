@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="dashboard-wrapper">
    @include('partials.sidebar', ['activePage' => 'dashboard'])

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
                    <h1 class="topbar-title" id="greeting-text">Dashboard</h1>
                    <p class="topbar-subtitle">Selamat datang kembali, <strong>{{ $user->name }}</strong> 👋</p>
                </div>
            </div>
            <div class="topbar-right">
                <div class="topbar-datetime" id="topbar-datetime">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                    <span id="current-datetime"></span>
                </div>
            </div>
        </header>

        {{-- Dashboard Content --}}
        <div class="dashboard-content">
            {{-- Welcome Card — only shown on fresh login, dismissible --}}
            @if(session('just_logged_in'))
            <div class="welcome-card" id="welcome-card">
                <div class="welcome-card-bg"></div>
                <div class="welcome-card-content">
                    <div class="welcome-text">
                        <h2>Assalamu'alaikum, {{ $user->name }}!</h2>
                        <p>Anda login sebagai <strong class="role-highlight role-{{ $user->role }}">{{ ucfirst($user->role) }}</strong>. Kelola urusan qurban dengan mudah melalui dashboard ini.</p>
                    </div>
                    <div class="welcome-illustration">
                        <svg xmlns="http://www.w3.org/2000/svg" width="120" height="120" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="0.5" stroke-linecap="round" stroke-linejoin="round" class="welcome-svg"><path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/></svg>
                    </div>
                </div>
                <button class="welcome-close-btn" onclick="dismissWelcome()" title="Tutup">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                </button>
            </div>
            @endif

            {{-- Stats Section --}}
            <div class="stats-section">
                {{-- Big Summary Panel with 4 mini-cards --}}
                <div class="summary-panel">
                    <div class="summary-panel-header">
                        <div class="summary-panel-title">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
                            Ringkasan Data
                        </div>
                        <span class="summary-panel-badge">Idul Adha {{ now()->year }}</span>
                    </div>
                    <div class="summary-mini-grid">
                        {{-- Mini Card 1: Shohibul --}}
                        <a href="{{ route('shohibul.index') }}" class="mini-stat-card mini-gradient-1" id="mini-card-shohibul">
                            <div class="mini-stat-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                            </div>
                            <div class="mini-stat-info">
                                <span class="mini-stat-value" id="stat-peserta">0</span>
                                <span class="mini-stat-label">Total Shohibul</span>
                            </div>
                            <div class="mini-stat-badge">
                                <span>{{ $totalShohibul }} Peserta</span>
                            </div>
                            <div class="mini-stat-arrow">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                            </div>
                        </a>

                        {{-- Mini Card 2: Hewan Qurban --}}
                        <a href="{{ route('hewan-qurban.index') }}" class="mini-stat-card mini-gradient-2" id="mini-card-hewan">
                            <div class="mini-stat-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10 2v7.31"/><path d="M14 9.3V1.99"/><path d="M8.5 2h7"/><path d="M14 9.3a6.5 6.5 0 1 1-4 0"/><path d="M5.58 16.5h12.85"/></svg>
                            </div>
                            <div class="mini-stat-info">
                                <span class="mini-stat-value">
                                    <span id="stat-hewan-disembelih">0</span>/<span>{{ $totalHewan }}</span>
                                </span>
                                <span class="mini-stat-label">Hewan Qurban</span>
                            </div>
                            <div class="mini-stat-badge">
                                <span>Disembelih</span>
                            </div>
                            <div class="mini-stat-arrow">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                            </div>
                        </a>

                        {{-- Mini Card 3: Data Warga --}}
                        <a href="{{ route('warga.index') }}" class="mini-stat-card mini-gradient-3" id="mini-card-warga">
                            <div class="mini-stat-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                            </div>
                            <div class="mini-stat-info">
                                <span class="mini-stat-value" id="stat-warga">0</span>
                                <span class="mini-stat-label">Data Warga</span>
                            </div>
                            <div class="mini-stat-badge">
                                <span>{{ $totalWarga }} Warga</span>
                            </div>
                            <div class="mini-stat-arrow">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                            </div>
                        </a>

                        {{-- Mini Card 4: Total Daging Terkumpul --}}
                        <a href="{{ route('penimbangan.index') }}" class="mini-stat-card mini-gradient-4" id="mini-card-daging">
                            <div class="mini-stat-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
                            </div>
                            <div class="mini-stat-info">
                                <span class="mini-stat-value" id="stat-daging">0</span>
                                <span class="mini-stat-label">Total Daging (Kg)</span>
                            </div>
                            <div class="mini-stat-badge">
                                <span>{{ number_format($totalDaging, 1, ',', '.') }} Kg</span>
                            </div>
                            <div class="mini-stat-arrow">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                            </div>
                        </a>
                    </div>
                </div>

                {{-- Distribusi Panel --}}
                <a href="{{ route('distribusi.index') }}" class="stat-card stat-gradient-3 stat-card-distribusi" style="text-decoration:none; color:inherit;">
                    <div class="distribusi-panel">
                        {{-- Left: Main Stats --}}
                        <div class="distribusi-panel-left">
                            <div class="stat-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"/><path d="M2 12h20"/></svg>
                            </div>
                            <div class="stat-info">
                                <div class="distribusi-fraction">
                                    <span class="distribusi-numerator" id="stat-distribusi-sudah">0</span>
                                    <span class="distribusi-slash">/</span>
                                    <span class="distribusi-denominator" id="stat-distribusi-total">{{ $totalPenerima }}</span>
                                </div>
                                <span class="stat-label">Distribusi Daging</span>
                            </div>
                            <div class="distribusi-progress-bar">
                                <div class="distribusi-progress-fill" id="distribusi-progress-fill" style="width: {{ $totalPenerima > 0 ? round(($totalDistribusi / $totalPenerima) * 100, 1) : 0 }}%"></div>
                            </div>
                            <div class="stat-trend stat-pending">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                <span>{{ $totalPenerima > 0 ? round(($totalDistribusi / $totalPenerima) * 100, 1) : 0 }}% Terdistribusi</span>
                            </div>
                        </div>

                        {{-- Right: Per-RW Breakdown --}}
                        <div class="distribusi-panel-right">
                            <div class="distribusi-rw-title">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                                Per RW
                            </div>
                            <div class="distribusi-rw-list">
                                @forelse($distribusiPerRw as $rw)
                                <div class="distribusi-rw-item">
                                    <span class="rw-label">RW {{ $rw->rw }}</span>
                                    <div class="rw-stats">
                                        <span class="rw-fraction">
                                            <span class="rw-sudah">{{ (int)$rw->sudah }}</span>/<span class="rw-total">{{ $rw->total }}</span>
                                        </span>
                                        <div class="rw-progress-bar">
                                            <div class="rw-progress-fill" style="width: {{ $rw->total > 0 ? round(($rw->sudah / $rw->total) * 100) : 0 }}%"></div>
                                        </div>
                                    </div>
                                </div>
                                @empty
                                <div class="distribusi-rw-empty">Belum ada data RW</div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </a>
            </div>

            {{-- Hewan Disembelih Panels --}}
            @if($hewanDisembelihList->count() > 0)
            <div class="sembelih-section">
                <div class="sembelih-section-header">
                    <div class="sembelih-section-title">
                        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10 2v7.31"/><path d="M14 9.3V1.99"/><path d="M8.5 2h7"/><path d="M14 9.3a6.5 6.5 0 1 1-4 0"/><path d="M5.58 16.5h12.85"/></svg>
                        Data Hewan Disembelih
                    </div>
                    <span class="sembelih-section-badge">{{ $hewanDisembelihList->count() }} Hewan</span>
                </div>

                <div class="sembelih-grid">
                    @foreach($hewanDisembelihList as $hewan)
                    <div class="sembelih-panel" id="sembelih-panel-{{ $hewan->id }}">
                        {{-- Animal Image --}}
                        <div class="sembelih-panel-image">
                            @if($hewan->gambar && file_exists(public_path('img/hewan/' . $hewan->gambar)))
                                <img src="{{ asset('img/hewan/' . $hewan->gambar) }}" alt="{{ $hewan->nama }}" loading="lazy">
                            @else
                                <div class="sembelih-panel-placeholder">
                                    @if($hewan->jenis === 'sapi')
                                        <span class="sembelih-emoji">🐄</span>
                                    @elseif($hewan->jenis === 'kambing')
                                        <span class="sembelih-emoji">🐐</span>
                                    @elseif($hewan->jenis === 'domba')
                                        <span class="sembelih-emoji">🐑</span>
                                    @else
                                        <span class="sembelih-emoji">🐃</span>
                                    @endif
                                </div>
                            @endif
                            <div class="sembelih-panel-overlay">
                                <span class="sembelih-jenis-badge">{{ ucfirst($hewan->jenis) }}</span>
                            </div>
                        </div>

                        {{-- Animal Info --}}
                        <div class="sembelih-panel-body">
                            <div class="sembelih-panel-header-row">
                                <div>
                                    <h3 class="sembelih-panel-name">{{ $hewan->nama }}</h3>
                                    <span class="sembelih-panel-meta">Berat Hidup: {{ $hewan->berat_formatted }}</span>
                                </div>
                                <div class="sembelih-panel-total">
                                    <span class="sembelih-total-value">{{ number_format($hewan->total_berat_bersih, 2, ',', '.') }}</span>
                                    <span class="sembelih-total-unit">Kg Daging</span>
                                </div>
                            </div>

                            {{-- Weighing Table --}}
                            @if($hewan->logPenimbangan->count() > 0)
                            <div class="sembelih-table-wrap">
                                <table class="sembelih-table">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Berat (Kg)</th>
                                            <th>Keterangan</th>
                                            <th>Waktu</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($hewan->logPenimbangan as $index => $log)
                                        <tr>
                                            <td class="sembelih-td-no">{{ $index + 1 }}</td>
                                            <td class="sembelih-td-berat">{{ number_format($log->berat_kg, 2, ',', '.') }} kg</td>
                                            <td class="sembelih-td-ket">{{ $log->keterangan ?? '-' }}</td>
                                            <td class="sembelih-td-time">{{ $log->created_at->format('d/m/Y H:i') }}</td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <td colspan="1"><strong>Total</strong></td>
                                            <td class="sembelih-td-berat"><strong>{{ number_format($hewan->total_berat_bersih, 2, ',', '.') }} kg</strong></td>
                                            <td colspan="2"></td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                            @else
                            <div class="sembelih-empty-table">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
                                <span>Belum ada data timbangan</span>
                            </div>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            {{-- Activity Timeline --}}
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                        Aktivitas Terkini
                    </h3>
                </div>
                <div class="card-body">
                    <div class="timeline">
                        <div class="timeline-item">
                            <div class="timeline-dot timeline-dot-success"></div>
                            <div class="timeline-content">
                                <p class="timeline-text"><strong>{{ $user->name }}</strong> berhasil login ke sistem</p>
                                <span class="timeline-time">Baru saja</span>
                            </div>
                        </div>
                        <div class="timeline-item">
                            <div class="timeline-dot timeline-dot-info"></div>
                            <div class="timeline-content">
                                <p class="timeline-text">Sistem SIM Qurban telah aktif dan siap digunakan</p>
                                <span class="timeline-time">{{ now()->format('d M Y') }}</span>
                            </div>
                        </div>
                        <div class="timeline-item">
                            <div class="timeline-dot timeline-dot-warning"></div>
                            <div class="timeline-content">
                                <p class="timeline-text">Menunggu data hewan qurban dan peserta untuk diinput</p>
                                <span class="timeline-time">Belum ada data</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

<script>
    // Update datetime
    function updateDateTime() {
        const now = new Date();
        const options = {
            weekday: 'long',
            year: 'numeric',
            month: 'long',
            day: 'numeric',
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit',
            hour12: false
        };
        document.getElementById('current-datetime').textContent = now.toLocaleDateString('id-ID', options);
    }
    updateDateTime();
    setInterval(updateDateTime, 1000);

    // Animate stat numbers
    function animateValue(id, start, end, duration, isDecimal = false) {
        const element = document.getElementById(id);
        if (!element) return;
        let startTimestamp = null;
        const step = (timestamp) => {
            if (!startTimestamp) startTimestamp = timestamp;
            const progress = Math.min((timestamp - startTimestamp) / duration, 1);
            const current = progress * (end - start) + start;
            element.textContent = isDecimal ? current.toFixed(1).replace('.', ',') : Math.floor(current);
            if (progress < 1) {
                window.requestAnimationFrame(step);
            }
        };
        window.requestAnimationFrame(step);
    }

    // Animate stats on page load
    setTimeout(() => {
        animateValue('stat-peserta', 0, {{ $totalShohibul }}, 1000);
        animateValue('stat-hewan-disembelih', 0, {{ $hewanDisembelih }}, 1000);
        animateValue('stat-distribusi-sudah', 0, {{ $totalDistribusi }}, 1000);
        animateValue('stat-warga', 0, {{ $totalWarga }}, 1000);
        animateValue('stat-daging', 0, {{ $totalDaging }}, 1200, true);
    }, 500);

    // Greeting based on time
    function setGreeting() {
        const hour = new Date().getHours();
        const greetingEl = document.getElementById('greeting-text');
        if (hour < 12) {
            greetingEl.textContent = 'Selamat Pagi ☀️';
        } else if (hour < 15) {
            greetingEl.textContent = 'Selamat Siang 🌤️';
        } else if (hour < 18) {
            greetingEl.textContent = 'Selamat Sore 🌅';
        } else {
            greetingEl.textContent = 'Selamat Malam 🌙';
        }
    }
    setGreeting();

    // Dismiss welcome card with animation
    function dismissWelcome() {
        const card = document.getElementById('welcome-card');
        if (card) {
            card.style.animation = 'welcomeFadeOut 0.4s ease-out forwards';
            setTimeout(() => { card.remove(); }, 400);
        }
    }

    // Auto-dismiss welcome card after 8 seconds
    setTimeout(() => {
        const card = document.getElementById('welcome-card');
        if (card) dismissWelcome();
    }, 8000);
</script>
@endsection
