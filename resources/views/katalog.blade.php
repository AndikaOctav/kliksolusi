<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Seluruh Panduan Digital - Klik Solusi</title>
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
                <a href="/" class="py-2 font-medium text-brand-secondary hover:text-brand-dark transition-colors">
                    Beranda
                </a>
                <a href="/katalog" aria-current="page" class="relative py-2 font-bold text-brand-dark">
                    Katalog Panduan
                    <span class="absolute left-0 right-0 -bottom-0.5 h-0.5 bg-brand-dark rounded-full" aria-hidden="true"></span>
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
            <a href="/" class="flex items-center min-h-[44px] px-3 rounded-lg text-brand-secondary hover:bg-brand-subtle hover:text-brand-dark font-medium text-sm transition-colors">
                Beranda
            </a>
            <a href="/katalog" aria-current="page" class="flex items-center min-h-[44px] px-3 rounded-lg bg-brand-subtle text-brand-dark font-bold text-sm">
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

    <main id="main-content" class="flex-1 py-6 sm:py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- BREADCRUMB -->
            <nav aria-label="Breadcrumb" class="text-xs text-brand-muted mb-3">
                <ol class="flex items-center gap-1.5 flex-wrap">
                    <li>
                        <a href="/" class="hover:text-brand-dark hover:underline underline-offset-4 transition-colors">Beranda</a>
                    </li>
                    <li aria-hidden="true">/</li>
                    <li class="text-brand-secondary font-medium" aria-current="page">Katalog Panduan</li>
                </ol>
            </nav>

            <!-- PAGE HEADER -->
            <div class="mb-6">
                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-brand-dark">
                    Katalog Seluruh Panduan Digital
                </h1>
                <p class="mt-1.5 text-sm text-brand-secondary max-w-2xl">
                    Telusuri materi tutorial mandiri langkah demi langkah yang telah disusun dan diverifikasi oleh tim relawan.
                </p>
            </div>

            <!-- FILTER & SEARCH TOOLBAR -->
            <div class="flex flex-col lg:flex-row lg:items-center gap-3 mb-6">
                <!-- Search Input -->
                <div class="relative flex-1 lg:max-w-xs">
                    <label for="catalog-search" class="sr-only">Cari panduan dalam katalog</label>
                    <svg class="w-4 h-4 text-brand-muted absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="11" cy="11" r="8"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg>
                    <input
                        type="search"
                        id="catalog-search"
                        autocomplete="off"
                        placeholder="Cari panduan dalam katalog..."
                        class="w-full min-h-[44px] pl-10 pr-3.5 py-2 rounded-xl bg-brand-surface border border-brand-border text-sm text-brand-dark placeholder-brand-muted focus:border-brand-dark focus:outline-none"
                    >
                </div>

                <!-- Category Tabs (scrollable cleanly on mobile) -->
                <div class="flex items-center gap-2 overflow-x-auto pb-1 lg:pb-0 flex-1" role="group" aria-label="Filter kategori panduan">
                    <button type="button" data-cat-tab="all" aria-pressed="true" class="cat-tab min-h-[40px] px-3.5 py-1.5 rounded-xl bg-brand-dark text-white text-xs font-semibold whitespace-nowrap shrink-0 transition-colors">
                        Semua (<span data-tab-count="all">9</span>)
                    </button>
                    <button type="button" data-cat-tab="Dokumen & Office" aria-pressed="false" class="cat-tab min-h-[40px] px-3.5 py-1.5 rounded-xl bg-brand-surface border border-brand-border text-brand-secondary hover:text-brand-dark text-xs font-medium whitespace-nowrap shrink-0 transition-colors">
                        Dokumen &amp; Office (<span data-tab-count="Dokumen & Office">3</span>)
                    </button>
                    <button type="button" data-cat-tab="Perangkat & HP" aria-pressed="false" class="cat-tab min-h-[40px] px-3.5 py-1.5 rounded-xl bg-brand-surface border border-brand-border text-brand-secondary hover:text-brand-dark text-xs font-medium whitespace-nowrap shrink-0 transition-colors">
                        Perangkat &amp; HP (<span data-tab-count="Perangkat & HP">1</span>)
                    </button>
                    <button type="button" data-cat-tab="Penyimpanan & Cloud" aria-pressed="false" class="cat-tab min-h-[40px] px-3.5 py-1.5 rounded-xl bg-brand-surface border border-brand-border text-brand-secondary hover:text-brand-dark text-xs font-medium whitespace-nowrap shrink-0 transition-colors">
                        Penyimpanan &amp; Cloud (<span data-tab-count="Penyimpanan & Cloud">2</span>)
                    </button>
                    <button type="button" data-cat-tab="Komunikasi & Email" aria-pressed="false" class="cat-tab min-h-[40px] px-3.5 py-1.5 rounded-xl bg-brand-surface border border-brand-border text-brand-secondary hover:text-brand-dark text-xs font-medium whitespace-nowrap shrink-0 transition-colors">
                        Komunikasi &amp; Email (<span data-tab-count="Komunikasi & Email">2</span>)
                    </button>
                    <button type="button" data-cat-tab="Layanan Publik Digital" aria-pressed="false" class="cat-tab min-h-[40px] px-3.5 py-1.5 rounded-xl bg-brand-surface border border-brand-border text-brand-secondary hover:text-brand-dark text-xs font-medium whitespace-nowrap shrink-0 transition-colors">
                        Layanan Publik Digital (<span data-tab-count="Layanan Publik Digital">1</span>)
                    </button>
                </div>

                <!-- Sort Dropdown -->
                <div class="shrink-0">
                    <label for="catalog-sort" class="sr-only">Urutkan panduan</label>
                    <select
                        id="catalog-sort"
                        class="w-full lg:w-auto min-h-[44px] px-3.5 py-2 rounded-xl bg-brand-surface border border-brand-border text-xs font-semibold text-brand-dark focus:border-brand-dark focus:outline-none"
                    >
                        <option value="default">Urutan Bawaan</option>
                        <option value="duration-asc">Durasi Tercepat</option>
                        <option value="title-asc">Judul (A - Z)</option>
                    </select>
                </div>
            </div>

            <!-- STATUS & LOADING -->
            <div class="flex items-center justify-between mb-4">
                <p id="catalog-status" class="text-xs font-medium text-brand-secondary" aria-live="polite"></p>
            </div>

            <div id="catalog-loading" class="hidden py-12 text-center text-sm text-brand-secondary" role="status" aria-live="polite">
                Memuat daftar panduan...
            </div>

            <!-- CATALOG GRID -->
            <div id="catalog-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-5">
                <!-- Item 1 -->
                <article
                    data-catalog-card
                    data-category="Dokumen & Office"
                    data-duration="3"
                    data-title="Cara Mengubah Dokumen Word Menjadi PDF Tanpa Aplikasi Tambahan"
                    data-keywords="word pdf konversi dokumen tanpa aplikasi"
                    class="flex flex-col justify-between bg-brand-surface rounded-2xl border border-brand-border hover:border-brand-borderStrong transition-colors p-4"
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
                        <h2 class="mt-3.5 text-sm sm:text-[15px] font-bold text-brand-dark leading-snug">
                            Cara Mengubah Dokumen Word Menjadi PDF Tanpa Aplikasi Tambahan
                        </h2>
                        <p class="mt-2 text-xs text-brand-secondary leading-relaxed">
                            Panduan praktis dengan tangkapan layar beranotasi agar mudah dipahami di laptop maupun HP.
                        </p>
                    </div>
                    <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between gap-2 text-xs">
                        <span class="text-brand-muted font-medium">Estimasi: 3 Menit &middot; Pemula</span>
                        <a href="/panduan/ubah-dokumen-word-ke-pdf" class="font-bold text-brand-dark hover:underline underline-offset-4 inline-flex items-center gap-1 py-1">
                            <span>Baca Panduan</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    </div>
                </article>

                <!-- Item 2 -->
                <article
                    data-catalog-card
                    data-category="Perangkat & HP"
                    data-duration="4"
                    data-title="Mengatasi Memori HP Penuh Terus Padahal Galeri Foto Sudah Dihapus"
                    data-keywords="memori hp penuh android cache penyimpanan"
                    class="flex flex-col justify-between bg-brand-surface rounded-2xl border border-brand-border hover:border-brand-borderStrong transition-colors p-4"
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
                        <h2 class="mt-3.5 text-sm sm:text-[15px] font-bold text-brand-dark leading-snug">
                            Mengatasi Memori HP Penuh Terus Padahal Galeri Foto Sudah Dihapus
                        </h2>
                        <p class="mt-2 text-xs text-brand-secondary leading-relaxed">
                            Bersihkan cache aplikasi dan folder unduhan tersembunyi tanpa menghapus data penting.
                        </p>
                    </div>
                    <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between gap-2 text-xs">
                        <span class="text-brand-muted font-medium">Estimasi: 4 Menit &middot; Pemula</span>
                        <a href="/panduan/mengatasi-memori-hp-penuh" class="font-bold text-brand-dark hover:underline underline-offset-4 inline-flex items-center gap-1 py-1">
                            <span>Baca Panduan</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    </div>
                </article>

                <!-- Item 3 -->
                <article
                    data-catalog-card
                    data-category="Komunikasi & Email"
                    data-duration="3"
                    data-title="Langkah Aman Mengirim File Besar Lebih dari 25 MB Lewat Email"
                    data-keywords="email lampiran besar 25 mb gmail google drive"
                    class="flex flex-col justify-between bg-brand-surface rounded-2xl border border-brand-border hover:border-brand-borderStrong transition-colors p-4"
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
                        <h2 class="mt-3.5 text-sm sm:text-[15px] font-bold text-brand-dark leading-snug">
                            Langkah Aman Mengirim File Besar Lebih dari 25 MB Lewat Email
                        </h2>
                        <p class="mt-2 text-xs text-brand-secondary leading-relaxed">
                            Kirim berkas ukuran besar lewat tautan Google Drive yang aman dan mudah dibuka penerima.
                        </p>
                    </div>
                    <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between gap-2 text-xs">
                        <span class="text-brand-muted font-medium">Estimasi: 3 Menit &middot; Pemula</span>
                        <a href="/panduan/kirim-berkas-email-besar" class="font-bold text-brand-dark hover:underline underline-offset-4 inline-flex items-center gap-1 py-1">
                            <span>Baca Panduan</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    </div>
                </article>

                <!-- Item 4 -->
                <article
                    data-catalog-card
                    data-category="Penyimpanan & Cloud"
                    data-duration="5"
                    data-title="Cara Membuat Kuesioner & Formulir Pendaftaran di Google Forms"
                    data-keywords="google forms kuesioner formulir pendaftaran online"
                    class="flex flex-col justify-between bg-brand-surface rounded-2xl border border-brand-border hover:border-brand-borderStrong transition-colors p-4"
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
                        <h2 class="mt-3.5 text-sm sm:text-[15px] font-bold text-brand-dark leading-snug">
                            Cara Membuat Kuesioner &amp; Formulir Pendaftaran di Google Forms
                        </h2>
                        <p class="mt-2 text-xs text-brand-secondary leading-relaxed">
                            Susun pertanyaan formulir daring, atur tautan bagikan, dan unduh rekap jawaban ke Excel.
                        </p>
                    </div>
                    <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between gap-2 text-xs">
                        <span class="text-brand-muted font-medium">Estimasi: 5 Menit &middot; Pemula</span>
                        <a href="/panduan/membuat-kuesioner-google-forms" class="font-bold text-brand-dark hover:underline underline-offset-4 inline-flex items-center gap-1 py-1">
                            <span>Baca Panduan</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    </div>
                </article>

                <!-- Item 5 -->
                <article
                    data-catalog-card
                    data-category="Komunikasi & Email"
                    data-duration="4"
                    data-title="Mencadangkan & Memulihkan Chat WhatsApp ke Google Drive"
                    data-keywords="whatsapp chat backup cadangkan pulihkan google drive"
                    class="flex flex-col justify-between bg-brand-surface rounded-2xl border border-brand-border hover:border-brand-borderStrong transition-colors p-4"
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
                        <h2 class="mt-3.5 text-sm sm:text-[15px] font-bold text-brand-dark leading-snug">
                            Mencadangkan &amp; Memulihkan Chat WhatsApp ke Google Drive
                        </h2>
                        <p class="mt-2 text-xs text-brand-secondary leading-relaxed">
                            Amankan riwayat percakapan dan foto sebelum mengganti HP baru agar tidak hilang.
                        </p>
                    </div>
                    <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between gap-2 text-xs">
                        <span class="text-brand-muted font-medium">Estimasi: 4 Menit &middot; Pemula</span>
                        <a href="/panduan/cadangkan-chat-whatsapp-google-drive" class="font-bold text-brand-dark hover:underline underline-offset-4 inline-flex items-center gap-1 py-1">
                            <span>Baca Panduan</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    </div>
                </article>

                <!-- Item 6 -->
                <article
                    data-catalog-card
                    data-category="Layanan Publik Digital"
                    data-duration="6"
                    data-title="Panduan Mengakses Layanan Antrean Paspor via Aplikasi M-Paspor"
                    data-keywords="m-paspor antrean paspor imigrasi layanan publik"
                    class="flex flex-col justify-between bg-brand-surface rounded-2xl border border-brand-border hover:border-brand-borderStrong transition-colors p-4"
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
                        <h2 class="mt-3.5 text-sm sm:text-[15px] font-bold text-brand-dark leading-snug">
                            Panduan Mengakses Layanan Antrean Paspor via Aplikasi M-Paspor
                        </h2>
                        <p class="mt-2 text-xs text-brand-secondary leading-relaxed">
                            Langkah daftar akun, unggah dokumen persyaratan, hingga memilih jadwal kedatangan resmi.
                        </p>
                    </div>
                    <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between gap-2 text-xs">
                        <span class="text-brand-muted font-medium">Estimasi: 6 Menit &middot; Menengah</span>
                        <a href="/panduan/antrean-paspor-m-paspor" class="font-bold text-brand-dark hover:underline underline-offset-4 inline-flex items-center gap-1 py-1">
                            <span>Baca Panduan</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    </div>
                </article>

                <!-- Item 7 (Page 2) -->
                <article
                    data-catalog-card
                    data-category="Dokumen & Office"
                    data-duration="4"
                    data-title="Menggabungkan Beberapa File PDF Menjadi Satu Dokumen Rapi"
                    data-keywords="gabung merge file pdf satu dokumen"
                    class="flex flex-col justify-between bg-brand-surface rounded-2xl border border-brand-border hover:border-brand-borderStrong transition-colors p-4"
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
                        <h2 class="mt-3.5 text-sm sm:text-[15px] font-bold text-brand-dark leading-snug">
                            Menggabungkan Beberapa File PDF Menjadi Satu Dokumen Rapi
                        </h2>
                        <p class="mt-2 text-xs text-brand-secondary leading-relaxed">
                            Susun urutan berkas lamaran atau lampiran administrasi dalam satu file PDF berurutan.
                        </p>
                    </div>
                    <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between gap-2 text-xs">
                        <span class="text-brand-muted font-medium">Estimasi: 4 Menit &middot; Pemula</span>
                        <a href="/panduan/gabung-file-pdf" class="font-bold text-brand-dark hover:underline underline-offset-4 inline-flex items-center gap-1 py-1">
                            <span>Baca Panduan</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    </div>
                </article>

                <!-- Item 8 (Page 2) -->
                <article
                    data-catalog-card
                    data-category="Dokumen & Office"
                    data-duration="3"
                    data-title="Memperkecil (Kompres) Ukuran File PDF Agar Lolos Syarat Lamaran"
                    data-keywords="kompres ukuran file pdf kecil lamaran kerja"
                    class="flex flex-col justify-between bg-brand-surface rounded-2xl border border-brand-border hover:border-brand-borderStrong transition-colors p-4"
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
                        <h2 class="mt-3.5 text-sm sm:text-[15px] font-bold text-brand-dark leading-snug">
                            Memperkecil (Kompres) Ukuran File PDF Agar Lolos Syarat Lamaran
                        </h2>
                        <p class="mt-2 text-xs text-brand-secondary leading-relaxed">
                            Turunkan ukuran PDF di bawah batas 500 KB atau 1 MB sambil menjaga teks tetap terbaca jelas.
                        </p>
                    </div>
                    <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between gap-2 text-xs">
                        <span class="text-brand-muted font-medium">Estimasi: 3 Menit &middot; Pemula</span>
                        <a href="/panduan/kompres-ukuran-pdf" class="font-bold text-brand-dark hover:underline underline-offset-4 inline-flex items-center gap-1 py-1">
                            <span>Baca Panduan</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    </div>
                </article>

                <!-- Item 9 (Page 2) -->
                <article
                    data-catalog-card
                    data-category="Penyimpanan & Cloud"
                    data-duration="4"
                    data-title="Menyimpan Dokumen Hasil Scan Kamera HP Menjadi File PDF"
                    data-keywords="scan kamera hp pdf google drive android"
                    class="flex flex-col justify-between bg-brand-surface rounded-2xl border border-brand-border hover:border-brand-borderStrong transition-colors p-4"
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
                        <h2 class="mt-3.5 text-sm sm:text-[15px] font-bold text-brand-dark leading-snug">
                            Menyimpan Dokumen Hasil Scan Kamera HP Menjadi File PDF
                        </h2>
                        <p class="mt-2 text-xs text-brand-secondary leading-relaxed">
                            Pindai dokumen fisik langsung dari kamera HP menggunakan Google Drive tanpa aplikasi tambahan.
                        </p>
                    </div>
                    <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between gap-2 text-xs">
                        <span class="text-brand-muted font-medium">Estimasi: 4 Menit &middot; Menengah</span>
                        <a href="/panduan/scan-dokumen-kamera-hp-pdf" class="font-bold text-brand-dark hover:underline underline-offset-4 inline-flex items-center gap-1 py-1">
                            <span>Baca Panduan</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    </div>
                </article>
            </div>

            <!-- EMPTY STATE -->
            <div id="catalog-empty" class="hidden mt-4 p-6 sm:p-8 rounded-2xl bg-brand-surface border border-brand-border text-center">
                <h2 class="text-base font-bold text-brand-dark">Panduan tidak ditemukan di katalog</h2>
                <p id="catalog-empty-reason" class="mt-1.5 text-xs sm:text-sm text-brand-secondary max-w-md mx-auto">
                    Tidak ada panduan yang cocok dengan kata kunci atau kategori yang dipilih.
                </p>
                <div class="mt-5 flex flex-col sm:flex-row items-center justify-center gap-3">
                    <button type="button" id="catalog-reset-btn" class="min-h-[44px] px-5 py-2.5 rounded-xl border border-brand-borderStrong bg-brand-surface hover:bg-brand-subtle text-brand-dark text-sm font-semibold transition-colors w-full sm:w-auto">
                        Tampilkan Semua Panduan
                    </button>
                    <a href="/tanya-relawan" class="min-h-[44px] px-5 py-2.5 rounded-xl bg-brand-dark hover:bg-brand-darkHover text-white text-sm font-semibold inline-flex items-center justify-center transition-colors w-full sm:w-auto">
                        Tanya Relawan Sekarang
                    </a>
                </div>
            </div>

            <!-- PAGINATION -->
            <nav id="catalog-pagination" aria-label="Navigasi halaman katalog" class="mt-8 flex items-center justify-center gap-2 flex-wrap">
                <button type="button" id="page-prev" class="min-h-[40px] px-3.5 py-2 rounded-xl border border-brand-border bg-brand-surface text-xs font-semibold text-brand-secondary hover:bg-brand-subtle disabled:opacity-40 transition-colors">
                    &larr; Prev
                </button>
                <div id="page-numbers" class="flex items-center gap-2"></div>
                <button type="button" id="page-next" class="min-h-[40px] px-3.5 py-2 rounded-xl border border-brand-border bg-brand-surface text-xs font-semibold text-brand-secondary hover:bg-brand-subtle disabled:opacity-40 transition-colors">
                    Next &rarr;
                </button>
            </nav>

            <!-- BOTTOM CTA BANNER -->
            <section class="mt-8 sm:mt-10 pb-4" aria-labelledby="heading-cta-catalog">
                <div class="rounded-2xl bg-brand-banner border border-brand-border p-6 sm:p-8 flex flex-col md:flex-row md:items-center justify-between gap-5">
                    <div class="max-w-2xl">
                        <h2 id="heading-cta-catalog" class="text-base sm:text-lg font-extrabold text-brand-dark">
                            Tidak Menemukan Panduan yang Anda Butuhkan?
                        </h2>
                        <p class="mt-1.5 text-xs sm:text-sm text-brand-secondary leading-relaxed">
                            Ajukan kendala spesifik Anda ke sukarelawan digital KlikSolusi. Bebas biaya dan dijawab personal.
                        </p>
                    </div>
                    <a href="/tanya-relawan" class="min-h-[44px] px-6 py-3 rounded-xl bg-brand-dark hover:bg-brand-darkHover text-white text-xs sm:text-sm font-semibold inline-flex items-center justify-center gap-2 transition-colors shrink-0 w-full md:w-auto">
                        <span>Tanya Relawan Sekarang</span>
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <line x1="5" y1="12" x2="19" y2="12"></line>
                            <polyline points="12 5 19 12 12 19"></polyline>
                        </svg>
                    </a>
                </div>
            </section>
        </div>
    </main>

    <!-- FOOTER -->
    <footer class="bg-brand-surface border-t border-brand-border mt-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-brand-muted">
            <p class="text-center sm:text-left">
                &copy; 2026 PT Solusi Digital Indonesia (Klik Solusi). Seluruh hak cipta dilindungi undang-undang.
            </p>
            <button type="button" id="portal-modal-trigger" class="min-h-[44px] sm:min-h-0 py-2 sm:py-0 font-semibold text-brand-secondary hover:text-brand-dark transition-colors inline-flex items-center gap-1">
                <span>Portal Admin &amp; Relawan (Segera Hadir)</span>
            </button>
        </div>
    </footer>

    <!-- PORTAL MODAL -->
    <div id="portal-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50" role="dialog" aria-modal="true" aria-labelledby="portal-modal-title">
        <div class="bg-brand-surface rounded-2xl border border-brand-border max-w-md w-full p-6 shadow-lg">
            <div class="flex items-start justify-between gap-4">
                <h2 id="portal-modal-title" class="text-base font-bold text-brand-dark">Portal Admin &amp; Relawan</h2>
                <button type="button" id="portal-modal-close" class="w-9 h-9 rounded-lg hover:bg-brand-subtle inline-flex items-center justify-center text-brand-secondary" aria-label="Tutup dialog">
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
                <button type="button" id="portal-modal-cancel" class="min-h-[44px] px-4 py-2 rounded-xl border border-brand-borderStrong text-sm font-semibold text-brand-dark hover:bg-brand-subtle transition-colors">Tutup</button>
                <a href="/tanya-relawan" class="min-h-[44px] px-4 py-2 rounded-xl bg-brand-dark hover:bg-brand-darkHover text-white text-sm font-semibold inline-flex items-center justify-center transition-colors">Ke Tanya Relawan</a>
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
                setMobileMenu(mobileMenuBtn.getAttribute('aria-expanded') !== 'true');
            });

            const searchInput = document.getElementById('catalog-search');
            const sortSelect = document.getElementById('catalog-sort');
            const catTabs = Array.from(document.querySelectorAll('.cat-tab'));
            const grid = document.getElementById('catalog-grid');
            const allCards = Array.from(document.querySelectorAll('[data-catalog-card]'));
            const emptyState = document.getElementById('catalog-empty');
            const emptyReason = document.getElementById('catalog-empty-reason');
            const resetBtn = document.getElementById('catalog-reset-btn');
            const statusText = document.getElementById('catalog-status');
            const paginationNav = document.getElementById('catalog-pagination');
            const pageNumbersEl = document.getElementById('page-numbers');
            const prevBtn = document.getElementById('page-prev');
            const nextBtn = document.getElementById('page-next');

            const perPage = 6;
            let activeCategory = 'all';
            let activeQuery = '';
            let currentPage = 1;

            function renderCatalog() {
                const query = activeQuery.trim().toLowerCase();

                let filtered = allCards.filter(function (card) {
                    const matchCat = activeCategory === 'all' || card.dataset.category === activeCategory;
                    const text = (card.textContent + ' ' + (card.dataset.keywords || '')).toLowerCase();
                    const matchQuery = !query || text.includes(query);
                    return matchCat && matchQuery;
                });

                const sortMode = sortSelect.value;
                if (sortMode === 'duration-asc') {
                    filtered.sort(function (a, b) {
                        return Number(a.dataset.duration) - Number(b.dataset.duration);
                    });
                } else if (sortMode === 'title-asc') {
                    filtered.sort(function (a, b) {
                        return a.dataset.title.localeCompare(b.dataset.title, 'id');
                    });
                } else {
                    filtered.sort(function (a, b) {
                        return allCards.indexOf(a) - allCards.indexOf(b);
                    });
                }

                // Reorder DOM cleanly for sorting
                filtered.forEach(function (card) {
                    grid.appendChild(card);
                });

                const total = filtered.length;
                const totalPages = Math.max(1, Math.ceil(total / perPage));
                if (currentPage > totalPages) currentPage = totalPages;

                allCards.forEach(function (card) {
                    card.classList.add('hidden');
                });

                const start = (currentPage - 1) * perPage;
                const pageSlice = filtered.slice(start, start + perPage);
                pageSlice.forEach(function (card) {
                    card.classList.remove('hidden');
                });

                grid.classList.toggle('hidden', total === 0);
                emptyState.classList.toggle('hidden', total > 0);
                paginationNav.classList.toggle('hidden', total <= perPage);

                if (total === 0) {
                    emptyReason.textContent = query
                        ? 'Tidak ada panduan untuk "' + activeQuery.trim() + '". Coba kata kunci lain atau ajukan ke relawan.'
                        : 'Belum ada panduan pada kategori yang dipilih.';
                    statusText.textContent = '0 panduan ditampilkan';
                } else {
                    statusText.textContent = 'Menampilkan ' + (start + 1) + '-' + (start + pageSlice.length) + ' dari ' + total + ' panduan';
                }

                // Render pagination buttons
                pageNumbersEl.innerHTML = '';
                for (let i = 1; i <= totalPages; i++) {
                    const btn = document.createElement('button');
                    btn.type = 'button';
                    btn.textContent = String(i);
                    btn.className = i === currentPage
                        ? 'min-h-[40px] w-10 rounded-xl bg-brand-dark text-white text-xs font-bold'
                        : 'min-h-[40px] w-10 rounded-xl border border-brand-border bg-brand-surface text-brand-secondary hover:bg-brand-subtle text-xs font-semibold transition-colors';
                    if (i === currentPage) btn.setAttribute('aria-current', 'page');
                    btn.addEventListener('click', function () {
                        currentPage = i;
                        renderCatalog();
                        window.scrollTo({ top: 0, behavior: 'smooth' });
                    });
                    pageNumbersEl.appendChild(btn);
                }

                prevBtn.disabled = currentPage <= 1;
                nextBtn.disabled = currentPage >= totalPages;

                // Update tab active styles
                catTabs.forEach(function (tab) {
                    const selected = tab.dataset.catTab === activeCategory;
                    tab.setAttribute('aria-pressed', String(selected));
                    tab.classList.toggle('bg-brand-dark', selected);
                    tab.classList.toggle('text-white', selected);
                    tab.classList.toggle('font-semibold', selected);
                    tab.classList.toggle('bg-brand-surface', !selected);
                    tab.classList.toggle('border', !selected);
                    tab.classList.toggle('border-brand-border', !selected);
                    tab.classList.toggle('text-brand-secondary', !selected);
                });
            }

            catTabs.forEach(function (tab) {
                tab.addEventListener('click', function () {
                    activeCategory = tab.dataset.catTab;
                    currentPage = 1;
                    renderCatalog();
                });
            });

            searchInput.addEventListener('input', function () {
                activeQuery = searchInput.value;
                currentPage = 1;
                renderCatalog();
            });

            sortSelect.addEventListener('change', function () {
                currentPage = 1;
                renderCatalog();
            });

            prevBtn.addEventListener('click', function () {
                if (currentPage > 1) {
                    currentPage--;
                    renderCatalog();
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                }
            });

            nextBtn.addEventListener('click', function () {
                currentPage++;
                renderCatalog();
                window.scrollTo({ top: 0, behavior: 'smooth' });
            });

            resetBtn.addEventListener('click', function () {
                activeCategory = 'all';
                activeQuery = '';
                searchInput.value = '';
                sortSelect.value = 'default';
                currentPage = 1;
                renderCatalog();
            });

            renderCatalog();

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
                if (event.target === portalModal) closePortalModal();
            });

            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape') {
                    if (!portalModal.classList.contains('hidden')) closePortalModal();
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
