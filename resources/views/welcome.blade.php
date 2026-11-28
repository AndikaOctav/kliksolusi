<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Klik Solusi - Pusat Panduan Teknologi Digital Sehari-hari</title>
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
                            banner: '#F3F4F9',
                            border: '#E2E8F0',
                            borderStrong: '#CBD5E1',
                            text: '#1E1E2D',
                            secondary: '#475569',
                            muted: '#64748B',
                            successBg: '#ECFDF5',
                            successText: '#047857',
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

        a[href],
        button:not(:disabled),
        summary,
        select:not(:disabled),
        label[for],
        [role="button"] {
            cursor: pointer;
        }

        button:disabled,
        select:disabled {
            cursor: not-allowed;
        }

        :focus-visible {
            outline: 2px solid #1E1E2D;
            outline-offset: 2px;
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
                scroll-behavior: auto !important;
            }
        }
    </style>
</head>
<body class="min-h-screen flex flex-col antialiased bg-brand-canvas text-brand-text overflow-x-hidden">
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-[100] focus:px-4 focus:py-2 focus:bg-brand-dark focus:text-white focus:rounded-lg focus:text-sm focus:font-semibold">
        Langsung ke konten utama
    </a>

    <!-- NAVBAR -->
    <header class="bg-brand-surface border-b border-brand-border sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 sm:h-[72px] flex items-center justify-between gap-4">
            <a href="/" class="flex items-center gap-3 shrink-0 rounded-lg py-1">
                <span class="w-9 h-9 rounded-xl bg-brand-dark flex items-center justify-center text-white" aria-hidden="true">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon>
                    </svg>
                </span>
                <span class="text-lg sm:text-xl font-bold tracking-tight text-brand-dark">Klik Solusi</span>
            </a>

            <!-- Desktop Navigation -->
            <nav class="hidden md:flex items-center gap-7 text-sm" aria-label="Navigasi utama">
                <a href="/" aria-current="page" class="relative py-2 font-bold text-brand-dark">
                    Beranda
                    <span class="absolute left-0 right-0 -bottom-0.5 h-0.5 bg-brand-dark rounded-full" aria-hidden="true"></span>
                </a>
                <a href="#panduan-populer" class="py-2 font-medium text-brand-secondary hover:text-brand-dark transition-colors">
                    Katalog Panduan
                </a>
                <a href="/tanya-relawan" class="py-2 font-medium text-brand-secondary hover:text-brand-dark transition-colors">
                    Tanya Relawan
                </a>
                <a href="/tentang" class="py-2 font-medium text-brand-secondary hover:text-brand-dark transition-colors">
                    Tentang KlikSolusi
                </a>
            </nav>

            <!-- Mobile Menu Toggle -->
            <button
                type="button"
                id="mobile-menu-btn"
                class="md:hidden inline-flex items-center justify-center w-11 h-11 rounded-xl border border-brand-border bg-brand-surface text-brand-dark hover:bg-brand-subtle transition-colors"
                aria-expanded="false"
                aria-controls="mobile-menu"
                aria-label="Buka menu navigasi"
            >
                <svg id="menu-icon-open" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <line x1="3" y1="6" x2="21" y2="6"></line>
                    <line x1="3" y1="12" x2="21" y2="12"></line>
                    <line x1="3" y1="18" x2="21" y2="18"></line>
                </svg>
                <svg id="menu-icon-close" class="w-5 h-5 hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <line x1="18" y1="6" x2="6" y2="18"></line>
                    <line x1="6" y1="6" x2="18" y2="18"></line>
                </svg>
            </button>
        </div>

        <!-- Mobile Navigation Panel -->
        <nav id="mobile-menu" class="hidden md:hidden border-t border-brand-border bg-brand-surface px-4 py-3 space-y-1" aria-label="Navigasi seluler">
            <a href="/" aria-current="page" class="flex items-center min-h-[44px] px-3 rounded-lg bg-brand-subtle text-brand-dark font-bold text-sm">
                Beranda
            </a>
            <a href="#panduan-populer" class="mobile-nav-link flex items-center min-h-[44px] px-3 rounded-lg text-brand-secondary hover:bg-brand-subtle hover:text-brand-dark font-medium text-sm transition-colors">
                Katalog Panduan
            </a>
            <a href="/tanya-relawan" class="flex items-center min-h-[44px] px-3 rounded-lg text-brand-secondary hover:bg-brand-subtle hover:text-brand-dark font-medium text-sm transition-colors">
                Tanya Relawan
            </a>
            <a href="/tentang" class="flex items-center min-h-[44px] px-3 rounded-lg text-brand-secondary hover:bg-brand-subtle hover:text-brand-dark font-medium text-sm transition-colors">
                Tentang KlikSolusi
            </a>
        </nav>
    </header>

    <main id="main-content" class="flex-1">
        <!-- HERO & SEARCH -->
        <section class="pt-8 sm:pt-10 lg:pt-12 pb-6 sm:pb-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <h1 class="text-2xl sm:text-3xl lg:text-[34px] font-extrabold tracking-tight text-brand-dark leading-snug">
                    Ada Kendala Teknologi Hari Ini? Cari Solusinya di Sini
                </h1>
                <p class="mt-2 text-sm sm:text-base text-brand-secondary max-w-3xl leading-relaxed">
                    Pusat panduan digital praktis, bergambar, dan gratis untuk membantu aktivitas digital sehari-hari.
                </p>

                <!-- Search Form -->
                <form id="search-form" action="/hasil-pencarian" method="GET" class="mt-6" novalidate>
                    <label for="search-input" class="sr-only">Cari panduan atau kendala teknologi Anda</label>
                    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2 sm:gap-3 p-2 bg-brand-surface rounded-2xl border border-brand-border focus-within:border-brand-dark transition-colors">
                        <div class="flex items-center flex-1 min-w-0 px-3 py-1.5 sm:py-2">
                            <svg class="w-5 h-5 text-brand-muted shrink-0 mr-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="11" cy="11" r="8"></circle>
                                <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                            </svg>
                            <input
                                type="search"
                                id="search-input"
                                name="q"
                                autocomplete="off"
                                placeholder="Ketik masalah Anda (misal: Ubah ke PDF, Memori HP Penuh)..."
                                class="w-full min-w-0 bg-transparent text-sm sm:text-base text-brand-dark placeholder-brand-muted focus:outline-none"
                            >
                        </div>
                        <button
                            type="submit"
                            class="min-h-[44px] px-6 py-2.5 bg-brand-dark hover:bg-brand-darkHover active:scale-[0.99] text-white text-sm font-semibold rounded-xl inline-flex items-center justify-center gap-2 transition-colors shrink-0"
                        >
                            <span>Cari Solusi</span>
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <line x1="5" y1="12" x2="19" y2="12"></line>
                                <polyline points="12 5 19 12 12 19"></polyline>
                            </svg>
                        </button>
                    </div>

                    <!-- Inline Search Error State -->
                    <p id="search-error" class="hidden mt-2 text-xs sm:text-sm text-red-700 flex items-center gap-1.5" role="alert">
                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="10"></circle>
                            <line x1="12" y1="8" x2="12" y2="12"></line>
                            <line x1="12" y1="16" x2="12.01" y2="16"></line>
                        </svg>
                        <span>Masukkan kata kunci kendala terlebih dahulu, atau pilih topik cepat di bawah.</span>
                    </p>
                </form>

                <!-- Quick Search Chips -->
                <div class="mt-4 flex flex-wrap items-center gap-2">
                    <span class="text-xs font-medium text-brand-muted mr-1">Pencarian Cepat:</span>
                    <button type="button" data-quick-query="PDF" class="quick-chip min-h-[36px] px-3.5 py-1.5 rounded-full bg-brand-subtle hover:bg-slate-200 text-brand-secondary text-xs font-medium transition-colors">
                        Ubah Dokumen ke PDF
                    </button>
                    <button type="button" data-quick-query="Email" class="quick-chip min-h-[36px] px-3.5 py-1.5 rounded-full bg-brand-subtle hover:bg-slate-200 text-brand-secondary text-xs font-medium transition-colors">
                        Kirim File Email
                    </button>
                    <button type="button" data-quick-query="Memori HP" class="quick-chip min-h-[36px] px-3.5 py-1.5 rounded-full bg-brand-subtle hover:bg-slate-200 text-brand-secondary text-xs font-medium transition-colors">
                        Kelola Penyimpanan HP
                    </button>
                    <button type="button" data-quick-query="Google Drive" class="quick-chip min-h-[36px] px-3.5 py-1.5 rounded-full bg-brand-subtle hover:bg-slate-200 text-brand-secondary text-xs font-medium transition-colors">
                        Google Drive
                    </button>
                    <button type="button" data-quick-query="Google Forms" class="quick-chip min-h-[36px] px-3.5 py-1.5 rounded-full bg-brand-subtle hover:bg-slate-200 text-brand-secondary text-xs font-medium transition-colors">
                        Google Forms
                    </button>
                    <button type="button" data-quick-query="Paspor" class="quick-chip min-h-[36px] px-3.5 py-1.5 rounded-full bg-brand-subtle hover:bg-slate-200 text-brand-secondary text-xs font-medium transition-colors">
                        Layanan Publik Digital
                    </button>
                </div>
            </div>
        </section>

        <!-- KATEGORI PERMASALAHAN -->
        <section class="py-4 sm:py-6" aria-labelledby="heading-kategori">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between gap-4 mb-4">
                    <h2 id="heading-kategori" class="text-base sm:text-lg font-bold text-brand-dark">
                        Jelajahi Berdasarkan Kategori Permasalahan
                    </h2>
                    <button
                        type="button"
                        id="reset-filter-top"
                        class="hidden text-xs font-semibold text-brand-dark underline underline-offset-4 hover:text-brand-secondary min-h-[36px] px-2"
                    >
                        Tampilkan Semua
                    </button>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 sm:gap-4">
                    <button
                        type="button"
                        data-category="Dokumen & Office"
                        aria-pressed="false"
                        class="category-card text-left p-4 rounded-xl bg-brand-surface border border-brand-border hover:border-brand-borderStrong transition-colors flex flex-col justify-between min-h-[120px]"
                    >
                        <span class="w-9 h-9 rounded-lg bg-brand-subtle text-brand-dark inline-flex items-center justify-center mb-3" aria-hidden="true">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                <polyline points="14 2 14 8 20 8"></polyline>
                                <line x1="16" y1="13" x2="8" y2="13"></line>
                                <line x1="16" y1="17" x2="8" y2="17"></line>
                            </svg>
                        </span>
                        <div>
                            <span class="block text-sm font-bold text-brand-dark">Dokumen &amp; Office</span>
                            <span class="mt-1 block text-xs text-brand-muted leading-relaxed">Konversi PDF, kompres file Word, edit lembar kerja.</span>
                        </div>
                    </button>

                    <button
                        type="button"
                        data-category="Perangkat & HP"
                        aria-pressed="false"
                        class="category-card text-left p-4 rounded-xl bg-brand-surface border border-brand-border hover:border-brand-borderStrong transition-colors flex flex-col justify-between min-h-[120px]"
                    >
                        <span class="w-9 h-9 rounded-lg bg-brand-subtle text-brand-dark inline-flex items-center justify-center mb-3" aria-hidden="true">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="5" y="2" width="14" height="20" rx="2" ry="2"></rect>
                                <line x1="12" y1="18" x2="12.01" y2="18"></line>
                            </svg>
                        </span>
                        <div>
                            <span class="block text-sm font-bold text-brand-dark">Perangkat &amp; HP</span>
                            <span class="mt-1 block text-xs text-brand-muted leading-relaxed">Penyimpanan Android, setelan WiFi, pembaruan aplikasi.</span>
                        </div>
                    </button>

                    <button
                        type="button"
                        data-category="Penyimpanan & Cloud"
                        aria-pressed="false"
                        class="category-card text-left p-4 rounded-xl bg-brand-surface border border-brand-border hover:border-brand-borderStrong transition-colors flex flex-col justify-between min-h-[120px]"
                    >
                        <span class="w-9 h-9 rounded-lg bg-brand-subtle text-brand-dark inline-flex items-center justify-center mb-3" aria-hidden="true">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"></path>
                            </svg>
                        </span>
                        <div>
                            <span class="block text-sm font-bold text-brand-dark">Penyimpanan &amp; Cloud</span>
                            <span class="mt-1 block text-xs text-brand-muted leading-relaxed">Google Drive, iCloud, kelola foto &amp; backup data.</span>
                        </div>
                    </button>

                    <button
                        type="button"
                        data-category="Komunikasi & Email"
                        aria-pressed="false"
                        class="category-card text-left p-4 rounded-xl bg-brand-surface border border-brand-border hover:border-brand-borderStrong transition-colors flex flex-col justify-between min-h-[120px]"
                    >
                        <span class="w-9 h-9 rounded-lg bg-brand-subtle text-brand-dark inline-flex items-center justify-center mb-3" aria-hidden="true">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                                <polyline points="22,6 12,13 2,6"></polyline>
                            </svg>
                        </span>
                        <div>
                            <span class="block text-sm font-bold text-brand-dark">Komunikasi &amp; Email</span>
                            <span class="mt-1 block text-xs text-brand-muted leading-relaxed">Kirim lampiran besar, WhatsApp backup, kontak.</span>
                        </div>
                    </button>

                    <button
                        type="button"
                        data-category="Layanan Publik Digital"
                        aria-pressed="false"
                        class="category-card text-left p-4 rounded-xl bg-brand-surface border border-brand-border hover:border-brand-borderStrong transition-colors flex flex-col justify-between min-h-[120px] sm:col-span-2 lg:col-span-1"
                    >
                        <span class="w-9 h-9 rounded-lg bg-brand-subtle text-brand-dark inline-flex items-center justify-center mb-3" aria-hidden="true">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M3 21h18"></path>
                                <path d="M5 21V7l8-4v18"></path>
                                <path d="M19 21V11l-6-4"></path>
                                <path d="M9 9v.01"></path>
                                <path d="M9 12v.01"></path>
                                <path d="M9 15v.01"></path>
                                <path d="M9 18v.01"></path>
                            </svg>
                        </span>
                        <div>
                            <span class="block text-sm font-bold text-brand-dark">Layanan Publik Digital</span>
                            <span class="mt-1 block text-xs text-brand-muted leading-relaxed">Aplikasi M-Paspor, BPJS, pembayaran &amp; tagihan.</span>
                        </div>
                    </button>
                </div>
            </div>
        </section>

        <!-- PANDUAN PALING SERING DICARI -->
        <section id="panduan-populer" class="py-6 sm:py-8" aria-labelledby="heading-panduan">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2 mb-5">
                    <div>
                        <h2 id="heading-panduan" class="text-base sm:text-lg font-bold text-brand-dark">
                            Panduan Paling Sering Dicari
                        </h2>
                        <p id="guides-subtitle" class="mt-1 text-xs sm:text-sm text-brand-muted">
                            Tutorial langkah demi langkah terpopuler yang disusun ringkas dan mudah diikuti.
                        </p>
                    </div>
                    <p id="filter-status" class="text-xs font-medium text-brand-secondary" aria-live="polite"></p>
                </div>

                <!-- Loading State -->
                <div id="guides-loading" class="hidden py-10 text-center text-sm text-brand-secondary" role="status" aria-live="polite">
                    Memuat panduan yang sesuai...
                </div>

                <!-- Guides Grid -->
                <div id="guides-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-5">
                    <!-- Card 1 -->
                    <a
                        href="/panduan/ubah-dokumen-word-ke-pdf"
                        data-guide-card
                        data-category="Dokumen & Office"
                        data-keywords="ubah dokumen word menjadi pdf tanpa aplikasi tambahan konversi cetak"
                        class="group flex flex-col justify-between bg-brand-surface rounded-2xl border border-brand-border hover:border-brand-borderStrong hover:shadow-sm transition-all p-4"
                    >
                        <div>
                            <div class="h-28 rounded-xl bg-brand-subtle p-3.5 flex items-start justify-between">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-brand-surface text-[11px] font-semibold text-brand-secondary border border-brand-border">
                                    Dokumen &amp; Office
                                </span>
                                <svg class="w-5 h-5 text-brand-muted mt-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                    <polyline points="14 2 14 8 20 8"></polyline>
                                </svg>
                            </div>
                            <h3 class="mt-3.5 text-sm sm:text-[15px] font-bold text-brand-dark leading-snug group-hover:underline underline-offset-4">
                                Cara Mengubah Dokumen Word Menjadi PDF Tanpa Aplikasi Tambahan
                            </h3>
                        </div>
                        <div class="mt-5 pt-3 border-t border-slate-100 flex items-center justify-between gap-2 text-xs">
                            <span class="text-brand-muted font-medium">Estimasi: 3 Menit</span>
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-brand-successBg text-brand-successText font-semibold">
                                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <polyline points="20 6 9 17 4 12"></polyline>
                                </svg>
                                <span>Langkah Bergambar</span>
                            </span>
                        </div>
                    </a>

                    <!-- Card 2 -->
                    <a
                        href="/panduan/mengatasi-memori-hp-penuh"
                        data-guide-card
                        data-category="Perangkat & HP"
                        data-keywords="mengatasi memori hp penuh terus padahal galeri foto sudah bersih penyimpanan android cache"
                        class="group flex flex-col justify-between bg-brand-surface rounded-2xl border border-brand-border hover:border-brand-borderStrong hover:shadow-sm transition-all p-4"
                    >
                        <div>
                            <div class="h-28 rounded-xl bg-brand-subtle p-3.5 flex items-start justify-between">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-brand-surface text-[11px] font-semibold text-brand-secondary border border-brand-border">
                                    Perangkat &amp; HP
                                </span>
                                <svg class="w-5 h-5 text-brand-muted mt-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect x="5" y="2" width="14" height="20" rx="2" ry="2"></rect>
                                    <line x1="12" y1="18" x2="12.01" y2="18"></line>
                                </svg>
                            </div>
                            <h3 class="mt-3.5 text-sm sm:text-[15px] font-bold text-brand-dark leading-snug group-hover:underline underline-offset-4">
                                Mengatasi Memori HP Penuh Terus Padahal Galeri Foto Sudah Bersih
                            </h3>
                        </div>
                        <div class="mt-5 pt-3 border-t border-slate-100 flex items-center justify-between gap-2 text-xs">
                            <span class="text-brand-muted font-medium">Estimasi: 4 Menit</span>
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-brand-successBg text-brand-successText font-semibold">
                                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <polyline points="20 6 9 17 4 12"></polyline>
                                </svg>
                                <span>Langkah Bergambar</span>
                            </span>
                        </div>
                    </a>

                    <!-- Card 3 -->
                    <a
                        href="/panduan/kirim-berkas-email-besar"
                        data-guide-card
                        data-category="Komunikasi & Email"
                        data-keywords="langkah aman mengirim berkas lebih dari 25 mb melalui email lampiran gmail google drive"
                        class="group flex flex-col justify-between bg-brand-surface rounded-2xl border border-brand-border hover:border-brand-borderStrong hover:shadow-sm transition-all p-4"
                    >
                        <div>
                            <div class="h-28 rounded-xl bg-brand-subtle p-3.5 flex items-start justify-between">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-brand-surface text-[11px] font-semibold text-brand-secondary border border-brand-border">
                                    Komunikasi &amp; Email
                                </span>
                                <svg class="w-5 h-5 text-brand-muted mt-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                                    <polyline points="22,6 12,13 2,6"></polyline>
                                </svg>
                            </div>
                            <h3 class="mt-3.5 text-sm sm:text-[15px] font-bold text-brand-dark leading-snug group-hover:underline underline-offset-4">
                                Langkah Aman Mengirim Berkas Lebih dari 25 MB Melalui Email
                            </h3>
                        </div>
                        <div class="mt-5 pt-3 border-t border-slate-100 flex items-center justify-between gap-2 text-xs">
                            <span class="text-brand-muted font-medium">Estimasi: 3 Menit</span>
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-brand-successBg text-brand-successText font-semibold">
                                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <polyline points="20 6 9 17 4 12"></polyline>
                                </svg>
                                <span>Langkah Bergambar</span>
                            </span>
                        </div>
                    </a>

                    <!-- Card 4 -->
                    <a
                        href="/panduan/membuat-kuesioner-google-forms"
                        data-guide-card
                        data-category="Penyimpanan & Cloud"
                        data-keywords="cara membuat kuesioner formulir pendaftaran di google forms google drive"
                        class="group flex flex-col justify-between bg-brand-surface rounded-2xl border border-brand-border hover:border-brand-borderStrong hover:shadow-sm transition-all p-4"
                    >
                        <div>
                            <div class="h-28 rounded-xl bg-brand-subtle p-3.5 flex items-start justify-between">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-brand-surface text-[11px] font-semibold text-brand-secondary border border-brand-border">
                                    Penyimpanan &amp; Cloud
                                </span>
                                <svg class="w-5 h-5 text-brand-muted mt-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"></path>
                                </svg>
                            </div>
                            <h3 class="mt-3.5 text-sm sm:text-[15px] font-bold text-brand-dark leading-snug group-hover:underline underline-offset-4">
                                Cara Membuat Kuesioner &amp; Formulir Pendaftaran di Google Forms
                            </h3>
                        </div>
                        <div class="mt-5 pt-3 border-t border-slate-100 flex items-center justify-between gap-2 text-xs">
                            <span class="text-brand-muted font-medium">Estimasi: 5 Menit</span>
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-brand-successBg text-brand-successText font-semibold">
                                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <polyline points="20 6 9 17 4 12"></polyline>
                                </svg>
                                <span>Langkah Bergambar</span>
                            </span>
                        </div>
                    </a>

                    <!-- Card 5 -->
                    <a
                        href="/panduan/cadangkan-chat-whatsapp-google-drive"
                        data-guide-card
                        data-category="Komunikasi & Email"
                        data-keywords="mencadangkan memulihkan chat whatsapp ke akun google drive backup"
                        class="group flex flex-col justify-between bg-brand-surface rounded-2xl border border-brand-border hover:border-brand-borderStrong hover:shadow-sm transition-all p-4"
                    >
                        <div>
                            <div class="h-28 rounded-xl bg-brand-subtle p-3.5 flex items-start justify-between">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-brand-surface text-[11px] font-semibold text-brand-secondary border border-brand-border">
                                    Komunikasi &amp; Email
                                </span>
                                <svg class="w-5 h-5 text-brand-muted mt-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                                    <polyline points="22,6 12,13 2,6"></polyline>
                                </svg>
                            </div>
                            <h3 class="mt-3.5 text-sm sm:text-[15px] font-bold text-brand-dark leading-snug group-hover:underline underline-offset-4">
                                Mencadangkan &amp; Memulihkan Chat WhatsApp ke Akun Google Drive
                            </h3>
                        </div>
                        <div class="mt-5 pt-3 border-t border-slate-100 flex items-center justify-between gap-2 text-xs">
                            <span class="text-brand-muted font-medium">Estimasi: 4 Menit</span>
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-brand-successBg text-brand-successText font-semibold">
                                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <polyline points="20 6 9 17 4 12"></polyline>
                                </svg>
                                <span>Langkah Bergambar</span>
                            </span>
                        </div>
                    </a>

                    <!-- Card 6 -->
                    <a
                        href="/panduan/antrean-paspor-m-paspor"
                        data-guide-card
                        data-category="Layanan Publik Digital"
                        data-keywords="panduan mengakses layanan antrean paspor via aplikasi m-paspor imigrasi publik"
                        class="group flex flex-col justify-between bg-brand-surface rounded-2xl border border-brand-border hover:border-brand-borderStrong hover:shadow-sm transition-all p-4"
                    >
                        <div>
                            <div class="h-28 rounded-xl bg-brand-subtle p-3.5 flex items-start justify-between">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-brand-surface text-[11px] font-semibold text-brand-secondary border border-brand-border">
                                    Layanan Publik Digital
                                </span>
                                <svg class="w-5 h-5 text-brand-muted mt-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M3 21h18"></path>
                                    <path d="M5 21V7l8-4v18"></path>
                                    <path d="M19 21V11l-6-4"></path>
                                </svg>
                            </div>
                            <h3 class="mt-3.5 text-sm sm:text-[15px] font-bold text-brand-dark leading-snug group-hover:underline underline-offset-4">
                                Panduan Mengakses Layanan Antrean Paspor via Aplikasi M-Paspor
                            </h3>
                        </div>
                        <div class="mt-5 pt-3 border-t border-slate-100 flex items-center justify-between gap-2 text-xs">
                            <span class="text-brand-muted font-medium">Estimasi: 6 Menit</span>
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-brand-successBg text-brand-successText font-semibold">
                                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <polyline points="20 6 9 17 4 12"></polyline>
                                </svg>
                                <span>Langkah Bergambar</span>
                            </span>
                        </div>
                    </a>
                </div>

                <!-- Empty State -->
                <div id="guides-empty" class="hidden mt-4 p-6 sm:p-8 rounded-2xl bg-brand-surface border border-brand-border text-center">
                    <p class="text-sm sm:text-base font-bold text-brand-dark">
                        Panduan yang Anda cari belum ditemukan
                    </p>
                    <p id="empty-reason" class="mt-1 text-xs sm:text-sm text-brand-secondary max-w-md mx-auto">
                        Tidak ada panduan yang cocok dengan kata kunci atau kategori yang dipilih.
                    </p>
                    <div class="mt-4 flex flex-col sm:flex-row items-center justify-center gap-3">
                        <button
                            type="button"
                            id="reset-filter-empty"
                            class="min-h-[44px] px-5 py-2.5 rounded-xl border border-brand-borderStrong bg-brand-surface hover:bg-brand-subtle text-brand-dark text-sm font-semibold transition-colors w-full sm:w-auto"
                        >
                            Tampilkan Semua Panduan
                        </button>
                        <a
                            href="/tanya-relawan"
                            class="min-h-[44px] px-5 py-2.5 rounded-xl bg-brand-dark hover:bg-brand-darkHover text-white text-sm font-semibold inline-flex items-center justify-center transition-colors w-full sm:w-auto"
                        >
                            Tanya Relawan Digital
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- BOTTOM CTA BANNER -->
        <section class="pt-4 pb-12 sm:pb-16" aria-labelledby="heading-cta">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="rounded-2xl bg-brand-banner border border-brand-border p-6 sm:p-8 lg:p-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
                    <div class="max-w-2xl">
                        <h2 id="heading-cta" class="text-lg sm:text-xl font-extrabold text-brand-dark">
                            Belum Menemukan Solusi Kendala Anda?
                        </h2>
                        <p class="mt-2 text-xs sm:text-sm text-brand-secondary leading-relaxed">
                            Konsultasikan kendala spesifik Anda langsung kepada sukarelawan digital KlikSolusi. Pelayanan gratis, personal, dan tanpa perlu mendaftar akun pengguna.
                        </p>
                    </div>
                    <a
                        href="/tanya-relawan"
                        class="min-h-[44px] px-6 py-3 rounded-xl bg-brand-dark hover:bg-brand-darkHover text-white text-sm font-semibold inline-flex items-center justify-center gap-2 transition-colors shrink-0 w-full md:w-auto"
                    >
                        <span>Tanya Relawan Digital</span>
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <line x1="5" y1="12" x2="19" y2="12"></line>
                            <polyline points="12 5 19 12 12 19"></polyline>
                        </svg>
                    </a>
                </div>
            </div>
        </section>
    </main>

    <!-- FOOTER -->
    <footer class="bg-brand-surface border-t border-brand-border">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-brand-muted">
            <p class="text-center sm:text-left">
                &copy; 2026 PT Solusi Digital Indonesia (Klik Solusi). Seluruh hak cipta dilindungi undang-undang.
            </p>
            <button
                type="button"
                id="portal-modal-trigger"
                class="min-h-[44px] sm:min-h-0 py-2 sm:py-0 font-semibold text-brand-secondary hover:text-brand-dark transition-colors inline-flex items-center gap-1"
            >
                <span>Portal Admin &amp; Relawan (Segera Hadir)</span>
            </button>
        </div>
    </footer>

    <!-- PORTAL MODAL (accessible, Escape-closable) -->
    <div id="portal-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50" role="dialog" aria-modal="true" aria-labelledby="portal-modal-title">
        <div class="bg-brand-surface rounded-2xl border border-brand-border max-w-md w-full p-6 shadow-lg">
            <div class="flex items-start justify-between gap-4">
                <h2 id="portal-modal-title" class="text-base font-bold text-brand-dark">
                    Portal Admin &amp; Relawan
                </h2>
                <button
                    type="button"
                    id="portal-modal-close"
                    class="w-9 h-9 rounded-lg hover:bg-brand-subtle inline-flex items-center justify-center text-brand-secondary"
                    aria-label="Tutup dialog"
                >
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <line x1="18" y1="6" x2="6" y2="18"></line>
                        <line x1="6" y1="6" x2="18" y2="18"></line>
                    </svg>
                </button>
            </div>
            <p class="mt-3 text-sm text-brand-secondary leading-relaxed">
                Halaman masuk khusus relawan dan pengelola sedang disiapkan. Untuk mengajukan pertanyaan atau konsultasi kendala digital, gunakan halaman Tanya Relawan.
            </p>
            <div class="mt-5 flex flex-col-reverse sm:flex-row justify-end gap-2">
                <button
                    type="button"
                    id="portal-modal-cancel"
                    class="min-h-[44px] px-4 py-2 rounded-xl border border-brand-borderStrong text-sm font-semibold text-brand-dark hover:bg-brand-subtle transition-colors"
                >
                    Tutup
                </button>
                <a
                    href="/tanya-relawan"
                    class="min-h-[44px] px-4 py-2 rounded-xl bg-brand-dark hover:bg-brand-darkHover text-white text-sm font-semibold inline-flex items-center justify-center transition-colors"
                >
                    Ke Tanya Relawan
                </a>
            </div>
        </div>
    </div>

    <script>
        (function () {
            const mobileMenuBtn = document.getElementById('mobile-menu-btn');
            const mobileMenu = document.getElementById('mobile-menu');
            const menuOpenIcon = document.getElementById('menu-icon-open');
            const menuCloseIcon = document.getElementById('menu-icon-close');

            function setMobileMenu(open) {
                mobileMenuBtn.setAttribute('aria-expanded', String(open));
                mobileMenuBtn.setAttribute('aria-label', open ? 'Tutup menu navigasi' : 'Buka menu navigasi');
                mobileMenu.classList.toggle('hidden', !open);
                menuOpenIcon.classList.toggle('hidden', open);
                menuCloseIcon.classList.toggle('hidden', !open);
            }

            mobileMenuBtn.addEventListener('click', function () {
                const isOpen = mobileMenuBtn.getAttribute('aria-expanded') === 'true';
                setMobileMenu(!isOpen);
            });

            document.querySelectorAll('.mobile-nav-link').forEach(function (link) {
                link.addEventListener('click', function () {
                    setMobileMenu(false);
                });
            });

            // Search and Category Filtering
            const searchForm = document.getElementById('search-form');
            const searchInput = document.getElementById('search-input');
            const searchError = document.getElementById('search-error');
            const guideCards = Array.from(document.querySelectorAll('[data-guide-card]'));
            const categoryCards = Array.from(document.querySelectorAll('.category-card'));
            const quickChips = Array.from(document.querySelectorAll('.quick-chip'));
            const guidesGrid = document.getElementById('guides-grid');
            const guidesEmpty = document.getElementById('guides-empty');
            const guidesLoading = document.getElementById('guides-loading');
            const emptyReason = document.getElementById('empty-reason');
            const filterStatus = document.getElementById('filter-status');
            const resetFilterTop = document.getElementById('reset-filter-top');
            const resetFilterEmpty = document.getElementById('reset-filter-empty');

            let activeCategory = '';
            let activeQuery = '';

            function updateActiveVisuals() {
                categoryCards.forEach(function (card) {
                    const isSelected = card.dataset.category === activeCategory;
                    card.setAttribute('aria-pressed', String(isSelected));
                    card.classList.toggle('border-brand-dark', isSelected);
                    card.classList.toggle('ring-1', isSelected);
                    card.classList.toggle('ring-brand-dark', isSelected);
                    card.classList.toggle('border-brand-border', !isSelected);
                });

                quickChips.forEach(function (chip) {
                    const isSelected = activeQuery.toLowerCase() === chip.dataset.quickQuery.toLowerCase();
                    chip.classList.toggle('bg-brand-dark', isSelected);
                    chip.classList.toggle('text-white', isSelected);
                    chip.classList.toggle('bg-brand-subtle', !isSelected);
                    chip.classList.toggle('text-brand-secondary', !isSelected);
                });

                const hasFilter = Boolean(activeCategory || activeQuery);
                resetFilterTop.classList.toggle('hidden', !hasFilter);
            }

            function applyFilter(withBriefLoading) {
                const query = activeQuery.trim().toLowerCase();

                function render() {
                    let visibleCount = 0;
                    guideCards.forEach(function (card) {
                        const cardCategory = card.dataset.category || '';
                        const cardText = (card.textContent + ' ' + (card.dataset.keywords || '')).toLowerCase();
                        const matchCategory = !activeCategory || cardCategory === activeCategory;
                        const matchQuery = !query || cardText.includes(query);
                        const show = matchCategory && matchQuery;
                        card.classList.toggle('hidden', !show);
                        if (show) visibleCount++;
                    });

                    guidesLoading.classList.add('hidden');
                    guidesGrid.classList.toggle('hidden', visibleCount === 0);
                    guidesEmpty.classList.toggle('hidden', visibleCount > 0);

                    if (visibleCount === 0) {
                        emptyReason.textContent = query
                            ? 'Tidak ada panduan untuk kata kunci "' + activeQuery.trim() + '". Coba kata kunci lain atau tanyakan ke relawan.'
                            : 'Belum ada panduan pada kategori "' + activeCategory + '" saat ini.';
                    }

                    if (activeCategory || query) {
                        filterStatus.textContent = 'Menampilkan ' + visibleCount + ' dari ' + guideCards.length + ' panduan';
                    } else {
                        filterStatus.textContent = '';
                    }

                    updateActiveVisuals();
                }

                if (withBriefLoading) {
                    guidesGrid.classList.add('hidden');
                    guidesEmpty.classList.add('hidden');
                    guidesLoading.classList.remove('hidden');
                    window.setTimeout(render, 120);
                } else {
                    render();
                }
            }

            function resetAllFilters() {
                activeCategory = '';
                activeQuery = '';
                searchInput.value = '';
                searchError.classList.add('hidden');
                applyFilter(false);
            }

            searchForm.addEventListener('submit', function (event) {
                const value = searchInput.value.trim();
                if (!value) {
                    event.preventDefault();
                    searchError.classList.remove('hidden');
                    searchInput.focus();
                    return;
                }
                searchError.classList.add('hidden');
            });

            searchInput.addEventListener('input', function () {
                if (searchInput.value.trim()) {
                    searchError.classList.add('hidden');
                }
                activeQuery = searchInput.value;
                applyFilter(false);
            });

            quickChips.forEach(function (chip) {
                chip.addEventListener('click', function () {
                    const q = chip.dataset.quickQuery;
                    searchError.classList.add('hidden');
                    if (activeQuery.toLowerCase() === q.toLowerCase()) {
                        activeQuery = '';
                        searchInput.value = '';
                    } else {
                        activeQuery = q;
                        searchInput.value = q;
                    }
                    applyFilter(false);
                    document.getElementById('panduan-populer').scrollIntoView({ behavior: 'smooth', block: 'start' });
                });
            });

            categoryCards.forEach(function (card) {
                card.addEventListener('click', function () {
                    const category = card.dataset.category;
                    activeCategory = activeCategory === category ? '' : category;
                    applyFilter(false);
                    document.getElementById('panduan-populer').scrollIntoView({ behavior: 'smooth', block: 'start' });
                });
            });

            resetFilterTop.addEventListener('click', resetAllFilters);
            resetFilterEmpty.addEventListener('click', resetAllFilters);

            // Portal Modal
            const portalTrigger = document.getElementById('portal-modal-trigger');
            const portalModal = document.getElementById('portal-modal');
            const portalClose = document.getElementById('portal-modal-close');
            const portalCancel = document.getElementById('portal-modal-cancel');

            function openPortalModal() {
                portalModal.classList.remove('hidden');
                portalClose.focus();
            }

            function closePortalModal() {
                portalModal.classList.add('hidden');
                portalTrigger.focus();
            }

            portalTrigger.addEventListener('click', openPortalModal);
            portalClose.addEventListener('click', closePortalModal);
            portalCancel.addEventListener('click', closePortalModal);
            portalModal.addEventListener('click', function (event) {
                if (event.target === portalModal) {
                    closePortalModal();
                }
            });

            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape') {
                    if (!portalModal.classList.contains('hidden')) {
                        closePortalModal();
                    }
                    if (mobileMenuBtn.getAttribute('aria-expanded') === 'true') {
                        setMobileMenu(false);
                        mobileMenuBtn.focus();
                    }
                }
            });
        })();
    </script>
</body>
</html>
