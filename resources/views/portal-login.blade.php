<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk Portal Pengelola - Klik Solusi</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            dark: '#1E1E2D',
                            darkHover: '#11111B',
                            canvas: '#F8F9FA',
                            surface: '#FFFFFF',
                            subtle: '#F1F5F9',
                            border: '#E2E8F0',
                            borderStrong: '#CBD5E1',
                            text: '#1E1E2D',
                            secondary: '#475569',
                            muted: '#64748B',
                            infoBg: '#EFF6FF',
                            infoText: '#1D4ED8',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            background-color: #F8F9FA;
            color: #1E1E2D;
        }
        a[href], button:not(:disabled), label[for], input[type="checkbox"]:not(:disabled) { cursor: pointer; }
        button:disabled { cursor: not-allowed; }
        :focus-visible { outline: 2px solid #1E1E2D; outline-offset: 2px; }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: 0.01ms !important;
                transition-duration: 0.01ms !important;
                scroll-behavior: auto !important;
            }
        }
    </style>
</head>
<body class="min-h-screen flex flex-col antialiased bg-brand-canvas text-brand-text overflow-x-hidden">
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-[100] focus:px-4 focus:py-2 focus:bg-brand-dark focus:text-white focus:rounded-lg focus:text-sm focus:font-semibold">
        Langsung ke formulir masuk
    </a>

    <!-- PORTAL HEADER -->
    <header class="bg-brand-surface border-b border-brand-border">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 sm:h-[72px] flex items-center justify-between gap-3">
            <div class="flex items-center gap-3 min-w-0">
                <a href="/" class="flex items-center gap-2.5 shrink-0 rounded-lg py-1">
                    <span class="w-9 h-9 rounded-xl bg-brand-dark flex items-center justify-center text-white" aria-hidden="true">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon>
                        </svg>
                    </span>
                    <span class="text-lg font-bold tracking-tight text-brand-dark">Klik Solusi</span>
                </a>
                <span class="hidden sm:inline-flex items-center px-2.5 py-1 rounded-lg bg-brand-infoBg text-brand-infoText text-[11px] font-bold tracking-wide uppercase">
                    Portal Pengelola
                </span>
            </div>

            <a href="/" class="min-h-[44px] px-3 py-2 rounded-lg text-xs sm:text-sm font-medium text-brand-secondary hover:text-brand-dark hover:bg-brand-subtle inline-flex items-center gap-1.5 transition-colors shrink-0">
                <span aria-hidden="true">&larr;</span>
                <span>Kembali ke Beranda Pengunjung</span>
            </a>
        </div>
    </header>

    <!-- LOGIN CARD -->
    <main id="main-content" class="flex-1 flex items-center justify-center py-8 sm:py-12 px-4 sm:px-6">
        <div class="w-full max-w-md bg-brand-surface rounded-2xl border border-brand-border p-6 sm:p-8 shadow-sm">
            <span class="w-11 h-11 rounded-xl bg-brand-infoBg text-brand-infoText inline-flex items-center justify-center mb-4" aria-hidden="true">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                    <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                </svg>
            </span>

            <h1 class="text-xl sm:text-2xl font-extrabold tracking-tight text-brand-dark">
                Masuk Portal Pengelola
            </h1>
            <p class="mt-1 text-xs sm:text-sm text-brand-secondary">
                Khusus administrator dan relawan digital terdaftar KlikSolusi.
            </p>

            <form id="portal-login-form" action="{{ route('portal-login.submit') }}" method="POST" class="mt-6 space-y-4" novalidate>
                @csrf
                @if (session('error'))
                    <p class="p-3 rounded-xl bg-red-50 border border-red-200 text-xs text-red-700 font-medium" role="alert">{{ session('error') }}</p>
                @endif
                <div>
                    <label for="login-email" class="block text-xs sm:text-sm font-bold text-brand-dark mb-1.5">
                        Alamat Email Terdaftar <span class="text-red-700" aria-hidden="true">*</span>
                    </label>
                    <div class="relative">
                        <svg class="w-4 h-4 text-brand-muted absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                            <polyline points="22,6 12,13 2,6"></polyline>
                        </svg>
                        <input
                            type="email"
                            id="login-email"
                            name="email"
                            value="{{ old('email') }}"
                            autocomplete="email"
                            required
                            placeholder="nama@kliksolusi.id"
                            class="w-full min-h-[44px] pl-10 pr-3.5 py-2.5 rounded-xl bg-brand-canvas border border-brand-border text-sm text-brand-dark placeholder-brand-muted focus:border-brand-dark focus:bg-brand-surface focus:outline-none"
                        >
                    </div>
                    <p id="err-email" class="hidden mt-1.5 text-xs text-red-700 font-medium" role="alert">Masukkan alamat email yang valid.</p>
                    @error('email')
                        <p class="mt-1.5 text-xs text-red-700 font-medium" role="alert">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="login-password" class="block text-xs sm:text-sm font-bold text-brand-dark mb-1.5">
                        Kata Sandi <span class="text-red-700" aria-hidden="true">*</span>
                    </label>
                    <div class="relative">
                        <svg class="w-4 h-4 text-brand-muted absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                            <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                        </svg>
                        <input
                            type="password"
                            id="login-password"
                            name="password"
                            autocomplete="current-password"
                            required
                            placeholder="Masukkan kata sandi"
                            class="w-full min-h-[44px] pl-10 pr-11 py-2.5 rounded-xl bg-brand-canvas border border-brand-border text-sm text-brand-dark placeholder-brand-muted focus:border-brand-dark focus:bg-brand-surface focus:outline-none"
                        >
                        <button
                            type="button"
                            id="toggle-password"
                            aria-label="Tampilkan kata sandi"
                            aria-pressed="false"
                            class="absolute right-1.5 top-1/2 -translate-y-1/2 w-9 h-9 rounded-lg hover:bg-brand-subtle text-brand-muted hover:text-brand-dark inline-flex items-center justify-center transition-colors"
                        >
                            <svg id="eye-show" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                            <svg id="eye-hide" class="w-4 h-4 hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"></path>
                                <path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"></path>
                                <line x1="1" y1="1" x2="23" y2="23"></line>
                            </svg>
                        </button>
                    </div>
                    <p id="err-password" class="hidden mt-1.5 text-xs text-red-700 font-medium" role="alert">Kata sandi wajib diisi (minimal 6 karakter).</p>
                </div>

                <div class="flex items-center justify-between gap-2 text-xs">
                    <label class="inline-flex items-center gap-2 text-brand-secondary font-medium min-h-[36px]">
                        <input type="checkbox" id="remember-me" class="w-4 h-4 rounded border-brand-borderStrong accent-brand-dark">
                        <span>Ingat sesi login saya</span>
                    </label>
                    <button type="button" id="forgot-btn" class="font-semibold text-brand-infoText hover:underline underline-offset-4 min-h-[36px] px-1">
                        Lupa kata sandi?
                    </button>
                </div>

                <p id="login-notice" class="hidden p-3 rounded-xl bg-brand-subtle border border-brand-border text-xs text-brand-dark leading-relaxed" role="status" aria-live="polite"></p>

                <div id="portal-shortcuts" class="hidden grid grid-cols-1 sm:grid-cols-2 gap-2">
                    <a href="/admin/dashboard" class="min-h-[40px] px-3 py-2 rounded-xl border border-brand-borderStrong bg-brand-surface hover:bg-brand-subtle text-xs font-semibold text-brand-dark inline-flex items-center justify-center transition-colors">
                        Buka Dashboard Admin
                    </a>
                    <a href="/relawan/tiket" class="min-h-[40px] px-3 py-2 rounded-xl border border-brand-borderStrong bg-brand-surface hover:bg-brand-subtle text-xs font-semibold text-brand-dark inline-flex items-center justify-center transition-colors">
                        Buka Panel Relawan
                    </a>
                </div>

                <button
                    type="submit"
                    class="w-full min-h-[48px] px-5 py-3 rounded-xl bg-brand-dark hover:bg-brand-darkHover text-white text-sm font-semibold inline-flex items-center justify-center gap-2 transition-colors"
                >
                    <span>Masuk ke Dashboard Pengelola</span>
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                        <polyline points="12 5 19 12 12 19"></polyline>
                    </svg>
                </button>
            </form>

            <div class="my-5 flex items-center gap-3 text-[11px] font-semibold text-brand-muted uppercase tracking-wider">
                <span class="flex-1 h-px bg-brand-border"></span>
                <span>Atau</span>
                <span class="flex-1 h-px bg-brand-border"></span>
            </div>

            <a href="/" class="w-full min-h-[44px] px-4 py-2.5 rounded-xl border border-brand-borderStrong bg-brand-canvas hover:bg-brand-subtle text-brand-dark text-xs sm:text-sm font-semibold inline-flex items-center justify-center gap-2 transition-colors">
                <span aria-hidden="true">&larr;</span>
                <span>Kembali ke Beranda Utama KlikSolusi</span>
            </a>

            <p class="mt-5 text-center text-[11px] text-brand-muted">
                Akses portal terbatas untuk administrator dan relawan digital terdaftar.
            </p>
        </div>
    </main>

    <!-- FOOTER -->
    <footer class="py-5 px-4 text-center text-xs text-brand-muted">
        &copy; 2026 PT Solusi Digital Indonesia. Hak Akses Dibatasi untuk Staf &amp; Relawan Resmi.
    </footer>

    <script>
        (function () {
            const form = document.getElementById('portal-login-form');
            const emailInput = document.getElementById('login-email');
            const passwordInput = document.getElementById('login-password');
            const errEmail = document.getElementById('err-email');
            const errPassword = document.getElementById('err-password');
            const loginNotice = document.getElementById('login-notice');
            const toggleBtn = document.getElementById('toggle-password');
            const eyeShow = document.getElementById('eye-show');
            const eyeHide = document.getElementById('eye-hide');
            const forgotBtn = document.getElementById('forgot-btn');

            toggleBtn.addEventListener('click', function () {
                const isPassword = passwordInput.type === 'password';
                passwordInput.type = isPassword ? 'text' : 'password';
                toggleBtn.setAttribute('aria-pressed', String(isPassword));
                toggleBtn.setAttribute('aria-label', isPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
                eyeShow.classList.toggle('hidden', isPassword);
                eyeHide.classList.toggle('hidden', !isPassword);
            });

            forgotBtn.addEventListener('click', function () {
                loginNotice.textContent = 'Untuk pengaturan ulang kata sandi akun relawan atau admin, hubungi koordinator tim KlikSolusi.';
                loginNotice.classList.remove('hidden');
            });

            form.addEventListener('submit', function (event) {
                const emailVal = emailInput.value.trim();
                const passVal = passwordInput.value;
                const emailValid = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailVal);
                const passValid = passVal.length >= 6;

                errEmail.classList.toggle('hidden', emailValid);
                errPassword.classList.toggle('hidden', passValid);

                if (!emailValid || !passValid) {
                    event.preventDefault();
                    loginNotice.classList.add('hidden');
                }
            });
        })();
    </script>
</body>
</html>
