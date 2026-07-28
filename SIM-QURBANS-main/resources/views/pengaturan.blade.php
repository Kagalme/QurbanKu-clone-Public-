@extends('layouts.app')

@section('title', 'Pengaturan')

@section('content')
<div class="dashboard-wrapper">
    @include('partials.sidebar', ['activePage' => 'pengaturan'])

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
                    <h1 class="topbar-title">Pengaturan</h1>
                    <p class="topbar-subtitle">Kelola logo dan warna tema aplikasi</p>
                </div>
            </div>
            <div class="topbar-right">
                <div class="topbar-datetime" id="topbar-datetime">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                    <span id="current-datetime"></span>
                </div>
            </div>
        </header>

        {{-- Settings Content --}}
        <div class="dashboard-content">
            {{-- Success/Error Messages --}}
            @if(session('success'))
            <div class="setting-alert setting-alert-success" id="setting-alert">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                <span>{{ session('success') }}</span>
                <button onclick="this.parentElement.remove()" class="setting-alert-close">&times;</button>
            </div>
            @endif

            {{-- Tab Navigation --}}
            <div class="settings-tabs" id="settings-tabs">
                <button class="settings-tab active" data-tab="logo" id="tab-logo" onclick="switchTab('logo')">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="3" rx="2" ry="2"/><circle cx="9" cy="9" r="2"/><path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21"/></svg>
                    <span>Logo</span>
                </button>
                <button class="settings-tab" data-tab="warna" id="tab-warna" onclick="switchTab('warna')">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="13.5" cy="6.5" r="2.5"/><circle cx="17.5" cy="10.5" r="2.5"/><circle cx="8.5" cy="7.5" r="2.5"/><circle cx="6.5" cy="12.5" r="2.5"/><path d="M12 2C6.5 2 2 6.5 2 12s4.5 10 10 10c.926 0 1.648-.746 1.648-1.688 0-.437-.18-.835-.437-1.125-.29-.289-.438-.652-.438-1.125a1.64 1.64 0 0 1 1.668-1.668h1.996c3.051 0 5.555-2.503 5.555-5.554C21.965 6.012 17.461 2 12 2z"/></svg>
                    <span>Pengaturan Warna</span>
                </button>
            </div>

            {{-- Tab: Logo --}}
            <div class="settings-panel active" id="panel-logo">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="3" rx="2" ry="2"/><circle cx="9" cy="9" r="2"/><path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21"/></svg>
                            Upload Logo
                        </h3>
                        <p class="card-desc">Logo akan ditampilkan di sidebar, halaman login, dan halaman utama</p>
                    </div>
                    <div class="card-body">
                        {{-- Current Logo Preview --}}
                        <div class="logo-preview-section">
                            <div class="logo-preview-box" id="logo-preview-box">
                                @if($settings['logo_url'])
                                    <img src="{{ $settings['logo_url'] }}" alt="Logo saat ini" class="logo-preview-img" id="logo-preview-img">
                                @else
                                    <div class="logo-placeholder" id="logo-placeholder">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="3" rx="2" ry="2"/><circle cx="9" cy="9" r="2"/><path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21"/></svg>
                                        <span>Belum ada logo</span>
                                    </div>
                                @endif
                            </div>
                            <div class="logo-info">
                                <span class="logo-status {{ $settings['logo_url'] ? 'logo-active' : 'logo-default' }}">
                                    <span class="status-dot"></span>
                                    {{ $settings['logo_url'] ? 'Logo Custom Aktif' : 'Menggunakan Logo Default' }}
                                </span>
                            </div>
                        </div>

                        {{-- Upload Area --}}
                        <form action="{{ route('pengaturan.logo.update') }}" method="POST" enctype="multipart/form-data" id="logo-upload-form">
                            @csrf
                            <div class="upload-dropzone" id="upload-dropzone">
                                <input type="file" name="logo" id="logo-input" accept="image/jpeg,image/png,image/svg+xml,image/webp" hidden>
                                <div class="dropzone-content">
                                    <div class="dropzone-icon">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                                    </div>
                                    <p class="dropzone-text">Drag & drop logo disini atau <span class="dropzone-browse">pilih file</span></p>
                                    <p class="dropzone-hint">Format: JPG, PNG, SVG, WebP • Maks: 2MB</p>
                                </div>
                            </div>
                            @error('logo')
                                <p class="input-error-text">{{ $message }}</p>
                            @enderror
                            <div class="logo-actions">
                                <button type="submit" class="btn-setting btn-primary-setting" id="btn-upload-logo" disabled>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                                    Upload Logo
                                </button>
                            </div>
                        </form>
                        @if($settings['logo_url'])
                        <form action="{{ route('pengaturan.logo.remove') }}" method="POST" class="inline-form" id="remove-logo-form" style="margin-top: 0.5rem;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-setting btn-danger-setting" id="btn-remove-logo">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/></svg>
                                Hapus Logo
                            </button>
                        </form>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Tab: Warna --}}
            <div class="settings-panel" id="panel-warna">
                <div class="color-settings-grid">
                    {{-- Primary Color --}}
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="13.5" cy="6.5" r="2.5"/><circle cx="17.5" cy="10.5" r="2.5"/><circle cx="8.5" cy="7.5" r="2.5"/><circle cx="6.5" cy="12.5" r="2.5"/><path d="M12 2C6.5 2 2 6.5 2 12s4.5 10 10 10c.926 0 1.648-.746 1.648-1.688 0-.437-.18-.835-.437-1.125-.29-.289-.438-.652-.438-1.125a1.64 1.64 0 0 1 1.668-1.668h1.996c3.051 0 5.555-2.503 5.555-5.554C21.965 6.012 17.461 2 12 2z"/></svg>
                                Warna Primer
                            </h3>
                            <p class="card-desc">Warna utama untuk tombol, link, dan aksen utama</p>
                        </div>
                        <div class="card-body">
                            <div class="color-picker-area">
                                <div class="color-wheel-container">
                                    <canvas id="color-wheel-primary" class="color-wheel-canvas" width="220" height="220"></canvas>
                                    <div class="color-wheel-cursor" id="cursor-primary"></div>
                                </div>
                                <div class="color-brightness-bar">
                                    <canvas id="brightness-bar-primary" class="brightness-canvas" width="24" height="220"></canvas>
                                    <div class="brightness-cursor" id="brightness-cursor-primary"></div>
                                </div>
                            </div>
                            <div class="color-input-group">
                                <label class="color-input-label">HEX</label>
                                <div class="hex-input-wrapper">
                                    <span class="hex-hash">#</span>
                                    <input type="text" id="hex-primary" class="hex-input" value="{{ ltrim($settings['primary_color'], '#') }}" maxlength="6" placeholder="10b981">
                                </div>
                                <div class="color-swatch-preview" id="swatch-primary" style="background-color: {{ $settings['primary_color'] }}"></div>
                            </div>
                        </div>
                    </div>

                    {{-- Secondary Color --}}
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="13.5" cy="6.5" r="2.5"/><circle cx="17.5" cy="10.5" r="2.5"/><circle cx="8.5" cy="7.5" r="2.5"/><circle cx="6.5" cy="12.5" r="2.5"/><path d="M12 2C6.5 2 2 6.5 2 12s4.5 10 10 10c.926 0 1.648-.746 1.648-1.688 0-.437-.18-.835-.437-1.125-.29-.289-.438-.652-.438-1.125a1.64 1.64 0 0 1 1.668-1.668h1.996c3.051 0 5.555-2.503 5.555-5.554C21.965 6.012 17.461 2 12 2z"/></svg>
                                Warna Sekunder
                            </h3>
                            <p class="card-desc">Warna aksen untuk highlight dan elemen dekoratif</p>
                        </div>
                        <div class="card-body">
                            <div class="color-picker-area">
                                <div class="color-wheel-container">
                                    <canvas id="color-wheel-secondary" class="color-wheel-canvas" width="220" height="220"></canvas>
                                    <div class="color-wheel-cursor" id="cursor-secondary"></div>
                                </div>
                                <div class="color-brightness-bar">
                                    <canvas id="brightness-bar-secondary" class="brightness-canvas" width="24" height="220"></canvas>
                                    <div class="brightness-cursor" id="brightness-cursor-secondary"></div>
                                </div>
                            </div>
                            <div class="color-input-group">
                                <label class="color-input-label">HEX</label>
                                <div class="hex-input-wrapper">
                                    <span class="hex-hash">#</span>
                                    <input type="text" id="hex-secondary" class="hex-input" value="{{ ltrim($settings['secondary_color'], '#') }}" maxlength="6" placeholder="f59e0b">
                                </div>
                                <div class="color-swatch-preview" id="swatch-secondary" style="background-color: {{ $settings['secondary_color'] }}"></div>
                            </div>
                        </div>
                    </div>

                    {{-- Background Color --}}
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 22h14a2 2 0 0 0 2-2V7.5L14.5 2H6a2 2 0 0 0-2 2v4"/><polyline points="14 2 14 8 20 8"/><path d="M2 15h10"/><path d="m9 18 3-3-3-3"/></svg>
                                Warna Background
                            </h3>
                            <p class="card-desc">Warna latar belakang utama untuk aplikasi</p>
                        </div>
                        <div class="card-body">
                            <div class="color-picker-area">
                                <div class="color-wheel-container">
                                    <canvas id="color-wheel-background" class="color-wheel-canvas" width="220" height="220"></canvas>
                                    <div class="color-wheel-cursor" id="cursor-background"></div>
                                </div>
                                <div class="color-brightness-bar">
                                    <canvas id="brightness-bar-background" class="brightness-canvas" width="24" height="220"></canvas>
                                    <div class="brightness-cursor" id="brightness-cursor-background"></div>
                                </div>
                            </div>
                            <div class="color-input-group">
                                <label class="color-input-label">HEX</label>
                                <div class="hex-input-wrapper">
                                    <span class="hex-hash">#</span>
                                    <input type="text" id="hex-background" class="hex-input" value="{{ ltrim($settings['background_color'], '#') }}" maxlength="6" placeholder="0c1220">
                                </div>
                                <div class="color-swatch-preview" id="swatch-background" style="background-color: {{ $settings['background_color'] }}"></div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Color History --}}
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                            Riwayat Warna
                        </h3>
                        <p class="card-desc">Klik warna untuk menggunakannya kembali</p>
                    </div>
                    <div class="card-body">
                        <div class="color-history-grid" id="color-history-grid">
                            @forelse($settings['color_history'] as $color)
                                <button class="color-history-item" style="background-color: {{ $color }}" onclick="useHistoryColor('{{ $color }}')" title="{{ $color }}">
                                    <span class="color-history-hex">{{ $color }}</span>
                                </button>
                            @empty
                                <p class="color-history-empty" id="color-history-empty">Belum ada riwayat warna. Simpan warna untuk melihat riwayat.</p>
                            @endforelse
                        </div>
                    </div>
                </div>

                {{-- Save / Reset Actions --}}
                <div class="color-actions">
                    <form action="{{ route('pengaturan.warna.update') }}" method="POST" id="color-form">
                        @csrf
                        <input type="hidden" name="primary_color" id="input-primary-color" value="{{ $settings['primary_color'] }}">
                        <input type="hidden" name="secondary_color" id="input-secondary-color" value="{{ $settings['secondary_color'] }}">
                        <input type="hidden" name="background_color" id="input-background-color" value="{{ $settings['background_color'] }}">
                        <button type="submit" class="btn-setting btn-primary-setting" id="btn-save-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                            Simpan Warna
                        </button>
                    </form>
                    <form action="{{ route('pengaturan.warna.reset') }}" method="POST" id="reset-color-form">
                        @csrf
                        <button type="submit" class="btn-setting btn-outline-setting" id="btn-reset-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/><path d="M3 3v5h5"/></svg>
                            Reset ke Default
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </main>
</div>

