@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="login-wrapper">
    {{-- Animated background particles --}}
    <div class="bg-particles">
        <div class="particle particle-1"></div>
        <div class="particle particle-2"></div>
        <div class="particle particle-3"></div>
        <div class="particle particle-4"></div>
        <div class="particle particle-5"></div>
        <div class="particle particle-6"></div>
    </div>

    <div class="login-container">
        {{-- Left side - Branding --}}
        <div class="login-brand">
            <div class="brand-content">
                <div class="brand-icon">
                    @if(isset($appSettings) && $appSettings['logo_url'])
                        <img src="{{ $appSettings['logo_url'] }}" alt="Logo" class="brand-logo-img">
                    @else
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="brand-svg">
                            <path d="M12 2L2 7l10 5 10-5-10-5z"/>
                            <path d="M2 17l10 5 10-5"/>
                            <path d="M2 12l10 5 10-5"/>
                        </svg>
                    @endif
                </div>
                <h1 class="brand-title">QurbanKu</h1>
                <p class="brand-subtitle">Sistem Informasi Manajemen Qurban</p>
                <div class="brand-divider"></div>
                <p class="brand-desc">Kelola seluruh urusan qurban dengan mudah, terstruktur, dan efisien dalam satu platform terpadu.</p>

                <div class="brand-features">
                    <div class="feature-item">
                        <div class="feature-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                        </div>
                        <span>Manajemen Peserta</span>
                    </div>
                    <div class="feature-item">
                        <div class="feature-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
                        </div>
                        <span>Laporan Lengkap</span>
                    </div>
                    <div class="feature-item">
                        <div class="feature-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                        </div>
                        <span>Aman & Terpercaya</span>
                    </div>
                </div>
            </div>
            <div class="brand-footer">
                <p>&copy; {{ date('Y') }} SIM Qurban. All rights reserved.</p>
            </div>
        </div>

        {{-- Right side - Login Form --}}
        <div class="login-form-wrapper">
            <div class="login-form-inner">
                <div class="form-header">
                    {{-- Mobile logo --}}
                    <div class="mobile-logo">
                        @if(isset($appSettings) && $appSettings['logo_url'])
                            <img src="{{ $appSettings['logo_url'] }}" alt="Logo" class="mobile-logo-img">
                        @else
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="mobile-logo-svg">
                                <path d="M12 2L2 7l10 5 10-5-10-5z"/>
                                <path d="M2 17l10 5 10-5"/>
                                <path d="M2 12l10 5 10-5"/>
                            </svg>
                        @endif
                        <span class="mobile-logo-text">SIM Qurban</span>
                    </div>
                    <h2 class="form-title">Selamat Datang</h2>
                    <p class="form-subtitle">Masukkan kredensial Anda untuk mengakses dashboard</p>
                </div>

                @if ($errors->any())
                <div class="alert-error" id="login-error-alert">
                    <div class="alert-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
                    </div>
                    <div class="alert-content">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                </div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="login-form" id="login-form">
                    @csrf

                    <div class="form-group">
                        <label for="email" class="form-label">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
                            Email
                        </label>
                        <div class="input-wrapper">
                            <input
                                type="email"
                                id="email"
                                name="email"
                                value="{{ old('email') }}"
                                placeholder="Masukkan alamat email"
                                required
                                autofocus
                                autocomplete="email"
                                class="form-input @error('email') input-error @enderror"
                            >
                            <div class="input-focus-ring"></div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="password" class="form-label">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="11" x="3" y="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                            Password
                        </label>
                        <div class="input-wrapper">
                            <input
                                type="password"
                                id="password"
                                name="password"
                                placeholder="Masukkan password"
                                required
                                autocomplete="current-password"
                                class="form-input"
                            >
                            <button type="button" class="toggle-password" id="toggle-password" onclick="togglePassword()">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" id="eye-icon"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" id="eye-off-icon" style="display:none"><path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"/><path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"/><path d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61"/><line x1="2" x2="22" y1="2" y2="22"/></svg>
                            </button>
                            <div class="input-focus-ring"></div>
                        </div>
                    </div>

                    <div class="form-options">
                        <label class="remember-label" for="remember">
                            <input type="checkbox" id="remember" name="remember" class="remember-checkbox">
                            <span class="custom-checkbox"></span>
                            <span>Ingat saya</span>
                        </label>
                    </div>

                    <button type="submit" class="btn-login" id="btn-login">
                        <span class="btn-text">Masuk</span>
                        <span class="btn-loader" style="display:none">
                            <svg class="spinner" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><circle class="spinner-circle" cx="12" cy="12" r="10" fill="none" stroke-width="3"/></svg>
                        </span>
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="btn-arrow"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                    </button>
                </form>

                <div class="demo-accounts">
                    <p class="demo-title">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4"/><path d="M12 8h.01"/></svg>
                        Akun Demo
                    </p>
                    <div class="demo-list">
                        <button type="button" class="demo-btn" onclick="fillDemo('admin@simqurban.com', 'password')">
                            <span class="demo-role demo-admin">Admin</span>
                        </button>
                        <button type="button" class="demo-btn" onclick="fillDemo('panitia@simqurban.com', 'password')">
                            <span class="demo-role demo-panitia">Panitia</span>
                        </button>
                        <button type="button" class="demo-btn" onclick="fillDemo('petugas@simqurban.com', 'password')">
                            <span class="demo-role demo-petugas">Petugas</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function togglePassword() {
        const input = document.getElementById('password');
        const eyeIcon = document.getElementById('eye-icon');
        const eyeOffIcon = document.getElementById('eye-off-icon');

        if (input.type === 'password') {
            input.type = 'text';
            eyeIcon.style.display = 'none';
            eyeOffIcon.style.display = 'block';
        } else {
            input.type = 'password';
            eyeIcon.style.display = 'block';
            eyeOffIcon.style.display = 'none';
        }
    }

    function fillDemo(email, password) {
        const emailInput = document.getElementById('email');
        const passwordInput = document.getElementById('password');

        // Animate the fill
        emailInput.value = '';
        passwordInput.value = '';

        emailInput.classList.add('input-filling');
        passwordInput.classList.add('input-filling');

        setTimeout(() => {
            emailInput.value = email;
            passwordInput.value = password;
            emailInput.classList.remove('input-filling');
            passwordInput.classList.remove('input-filling');
        }, 200);
    }

    // Form submit loading state
    document.getElementById('login-form').addEventListener('submit', function() {
        const btn = document.getElementById('btn-login');
        btn.classList.add('btn-loading');
        btn.querySelector('.btn-text').style.display = 'none';
        btn.querySelector('.btn-arrow').style.display = 'none';
        btn.querySelector('.btn-loader').style.display = 'flex';
    });
</script>
@endsection
