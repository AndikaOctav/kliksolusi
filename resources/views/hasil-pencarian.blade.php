<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Pencarian - Klik Solusi</title>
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
        input[type="checkbox"]:not(:disabled),
        [role="button"] {
            cursor: pointer;
        }

        button:disabled,
        input:disabled {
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
    @php
        $initialQuery = trim((string) request('q', 'Ubah Dokumen ke PDF'));
    @endphp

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
                <a href="/#panduan-populer" aria-current="page" class="relative py-2 font-bold text-brand-dark">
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
            <a href="/#panduan-populer" aria-current="page" class="flex items-center min-h-[44px] px-3 rounded-lg bg-brand-subtle text-brand-dark font-bold text-sm">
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
                    <li class="text-brand-secondary font-medium" aria-current="page">Hasil Pencarian</li>
                </ol>
            </nav>

            <!-- PAGE HEADER + INLINE SEARCH -->
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-6">
                <div class="flex flex-wrap items-center gap-3">
                    <h1 class="text-xl sm:text-2xl font-extrabold tracking-tight text-brand-dark">
                        Hasil Pencarian untuk: &ldquo;<span id="query-heading">{{ $initialQuery !== '' ? $initialQuery : 'Semua Panduan' }}</span>&rdquo;
                    </h1>
                    <span id="results-count-pill" class="inline-flex items-center px-3 py-1 rounded-full bg-brand-subtle border border-brand-border text-xs font-semibold text-brand-secondary" aria-live="polite">
                        Menampilkan 4 panduan relevan
                    </span>
                </div>

                <!-- Search Again Form -->
                <form id="refine-search-form" class="w-full lg:w-80 shrink-0" novalidate>
                    <label for="refine-search-input" class="sr-only">Ubah kata kunci pencarian</label>
                    <div class="flex items-center gap-2 bg-brand-surface rounded-xl border border-brand-border focus-within:border-brand-dark px-3 py-1.5 transition-colors">
                        <svg class="w-4 h-4 text-brand-muted shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="11" cy="11" r="8"></circle>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                        </svg>
                        <input
                            type="search"
                            id="refine-search-input"
                            value="{{ $initialQuery }}"
                            placeholder="Cari topik lain..."
                            class="w-full min-w-0 bg-transparent text-sm text-brand-dark placeholder-brand-muted focus:outline-none py-1"
                        >
                        <button
                            type="submit"
                            class="min-h-[36px] px-3 rounded-lg bg-brand-dark hover:bg-brand-darkHover text-white text-xs font-semibold shrink-0 transition-colors"
                        >
                            Cari
                        </button>
                    </div>
                    <p id="refine-search-error" class="hidden mt-1.5 text-xs text-red-700 flex items-center gap-1" role="alert">
                        <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="10"></circle>
                            <line x1="12" y1="8" x2="12" y2="12"></line>
                            <line x1="12" y1="16" x2="12.01" y2="16"></line>
                        </svg>
                        <span>Masukkan kata kunci untuk mencari ulang.</span>
                    </p>
                </form>
            </div>

            <!-- MOBILE FILTER TOGGLE -->
            <div class="lg:hidden mb-4">
                <button
                    type="button"
                    id="mobile-filter-toggle"
                    aria-expanded="false"
                    aria-controls="filter-sidebar"
                    class="w-full min-h-[44px] px-4 py-2.5 rounded-xl bg-brand-surface border border-brand-border text-sm font-bold text-brand-dark flex items-center justify-between hover:bg-brand-subtle transition-colors"
                >
                    <span class="inline-flex items-center gap-2">
                        <svg class="w-4 h-4 text-brand-secondary" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"></polygon>
                        </svg>
                        <span>Filter Hasil</span>
                    </span>
                    <span id="mobile-filter-chevron" class="text-xs font-medium text-brand-secondary">Tampilkan</span>
                </button>
            </div>

            <!-- MAIN 2-COLUMN LAYOUT -->
            <div class="flex flex-col lg:flex-row items-start gap-6">
                <!-- SIDEBAR FILTER -->
                <aside
                    id="filter-sidebar"
                    class="hidden lg:block w-full lg:w-64 xl:w-72 shrink-0 bg-brand-surface rounded-2xl border border-brand-border p-5"
                    aria-label="Filter hasil pencarian"
                >
                    <h2 class="text-sm font-bold text-brand-dark">Filter Hasil</h2>

                    <!-- Kategori -->
                    <fieldset class="mt-5">
                        <legend class="text-[11px] font-bold uppercase tracking-wider text-brand-muted mb-3">
                            Kategori
                        </legend>
                        <div class="space-y-2.5">
                            <label class="flex items-center justify-between gap-2 text-xs sm:text-[13px] text-brand-dark min-h-[36px] lg:min-h-0">
                                <span class="flex items-center gap-2.5">
                                    <input type="checkbox" name="category" value="Dokumen & Office" class="filter-category w-4 h-4 rounded border-brand-borderStrong accent-brand-dark">
                                    <span class="font-medium">Dokumen &amp; Office</span>
                                </span>
                                <span class="text-brand-muted font-medium" data-count-category="Dokumen & Office">(0)</span>
                            </label>

                            <label class="flex items-center justify-between gap-2 text-xs sm:text-[13px] text-brand-dark min-h-[36px] lg:min-h-0">
                                <span class="flex items-center gap-2.5">
                                    <input type="checkbox" name="category" value="Penyimpanan & Cloud" class="filter-category w-4 h-4 rounded border-brand-borderStrong accent-brand-dark">
                                    <span class="font-medium">Penyimpanan &amp; Cloud</span>
                                </span>
                                <span class="text-brand-muted font-medium" data-count-category="Penyimpanan & Cloud">(0)</span>
                            </label>

                            <label class="flex items-center justify-between gap-2 text-xs sm:text-[13px] text-brand-dark min-h-[36px] lg:min-h-0">
                                <span class="flex items-center gap-2.5">
                                    <input type="checkbox" name="category" value="Perangkat & HP" class="filter-category w-4 h-4 rounded border-brand-borderStrong accent-brand-dark">
                                    <span class="font-medium">Perangkat &amp; HP</span>
                                </span>
                                <span class="text-brand-muted font-medium" data-count-category="Perangkat & HP">(0)</span>
                            </label>

                            <label class="flex items-center justify-between gap-2 text-xs sm:text-[13px] text-brand-dark min-h-[36px] lg:min-h-0">
                                <span class="flex items-center gap-2.5">
                                    <input type="checkbox" name="category" value="Komunikasi & Email" class="filter-category w-4 h-4 rounded border-brand-borderStrong accent-brand-dark">
                                    <span class="font-medium">Komunikasi &amp; Email</span>
                                </span>
                                <span class="text-brand-muted font-medium" data-count-category="Komunikasi & Email">(0)</span>
                            </label>

                            <label class="flex items-center justify-between gap-2 text-xs sm:text-[13px] text-brand-dark min-h-[36px] lg:min-h-0">
                                <span class="flex items-center gap-2.5">
                                    <input type="checkbox" name="category" value="Layanan Publik Digital" class="filter-category w-4 h-4 rounded border-brand-borderStrong accent-brand-dark">
                                    <span class="font-medium">Layanan Publik Digital</span>
                                </span>
                                <span class="text-brand-muted font-medium" data-count-category="Layanan Publik Digital">(0)</span>
                            </label>
                        </div>
                    </fieldset>

                    <!-- Tingkat Kesulitan -->
                    <fieldset class="mt-6">
                        <legend class="text-[11px] font-bold uppercase tracking-wider text-brand-muted mb-3">
                            Tingkat Kesulitan
                        </legend>
                        <div class="space-y-2.5">
                            <label class="flex items-center justify-between gap-2 text-xs sm:text-[13px] text-brand-dark min-h-[36px] lg:min-h-0">
                                <span class="flex items-center gap-2.5">
                                    <input type="checkbox" name="level" value="Pemula" class="filter-level w-4 h-4 rounded border-brand-borderStrong accent-brand-dark">
                                    <span class="font-medium">Pemula</span>
                                </span>
                                <span class="text-brand-muted font-medium" data-count-level="Pemula">(0)</span>
                            </label>

                            <label class="flex items-center justify-between gap-2 text-xs sm:text-[13px] text-brand-dark min-h-[36px] lg:min-h-0">
                                <span class="flex items-center gap-2.5">
                                    <input type="checkbox" name="level" value="Menengah" class="filter-level w-4 h-4 rounded border-brand-borderStrong accent-brand-dark">
                                    <span class="font-medium">Menengah</span>
                                </span>
                                <span class="text-brand-muted font-medium" data-count-level="Menengah">(0)</span>
                            </label>
                        </div>
                    </fieldset>

                    <button
                        type="button"
                        id="reset-filters-btn"
                        class="mt-6 w-full min-h-[44px] px-4 py-2 rounded-xl border border-brand-borderStrong bg-brand-surface hover:bg-brand-subtle text-xs font-bold text-brand-dark transition-colors"
                    >
                        Reset Filter Pencarian
                    </button>
                </aside>

                <!-- RESULTS LIST -->
                <div class="flex-1 min-w-0 w-full">
                    <!-- Loading State -->
                    <div id="results-loading" class="hidden p-8 rounded-2xl bg-brand-surface border border-brand-border text-center text-sm text-brand-secondary" role="status" aria-live="polite">
                        Mencari panduan yang sesuai...
                    </div>

                    <!-- Results Stack -->
                    <div id="results-list" class="space-y-4">
                        <!-- Result 1 -->
                        <article
                            data-result-card
                            data-category="Dokumen & Office"
                            data-level="Pemula"
                            data-keywords="ubah dokumen word menjadi pdf tanpa aplikasi tambahan konversi simpan sebagai ekspor"
                            class="bg-brand-surface rounded-2xl border border-brand-border hover:border-brand-borderStrong transition-colors p-5 sm:p-6"
                        >
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-brand-successBg text-brand-successText text-[11px] font-semibold">
                                Dokumen &amp; Office
                            </span>
                            <h2 class="mt-3 text-base sm:text-lg font-bold text-brand-dark leading-snug">
                                Cara Mengubah Dokumen Word Menjadi PDF Tanpa Aplikasi Tambahan
                            </h2>
                            <p class="mt-1.5 text-xs sm:text-sm text-brand-secondary leading-relaxed">
                                Buka berkas di aplikasi pengolah kata, klik Simpan Sebagai atau Ekspor, lalu pilih format PDF untuk mengunci tata letak dokumen secara permanen.
                            </p>
                            <div class="mt-4 pt-4 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                <p class="text-xs text-brand-muted font-medium">
                                    Estimasi: 3 Menit &middot; Tingkat: Pemula
                                </p>
                                <a
                                    href="/panduan/ubah-dokumen-word-ke-pdf"
                                    class="min-h-[44px] px-5 py-2.5 rounded-xl bg-brand-dark hover:bg-brand-darkHover text-white text-xs sm:text-sm font-semibold inline-flex items-center justify-center gap-2 transition-colors w-full sm:w-auto shrink-0"
                                >
                                    <span>Baca Panduan</span>
                                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <line x1="5" y1="12" x2="19" y2="12"></line>
                                        <polyline points="12 5 19 12 12 19"></polyline>
                                    </svg>
                                </a>
                            </div>
                        </article>

                        <!-- Result 2 -->
                        <article
                            data-result-card
                            data-category="Dokumen & Office"
                            data-level="Pemula"
                            data-keywords="menggabungkan beberapa file pdf menjadi satu dokumen rapi merge"
                            class="bg-brand-surface rounded-2xl border border-brand-border hover:border-brand-borderStrong transition-colors p-5 sm:p-6"
                        >
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-brand-successBg text-brand-successText text-[11px] font-semibold">
                                Dokumen &amp; Office
                            </span>
                            <h2 class="mt-3 text-base sm:text-lg font-bold text-brand-dark leading-snug">
                                Menggabungkan Beberapa File PDF Menjadi Satu Dokumen Rapi
                            </h2>
                            <p class="mt-1.5 text-xs sm:text-sm text-brand-secondary leading-relaxed">
                                Gunakan fitur merge PDF gratis langsung di browser. Cukup pilih berkas, susun urutan thumbnail dari cover hingga lampiran, lalu download berkas baru.
                            </p>
                            <div class="mt-4 pt-4 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                <p class="text-xs text-brand-muted font-medium">
                                    Estimasi: 4 Menit &middot; Tingkat: Pemula
                                </p>
                                <a
                                    href="/panduan/gabung-file-pdf"
                                    class="min-h-[44px] px-5 py-2.5 rounded-xl bg-brand-dark hover:bg-brand-darkHover text-white text-xs sm:text-sm font-semibold inline-flex items-center justify-center gap-2 transition-colors w-full sm:w-auto shrink-0"
                                >
                                    <span>Baca Panduan</span>
                                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <line x1="5" y1="12" x2="19" y2="12"></line>
                                        <polyline points="12 5 19 12 12 19"></polyline>
                                    </svg>
                                </a>
                            </div>
                        </article>

                        <!-- Result 3 -->
                        <article
                            data-result-card
                            data-category="Dokumen & Office"
                            data-level="Pemula"
                            data-keywords="memperkecil kompres ukuran file pdf agar lolos syarat lamaran kerja 500 kb 1 mb"
                            class="bg-brand-surface rounded-2xl border border-brand-border hover:border-brand-borderStrong transition-colors p-5 sm:p-6"
                        >
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-brand-successBg text-brand-successText text-[11px] font-semibold">
                                Dokumen &amp; Office
                            </span>
                            <h2 class="mt-3 text-base sm:text-lg font-bold text-brand-dark leading-snug">
                                Memperkecil (Kompres) Ukuran File PDF Agar Lolos Syarat Lamaran Kerja
                            </h2>
                            <p class="mt-1.5 text-xs sm:text-sm text-brand-secondary leading-relaxed">
                                Solusi praktis mereduksi ukuran file PDF yang melampaui 500 KB atau 1 MB tanpa membuat teks buram atau sulit dibaca panitia seleksi.
                            </p>
                            <div class="mt-4 pt-4 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                <p class="text-xs text-brand-muted font-medium">
                                    Estimasi: 3 Menit &middot; Tingkat: Pemula
                                </p>
                                <a
                                    href="/panduan/kompres-ukuran-pdf"
                                    class="min-h-[44px] px-5 py-2.5 rounded-xl bg-brand-dark hover:bg-brand-darkHover text-white text-xs sm:text-sm font-semibold inline-flex items-center justify-center gap-2 transition-colors w-full sm:w-auto shrink-0"
                                >
                                    <span>Baca Panduan</span>
                                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <line x1="5" y1="12" x2="19" y2="12"></line>
                                        <polyline points="12 5 19 12 12 19"></polyline>
                                    </svg>
                                </a>
                            </div>
                        </article>

                        <!-- Result 4 -->
                        <article
                            data-result-card
                            data-category="Penyimpanan & Cloud"
                            data-level="Menengah"
                            data-keywords="menyimpan dokumen hasil scan kamera hp menjadi file pdf google drive android"
                            class="bg-brand-surface rounded-2xl border border-brand-border hover:border-brand-borderStrong transition-colors p-5 sm:p-6"
                        >
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-brand-successBg text-brand-successText text-[11px] font-semibold">
                                Penyimpanan &amp; Cloud
                            </span>
                            <h2 class="mt-3 text-base sm:text-lg font-bold text-brand-dark leading-snug">
                                Menyimpan Dokumen Hasil Scan Kamera HP Menjadi File PDF
                            </h2>
                            <p class="mt-1.5 text-xs sm:text-sm text-brand-secondary leading-relaxed">
                                Manfaatkan fitur pemindai kamera bawaan Google Drive di HP Android untuk menghasilkan scan dokumen rapi berformat PDF otomatis.
                            </p>
                            <div class="mt-4 pt-4 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                <p class="text-xs text-brand-muted font-medium">
                                    Estimasi: 4 Menit &middot; Tingkat: Menengah
                                </p>
                                <a
                                    href="/panduan/scan-dokumen-kamera-hp-pdf"
                                    class="min-h-[44px] px-5 py-2.5 rounded-xl bg-brand-dark hover:bg-brand-darkHover text-white text-xs sm:text-sm font-semibold inline-flex items-center justify-center gap-2 transition-colors w-full sm:w-auto shrink-0"
                                >
                                    <span>Baca Panduan</span>
                                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <line x1="5" y1="12" x2="19" y2="12"></line>
                                        <polyline points="12 5 19 12 12 19"></polyline>
                                    </svg>
                                </a>
                            </div>
                        </article>

                        <!-- Result 5 (additional guide for Memori HP searches) -->
                        <article
                            data-result-card
                            data-category="Perangkat & HP"
                            data-level="Pemula"
                            data-keywords="mengatasi memori hp penuh terus padahal galeri foto sudah bersih penyimpanan android cache"
                            class="bg-brand-surface rounded-2xl border border-brand-border hover:border-brand-borderStrong transition-colors p-5 sm:p-6"
                        >
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-brand-successBg text-brand-successText text-[11px] font-semibold">
                                Perangkat &amp; HP
                            </span>
                            <h2 class="mt-3 text-base sm:text-lg font-bold text-brand-dark leading-snug">
                                Mengatasi Memori HP Penuh Terus Padahal Galeri Foto Sudah Bersih
                            </h2>
                            <p class="mt-1.5 text-xs sm:text-sm text-brand-secondary leading-relaxed">
                                Bersihkan tumpukan cache aplikasi dan berkas unduhan tersembunyi di Android tanpa menghapus foto atau percakapan penting Anda.
                            </p>
                            <div class="mt-4 pt-4 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                <p class="text-xs text-brand-muted font-medium">
                                    Estimasi: 4 Menit &middot; Tingkat: Pemula
                                </p>
                                <a
                                    href="/panduan/mengatasi-memori-hp-penuh"
                                    class="min-h-[44px] px-5 py-2.5 rounded-xl bg-brand-dark hover:bg-brand-darkHover text-white text-xs sm:text-sm font-semibold inline-flex items-center justify-center gap-2 transition-colors w-full sm:w-auto shrink-0"
                                >
                                    <span>Baca Panduan</span>
                                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <line x1="5" y1="12" x2="19" y2="12"></line>
                                        <polyline points="12 5 19 12 12 19"></polyline>
                                    </svg>
                                </a>
                            </div>
                        </article>

                        <!-- Result 6 (Email) -->
                        <article
                            data-result-card
                            data-category="Komunikasi & Email"
                            data-level="Pemula"
                            data-keywords="langkah aman mengirim berkas lebih dari 25 mb melalui email lampiran gmail google drive"
                            class="bg-brand-surface rounded-2xl border border-brand-border hover:border-brand-borderStrong transition-colors p-5 sm:p-6"
                        >
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-brand-successBg text-brand-successText text-[11px] font-semibold">
                                Komunikasi &amp; Email
                            </span>
                            <h2 class="mt-3 text-base sm:text-lg font-bold text-brand-dark leading-snug">
                                Langkah Aman Mengirim Berkas Lebih dari 25 MB Melalui Email
                            </h2>
                            <p class="mt-1.5 text-xs sm:text-sm text-brand-secondary leading-relaxed">
                                Unggah berkas berukuran besar ke Google Drive lalu sisipkan tautan aksesnya di email agar tetap terkirim tanpa ditolak batas lampiran.
                            </p>
                            <div class="mt-4 pt-4 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                <p class="text-xs text-brand-muted font-medium">
                                    Estimasi: 3 Menit &middot; Tingkat: Pemula
                                </p>
                                <a
                                    href="/panduan/kirim-berkas-email-besar"
                                    class="min-h-[44px] px-5 py-2.5 rounded-xl bg-brand-dark hover:bg-brand-darkHover text-white text-xs sm:text-sm font-semibold inline-flex items-center justify-center gap-2 transition-colors w-full sm:w-auto shrink-0"
                                >
                                    <span>Baca Panduan</span>
                                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <line x1="5" y1="12" x2="19" y2="12"></line>
                                        <polyline points="12 5 19 12 12 19"></polyline>
                                    </svg>
                                </a>
                            </div>
                        </article>

                        <!-- Result 7 (M-Paspor) -->
                        <article
                            data-result-card
                            data-category="Layanan Publik Digital"
                            data-level="Menengah"
                            data-keywords="panduan mengakses layanan antrean paspor via aplikasi m-paspor imigrasi"
                            class="bg-brand-surface rounded-2xl border border-brand-border hover:border-brand-borderStrong transition-colors p-5 sm:p-6"
                        >
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-brand-successBg text-brand-successText text-[11px] font-semibold">
                                Layanan Publik Digital
                            </span>
                            <h2 class="mt-3 text-base sm:text-lg font-bold text-brand-dark leading-snug">
                                Panduan Mengakses Layanan Antrean Paspor via Aplikasi M-Paspor
                            </h2>
                            <p class="mt-1.5 text-xs sm:text-sm text-brand-secondary leading-relaxed">
                                Tahapan daftar akun M-Paspor, pilih kantor imigrasi terdekat, unggah dokumen persyaratan, hingga pembayaran kode billing resmi.
                            </p>
                            <div class="mt-4 pt-4 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                <p class="text-xs text-brand-muted font-medium">
                                    Estimasi: 6 Menit &middot; Tingkat: Menengah
                                </p>
                                <a
                                    href="/panduan/antrean-paspor-m-paspor"
                                    class="min-h-[44px] px-5 py-2.5 rounded-xl bg-brand-dark hover:bg-brand-darkHover text-white text-xs sm:text-sm font-semibold inline-flex items-center justify-center gap-2 transition-colors w-full sm:w-auto shrink-0"
                                >
                                    <span>Baca Panduan</span>
                                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <line x1="5" y1="12" x2="19" y2="12"></line>
                                        <polyline points="12 5 19 12 12 19"></polyline>
                                    </svg>
                                </a>
                            </div>
                        </article>
                    </div>

                    <!-- Empty State -->
                    <div id="results-empty" class="hidden p-6 sm:p-8 rounded-2xl bg-brand-surface border border-brand-border text-center">
                        <h2 class="text-base font-bold text-brand-dark">
                            Tidak ada panduan yang cocok dengan filter saat ini
                        </h2>
                        <p id="results-empty-reason" class="mt-1.5 text-xs sm:text-sm text-brand-secondary max-w-md mx-auto">
                            Coba hapus beberapa filter kategori atau tingkat kesulitan, atau ajukan kendala Anda kepada relawan digital kami.
                        </p>
                        <div class="mt-5 flex flex-col sm:flex-row items-center justify-center gap-3">
                            <button
                                type="button"
                                id="empty-reset-btn"
                                class="min-h-[44px] px-5 py-2.5 rounded-xl border border-brand-borderStrong bg-brand-surface hover:bg-brand-subtle text-brand-dark text-sm font-semibold transition-colors w-full sm:w-auto"
                            >
                                Reset Filter Pencarian
                            </button>
                            <a
                                href="/tanya-relawan"
                                class="min-h-[44px] px-5 py-2.5 rounded-xl bg-brand-dark hover:bg-brand-darkHover text-white text-sm font-semibold inline-flex items-center justify-center transition-colors w-full sm:w-auto"
                            >
                                Ajukan ke Relawan Digital
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- BOTTOM CTA BANNER -->
            <section class="mt-8 sm:mt-10 pb-4" aria-labelledby="heading-cta-search">
                <div class="rounded-2xl bg-brand-surface border border-brand-border p-6 sm:p-8 flex flex-col md:flex-row md:items-center justify-between gap-5">
                    <div class="max-w-2xl">
                        <h2 id="heading-cta-search" class="text-base sm:text-lg font-extrabold text-brand-dark">
                            Tidak menemukan solusi yang sesuai dengan masalah Anda?
                        </h2>
                        <p class="mt-1.5 text-xs sm:text-sm text-brand-secondary leading-relaxed">
                            Jangan menyerah! Ajukan kendala dan screenshot Anda kepada Relawan Digital secara cuma-cuma.
                        </p>
                    </div>
                    <a
                        href="/tanya-relawan"
                        class="min-h-[44px] px-6 py-3 rounded-xl bg-brand-dark hover:bg-brand-darkHover text-white text-xs sm:text-sm font-semibold inline-flex items-center justify-center gap-2 transition-colors shrink-0 w-full md:w-auto"
                    >
                        <span>Ajukan ke Relawan Digital</span>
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
            <button
                type="button"
                id="portal-modal-trigger"
                class="min-h-[44px] sm:min-h-0 py-2 sm:py-0 font-semibold text-brand-secondary hover:text-brand-dark transition-colors inline-flex items-center gap-1"
            >
                <span>Portal Admin &amp; Relawan (Segera Hadir)</span>
            </button>
        </div>
    </footer>

    <!-- PORTAL MODAL -->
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
            // Mobile Navbar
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

            // Mobile Filter Toggle
            const mobileFilterToggle = document.getElementById('mobile-filter-toggle');
            const filterSidebar = document.getElementById('filter-sidebar');
            const mobileFilterChevron = document.getElementById('mobile-filter-chevron');

            mobileFilterToggle.addEventListener('click', function () {
                const isOpen = mobileFilterToggle.getAttribute('aria-expanded') === 'true';
                mobileFilterToggle.setAttribute('aria-expanded', String(!isOpen));
                filterSidebar.classList.toggle('hidden', isOpen);
                mobileFilterChevron.textContent = isOpen ? 'Tampilkan' : 'Sembunyikan';
            });

            // Search & Facet Filtering
            const refineForm = document.getElementById('refine-search-form');
            const refineInput = document.getElementById('refine-search-input');
            const refineError = document.getElementById('refine-search-error');
            const queryHeading = document.getElementById('query-heading');
            const resultsCountPill = document.getElementById('results-count-pill');
            const resultsList = document.getElementById('results-list');
            const resultsLoading = document.getElementById('results-loading');
            const resultsEmpty = document.getElementById('results-empty');
            const resultsEmptyReason = document.getElementById('results-empty-reason');
            const resetFiltersBtn = document.getElementById('reset-filters-btn');
            const emptyResetBtn = document.getElementById('empty-reset-btn');

            const resultCards = Array.from(document.querySelectorAll('[data-result-card]'));
            const categoryCheckboxes = Array.from(document.querySelectorAll('.filter-category'));
            const levelCheckboxes = Array.from(document.querySelectorAll('.filter-level'));

            let currentQuery = refineInput.value.trim();

            function tokenize(text) {
                return text
                    .toLowerCase()
                    .split(/\s+/)
                    .filter(function (token) {
                        return token.length > 1 && !['ke', 'di', 'dan', 'atau', 'yang', 'untuk', 'ubah'].includes(token);
                    });
            }

            function cardMatchesQuery(card, query) {
                if (!query) return true;
                const haystack = (card.textContent + ' ' + (card.dataset.keywords || '')).toLowerCase();
                const qLower = query.toLowerCase();
                if (haystack.includes(qLower)) return true;

                const tokens = tokenize(query);
                if (tokens.length === 0) return haystack.includes(qLower);
                return tokens.some(function (token) {
                    return haystack.includes(token);
                });
            }

            function updateFacetCounts() {
                const queryMatchedCards = resultCards.filter(function (card) {
                    return cardMatchesQuery(card, currentQuery);
                });

                document.querySelectorAll('[data-count-category]').forEach(function (el) {
                    const cat = el.dataset.countCategory;
                    const count = queryMatchedCards.filter(function (card) {
                        return card.dataset.category === cat;
                    }).length;
                    el.textContent = '(' + count + ')';
                });

                document.querySelectorAll('[data-count-level]').forEach(function (el) {
                    const lvl = el.dataset.countLevel;
                    const count = queryMatchedCards.filter(function (card) {
                        return card.dataset.level === lvl;
                    }).length;
                    el.textContent = '(' + count + ')';
                });
            }

            function applyFilters(withBriefLoading) {
                const selectedCategories = categoryCheckboxes
                    .filter(function (cb) { return cb.checked; })
                    .map(function (cb) { return cb.value; });
                const selectedLevels = levelCheckboxes
                    .filter(function (cb) { return cb.checked; })
                    .map(function (cb) { return cb.value; });

                function render() {
                    let visibleCount = 0;

                    resultCards.forEach(function (card) {
                        const matchQuery = cardMatchesQuery(card, currentQuery);
                        const matchCategory = selectedCategories.length === 0 || selectedCategories.includes(card.dataset.category);
                        const matchLevel = selectedLevels.length === 0 || selectedLevels.includes(card.dataset.level);
                        const show = matchQuery && matchCategory && matchLevel;

                        card.classList.toggle('hidden', !show);
                        if (show) visibleCount++;
                    });

                    resultsLoading.classList.add('hidden');
                    resultsList.classList.toggle('hidden', visibleCount === 0);
                    resultsEmpty.classList.toggle('hidden', visibleCount > 0);

                    queryHeading.textContent = currentQuery || 'Semua Panduan';
                    resultsCountPill.textContent = 'Menampilkan ' + visibleCount + ' panduan relevan';

                    if (visibleCount === 0) {
                        resultsEmptyReason.textContent = currentQuery
                            ? 'Tidak ditemukan panduan untuk "' + currentQuery + '" dengan filter yang aktif. Coba reset filter atau ajukan ke Relawan Digital.'
                            : 'Tidak ada panduan yang cocok dengan kombinasi filter kategori dan tingkat kesulitan.';
                    }

                    updateFacetCounts();
                }

                if (withBriefLoading) {
                    resultsList.classList.add('hidden');
                    resultsEmpty.classList.add('hidden');
                    resultsLoading.classList.remove('hidden');
                    window.setTimeout(render, 120);
                } else {
                    render();
                }
            }

            function resetAllFilters() {
                categoryCheckboxes.forEach(function (cb) { cb.checked = false; });
                levelCheckboxes.forEach(function (cb) { cb.checked = false; });
                refineError.classList.add('hidden');
                applyFilters(false);
            }

            categoryCheckboxes.forEach(function (cb) {
                cb.addEventListener('change', function () { applyFilters(false); });
            });

            levelCheckboxes.forEach(function (cb) {
                cb.addEventListener('change', function () { applyFilters(false); });
            });

            refineForm.addEventListener('submit', function (event) {
                event.preventDefault();
                const val = refineInput.value.trim();
                if (!val) {
                    refineError.classList.remove('hidden');
                    refineInput.focus();
                    return;
                }
                refineError.classList.add('hidden');
                currentQuery = val;
                applyFilters(true);
            });

            refineInput.addEventListener('input', function () {
                if (refineInput.value.trim()) {
                    refineError.classList.add('hidden');
                }
                currentQuery = refineInput.value.trim();
                applyFilters(false);
            });

            resetFiltersBtn.addEventListener('click', resetAllFilters);
            emptyResetBtn.addEventListener('click', resetAllFilters);

            // Initial render
            applyFilters(false);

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