<script>
    // ========================================
    // DATETIME
    // ========================================
    function updateDateTime() {
        const now = new Date();
        const options = { weekday:'long', year:'numeric', month:'long', day:'numeric', hour:'2-digit', minute:'2-digit', second:'2-digit', hour12:false };
        document.getElementById('current-datetime').textContent = now.toLocaleDateString('id-ID', options);
    }
    updateDateTime();
    setInterval(updateDateTime, 1000);

    // ========================================
    // TAB SWITCHING
    // ========================================
    function switchTab(tab) {
        document.querySelectorAll('.settings-tab').forEach(t => t.classList.remove('active'));
        document.querySelectorAll('.settings-panel').forEach(p => p.classList.remove('active'));
        document.getElementById('tab-' + tab).classList.add('active');
        document.getElementById('panel-' + tab).classList.add('active');

        // Initialize color wheels when switching to warna tab
        if (tab === 'warna') {
            setTimeout(() => {
                initColorPicker('primary', document.getElementById('input-primary-color').value);
                initColorPicker('secondary', document.getElementById('input-secondary-color').value);
                initColorPicker('background', document.getElementById('input-background-color').value);
            }, 100);
        }
    }

    // ========================================
    // LOGO UPLOAD
    // ========================================
    const dropzone = document.getElementById('upload-dropzone');
    const logoInput = document.getElementById('logo-input');
    const uploadBtn = document.getElementById('btn-upload-logo');

    dropzone.addEventListener('click', () => logoInput.click());

    dropzone.addEventListener('dragover', e => {
        e.preventDefault();
        dropzone.classList.add('dropzone-active');
    });

    dropzone.addEventListener('dragleave', () => {
        dropzone.classList.remove('dropzone-active');
    });

    dropzone.addEventListener('drop', e => {
        e.preventDefault();
        dropzone.classList.remove('dropzone-active');
        if (e.dataTransfer.files.length) {
            logoInput.files = e.dataTransfer.files;
            handleLogoSelect();
        }
    });

    logoInput.addEventListener('change', handleLogoSelect);

    function handleLogoSelect() {
        const file = logoInput.files[0];
        if (!file) return;

        // Validate
        const validTypes = ['image/jpeg', 'image/png', 'image/svg+xml', 'image/webp'];
        if (!validTypes.includes(file.type)) {
            alert('Format file tidak didukung. Gunakan JPG, PNG, SVG, atau WebP.');
            return;
        }
        if (file.size > 2 * 1024 * 1024) {
            alert('Ukuran file melebihi batas 2MB.');
            return;
        }

        // Preview
        const reader = new FileReader();
        reader.onload = e => {
            const previewBox = document.getElementById('logo-preview-box');
            previewBox.innerHTML = `<img src="${e.target.result}" alt="Preview" class="logo-preview-img" id="logo-preview-img">`;
            dropzone.querySelector('.dropzone-text').innerHTML = `<strong>${file.name}</strong> siap diupload`;
            uploadBtn.disabled = false;
        };
        reader.readAsDataURL(file);
    }

    // ========================================
    // COLOR PICKER (Color Wheel)
    // ========================================
    const colorState = {
        primary: { h: 0, s: 0, v: 1 },
        secondary: { h: 0, s: 0, v: 1 },
        background: { h: 0, s: 0, v: 1 }
    };

    function hexToHSV(hex) {
        hex = hex.replace('#', '');
        const r = parseInt(hex.substring(0, 2), 16) / 255;
        const g = parseInt(hex.substring(2, 4), 16) / 255;
        const b = parseInt(hex.substring(4, 6), 16) / 255;

        const max = Math.max(r, g, b), min = Math.min(r, g, b);
        const d = max - min;
        let h = 0, s = max === 0 ? 0 : d / max, v = max;

        if (d !== 0) {
            switch (max) {
                case r: h = ((g - b) / d + (g < b ? 6 : 0)) / 6; break;
                case g: h = ((b - r) / d + 2) / 6; break;
                case b: h = ((r - g) / d + 4) / 6; break;
            }
        }
        return { h: h * 360, s, v };
    }

    function hsvToHex(h, s, v) {
        h = h / 360;
        let r, g, b;
        const i = Math.floor(h * 6);
        const f = h * 6 - i;
        const p = v * (1 - s);
        const q = v * (1 - f * s);
        const t = v * (1 - (1 - f) * s);

        switch (i % 6) {
            case 0: r = v; g = t; b = p; break;
            case 1: r = q; g = v; b = p; break;
            case 2: r = p; g = v; b = t; break;
            case 3: r = p; g = q; b = v; break;
            case 4: r = t; g = p; b = v; break;
            case 5: r = v; g = p; b = q; break;
        }

        const toHex = c => {
            const hex = Math.round(c * 255).toString(16);
            return hex.length === 1 ? '0' + hex : hex;
        };
        return '#' + toHex(r) + toHex(g) + toHex(b);
    }

    function drawColorWheel(canvasId) {
        const canvas = document.getElementById(canvasId);
        const ctx = canvas.getContext('2d');
        const cx = canvas.width / 2;
        const cy = canvas.height / 2;
        const radius = Math.min(cx, cy) - 4;

        ctx.clearRect(0, 0, canvas.width, canvas.height);

        // Draw color wheel
        for (let angle = 0; angle < 360; angle += 0.5) {
            const startAngle = (angle - 0.5) * Math.PI / 180;
            const endAngle = (angle + 0.5) * Math.PI / 180;

            for (let r = 0; r <= radius; r += 1) {
                const s = r / radius;
                const color = hsvToHex(angle, s, 1);
                ctx.fillStyle = color;
                ctx.beginPath();
                ctx.arc(cx, cy, r + 1, startAngle, endAngle);
                ctx.arc(cx, cy, r, endAngle, startAngle, true);
                ctx.fill();
            }
        }

        // Draw border
        ctx.beginPath();
        ctx.arc(cx, cy, radius, 0, Math.PI * 2);
        ctx.strokeStyle = 'rgba(255,255,255,0.15)';
        ctx.lineWidth = 2;
        ctx.stroke();
    }

    function drawBrightnessBar(canvasId, hue, sat) {
        const canvas = document.getElementById(canvasId);
        const ctx = canvas.getContext('2d');
        const w = canvas.width;
        const h = canvas.height;

        ctx.clearRect(0, 0, w, h);

        const gradient = ctx.createLinearGradient(0, 0, 0, h);
        gradient.addColorStop(0, hsvToHex(hue, sat, 1));
        gradient.addColorStop(1, '#000000');
        ctx.fillStyle = gradient;
        ctx.beginPath();
        ctx.roundRect(0, 0, w, h, 6);
        ctx.fill();

        ctx.strokeStyle = 'rgba(255,255,255,0.15)';
        ctx.lineWidth = 1;
        ctx.beginPath();
        ctx.roundRect(0, 0, w, h, 6);
        ctx.stroke();
    }

    function updateCursor(type) {
        const canvas = document.getElementById('color-wheel-' + type);
        const cursor = document.getElementById('cursor-' + type);
        const cx = canvas.width / 2;
        const cy = canvas.height / 2;
        const radius = Math.min(cx, cy) - 4;

        const { h, s } = colorState[type];
        const angle = h * Math.PI / 180;
        const dist = s * radius;
        const x = cx + Math.cos(angle) * dist;
        const y = cy - Math.sin(angle) * dist;

        cursor.style.left = (x - 8) + 'px';
        cursor.style.top = (y - 8) + 'px';

        // Brightness cursor
        const bCursor = document.getElementById('brightness-cursor-' + type);
        const bCanvas = document.getElementById('brightness-bar-' + type);
        const bY = (1 - colorState[type].v) * bCanvas.height;
        bCursor.style.top = (bY - 4) + 'px';
    }

    function updateColorOutput(type) {
        const { h, s, v } = colorState[type];
        const hex = hsvToHex(h, s, v);

        document.getElementById('hex-' + type).value = hex.replace('#', '');
        document.getElementById('swatch-' + type).style.backgroundColor = hex;
        document.getElementById('input-' + type + '-color').value = hex;

        // Live preview
        applyLivePreview();
    }

    function applyLivePreview() {
        const primary = '#' + document.getElementById('hex-primary').value;
        const secondary = '#' + document.getElementById('hex-secondary').value;
        const background = '#' + document.getElementById('hex-background').value;

        const root = document.documentElement;
        root.style.setProperty('--primary-500', primary);
        root.style.setProperty('--primary-400', primary + 'cc');
        root.style.setProperty('--accent-500', secondary);
        root.style.setProperty('--accent-400', secondary + 'cc');
        
        // Background live preview is tricky with rgba color mix, but we can set the base solid colors:
        root.style.setProperty('--surface-bg', background);
        // We inject fake hex conversions for simplified live preview of the backgrounds
        root.style.setProperty('--surface-card', background + 'e6'); // ~90% opacity roughly
        root.style.setProperty('--surface-card-hover', background);
    }

    function initColorPicker(type, hexValue) {
        const hsv = hexToHSV(hexValue || '#10b981');
        colorState[type] = hsv;

        drawColorWheel('color-wheel-' + type);
        drawBrightnessBar('brightness-bar-' + type, hsv.h, hsv.s);
        updateCursor(type);
        updateColorOutput(type);

        // Wheel interaction
        const wheelCanvas = document.getElementById('color-wheel-' + type);
        const cx = wheelCanvas.width / 2;
        const cy = wheelCanvas.height / 2;
        const radius = Math.min(cx, cy) - 4;
        let wheelDragging = false;

        function handleWheelEvent(e) {
            const rect = wheelCanvas.getBoundingClientRect();
            const scaleX = wheelCanvas.width / rect.width;
            const scaleY = wheelCanvas.height / rect.height;
            const clientX = e.touches ? e.touches[0].clientX : e.clientX;
            const clientY = e.touches ? e.touches[0].clientY : e.clientY;
            const x = (clientX - rect.left) * scaleX - cx;
            const y = (clientY - rect.top) * scaleY - cy;
            const dist = Math.sqrt(x * x + y * y);

            if (dist <= radius) {
                let angle = Math.atan2(-y, x) * 180 / Math.PI;
                if (angle < 0) angle += 360;
                colorState[type].h = angle;
                colorState[type].s = Math.min(dist / radius, 1);

                drawBrightnessBar('brightness-bar-' + type, colorState[type].h, colorState[type].s);
                updateCursor(type);
                updateColorOutput(type);
            }
        }

        wheelCanvas.addEventListener('mousedown', e => { wheelDragging = true; handleWheelEvent(e); });
        wheelCanvas.addEventListener('touchstart', e => { e.preventDefault(); wheelDragging = true; handleWheelEvent(e); }, { passive: false });
        document.addEventListener('mousemove', e => { if (wheelDragging) handleWheelEvent(e); });
        document.addEventListener('touchmove', e => { if (wheelDragging) handleWheelEvent(e); }, { passive: false });
        document.addEventListener('mouseup', () => wheelDragging = false);
        document.addEventListener('touchend', () => wheelDragging = false);

        // Brightness bar interaction
        const bCanvas = document.getElementById('brightness-bar-' + type);
        let bDragging = false;

        function handleBrightnessEvent(e) {
            const rect = bCanvas.getBoundingClientRect();
            const scaleY = bCanvas.height / rect.height;
            const clientY = e.touches ? e.touches[0].clientY : e.clientY;
            const y = (clientY - rect.top) * scaleY;
            colorState[type].v = Math.max(0, Math.min(1, 1 - y / bCanvas.height));
            updateCursor(type);
            updateColorOutput(type);
        }

        bCanvas.addEventListener('mousedown', e => { bDragging = true; handleBrightnessEvent(e); });
        bCanvas.addEventListener('touchstart', e => { e.preventDefault(); bDragging = true; handleBrightnessEvent(e); }, { passive: false });
        document.addEventListener('mousemove', e => { if (bDragging) handleBrightnessEvent(e); });
        document.addEventListener('touchmove', e => { if (bDragging) handleBrightnessEvent(e); }, { passive: false });
        document.addEventListener('mouseup', () => bDragging = false);
        document.addEventListener('touchend', () => bDragging = false);

        // HEX input
        document.getElementById('hex-' + type).addEventListener('input', function() {
            let val = this.value.replace(/[^0-9a-fA-F]/g, '').substring(0, 6);
            this.value = val;
            if (val.length === 6) {
                const hsv = hexToHSV('#' + val);
                colorState[type] = hsv;
                drawBrightnessBar('brightness-bar-' + type, hsv.h, hsv.s);
                updateCursor(type);
                document.getElementById('swatch-' + type).style.backgroundColor = '#' + val;
                document.getElementById('input-' + type + '-color').value = '#' + val;
                applyLivePreview();
            }
        });
    }

    // Use color from history
    function useHistoryColor(hex) {
        // Show selector: which picker to apply?
        const choice = prompt('Terapkan ke warna apa?\n\nKetik: 1 untuk Primer, 2 untuk Sekunder, 3 untuk Background', '1');
        if (!choice) return;
        
        let type = 'primary';
        if (choice === '2') type = 'secondary';
        else if (choice === '3') type = 'background';

        const hsv = hexToHSV(hex);
        colorState[type] = hsv;
        drawColorWheel('color-wheel-' + type);
        drawBrightnessBar('brightness-bar-' + type, hsv.h, hsv.s);
        updateCursor(type);
        updateColorOutput(type);

        // Switch to warna tab if not active
        switchTab('warna');
    }

    // Auto-dismiss success alert
    setTimeout(() => {
        const alert = document.getElementById('setting-alert');
        if (alert) alert.style.opacity = '0';
        setTimeout(() => { if (alert) alert.remove(); }, 300);
    }, 4000);
</script>
@endsection
