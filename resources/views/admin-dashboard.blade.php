<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin &amp; Analitik - Klik Solusi</title>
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
                            successBg: '#ECFDF5',
                            successText: '#047857',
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
        a[href], button:not(:disabled), select:not(:disabled) { cursor: pointer; }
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
<body class="min-h-screen flex bg-brand-canvas text-brand-text overflow-x-hidden">
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-[100] focus:px-4 focus:py-2 focus:bg-brand-dark focus:text-white focus:rounded-lg focus:text-sm focus:font-semibold">
        Langsung ke konten utama
    </a>

    <!-- MOBILE SIDEBAR BACKDROP -->
    <div id="sidebar-backdrop" class="hidden fixed inset-0 z-40 bg-slate-900/40 lg:hidden" aria-hidden="true"></div>

    <!-- SIDEBAR -->
    <aside
        id="admin-sidebar"
        class="fixed inset-y-0 left-0 z-50 w-64 bg-brand-surface border-r border-brand-border flex flex-col justify-between transform -translate-x-full lg:translate-x-0 lg:static transition-transform"
        aria-label="Navigasi Admin"
    >
        <div>
            <div class="h-16 sm:h-[72px] px-5 border-b border-brand-border flex items-center justify-between gap-2">
                <a href="/" class="flex items-center gap-2.5 rounded-lg py-1">
                    <span class="w-8 h-8 rounded-lg bg-brand-dark flex items-center justify-center text-white shrink-0" aria-hidden="true">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon>
                        </svg>
                    </span>
                    <div>
                        <span class="block text-sm font-bold text-brand-dark leading-none">KlikSolusi</span>
                        <span class="inline-block mt-1 px-1.5 py-0.5 rounded bg-brand-infoBg text-brand-infoText text-[10px] font-bold uppercase">Admin</span>
                    </div>
                </a>
                <button type="button" id="close-sidebar-btn" class="lg:hidden w-9 h-9 rounded-lg hover:bg-brand-subtle inline-flex items-center justify-center text-brand-secondary" aria-label="Tutup menu samping">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <line x1="18" y1="6" x2="6" y2="18"></line>
                        <line x1="6" y1="6" x2="18" y2="18"></line>
                    </svg>
                </button>
            </div>

            <nav class="p-4 space-y-1">
                <p class="px-3 pb-2 text-[10px] font-bold uppercase tracking-wider text-brand-muted">Menu Utama</p>
                <a href="/admin/dashboard" aria-current="page" class="flex items-center gap-3 min-h-[44px] px-3 rounded-xl bg-brand-subtle text-brand-dark text-xs sm:text-sm font-bold">
                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="18" y1="20" x2="18" y2="10"></line><line x1="12" y1="20" x2="12" y2="4"></line><line x1="6" y1="20" x2="6" y2="14"></line></svg>
                    <span>Dashboard Analitik</span>
                </a>
                <a href="/katalog" class="flex items-center justify-between gap-2 min-h-[44px] px-3 rounded-xl text-brand-secondary hover:bg-brand-subtle hover:text-brand-dark text-xs sm:text-sm font-medium transition-colors">
                    <span class="flex items-center gap-3">
                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path></svg>
                        <span>Kelola Panduan</span>
                    </span>
                    <span class="px-2 py-0.5 rounded-md bg-brand-subtle text-[11px] font-semibold text-brand-secondary">9</span>
                </a>
                <a href="#topik-populer" class="sidebar-anchor flex items-center justify-between gap-2 min-h-[44px] px-3 rounded-xl text-brand-secondary hover:bg-brand-subtle hover:text-brand-dark text-xs sm:text-sm font-medium transition-colors">
                    <span class="flex items-center gap-3">
                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"></path></svg>
                        <span>Kategori Masalah</span>
                    </span>
                    <span class="px-2 py-0.5 rounded-md bg-brand-subtle text-[11px] font-semibold text-brand-secondary">5</span>
                </a>
                <a href="/relawan/tiket" class="flex items-center justify-between gap-2 min-h-[44px] px-3 rounded-xl text-brand-secondary hover:bg-brand-subtle hover:text-brand-dark text-xs sm:text-sm font-medium transition-colors">
                    <span class="flex items-center gap-3">
                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
                        <span>Tiket Relawan</span>
                    </span>
                    <span class="px-2 py-0.5 rounded-md bg-amber-50 text-amber-800 text-[11px] font-semibold">3</span>
                </a>
                <a href="#umpan-balik" class="sidebar-anchor flex items-center gap-3 min-h-[44px] px-3 rounded-xl text-brand-secondary hover:bg-brand-subtle hover:text-brand-dark text-xs sm:text-sm font-medium transition-colors">
                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"></polyline></svg>
                    <span>Umpan Balik</span>
                </a>
            </nav>
        </div>

        <div class="p-4 border-t border-brand-border flex items-center justify-between gap-2">
            <div class="flex items-center gap-2.5 min-w-0">
                <span class="w-9 h-9 rounded-full bg-brand-dark text-white text-xs font-bold inline-flex items-center justify-center shrink-0" aria-hidden="true">AD</span>
                <div class="min-w-0">
                    <p class="text-xs font-bold text-brand-dark truncate">Admin Pengelola</p>
                    <p class="text-[11px] text-brand-muted truncate">Portal Internal</p>
                </div>
            </div>
            <a href="/portal-login" class="w-9 h-9 rounded-lg hover:bg-brand-subtle text-brand-secondary hover:text-brand-dark inline-flex items-center justify-center shrink-0" aria-label="Keluar ke halaman login portal" title="Keluar">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                    <polyline points="16 17 21 12 16 7"></polyline>
                    <line x1="21" y1="12" x2="9" y2="12"></line>
                </svg>
            </a>
        </div>
    </aside>

    <!-- MAIN WORKSPACE -->
    <div class="flex-1 min-w-0 flex flex-col">
        <!-- TOPBAR -->
        <header class="bg-brand-surface border-b border-brand-border sticky top-0 z-30">
            <div class="px-4 sm:px-6 lg:px-8 h-16 sm:h-[72px] flex items-center justify-between gap-3">
                <div class="flex items-center gap-3 min-w-0">
                    <button
                        type="button"
                        id="open-sidebar-btn"
                        class="lg:hidden w-11 h-11 rounded-xl border border-brand-border bg-brand-surface text-brand-dark inline-flex items-center justify-center shrink-0"
                        aria-expanded="false"
                        aria-controls="admin-sidebar"
                        aria-label="Buka menu admin"
                    >
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <line x1="3" y1="6" x2="21" y2="6"></line>
                            <line x1="3" y1="12" x2="21" y2="12"></line>
                            <line x1="3" y1="18" x2="21" y2="18"></line>
                        </svg>
                    </button>
                    <h1 class="text-sm sm:text-base font-extrabold text-brand-dark truncate">
                        Dashboard Analitik &amp; Laporan Performa
                    </h1>
                </div>

                <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                    <div class="hidden md:block relative w-56">
                        <label for="admin-table-search" class="sr-only">Cari panduan di tabel</label>
                        <svg class="w-4 h-4 text-brand-muted absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="11" cy="11" r="8"></circle>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                        </svg>
                        <input
                            type="search"
                            id="admin-table-search"
                            placeholder="Cari panduan..."
                            class="w-full min-h-[40px] pl-9 pr-3 py-1.5 rounded-xl bg-brand-canvas border border-brand-border text-xs text-brand-dark placeholder-brand-muted focus:border-brand-dark focus:bg-brand-surface focus:outline-none"
                        >
                    </div>
                    <span class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-brand-successBg text-brand-successText text-xs font-semibold">
                        Data Contoh (Pratinjau)
                    </span>
                    <button
                        type="button"
                        id="download-report-btn"
                        class="min-h-[40px] px-3.5 py-2 rounded-xl bg-brand-dark hover:bg-brand-darkHover text-white text-xs font-semibold inline-flex items-center gap-1.5 transition-colors"
                    >
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                            <polyline points="7 10 12 15 17 10"></polyline>
                            <line x1="12" y1="15" x2="12" y2="3"></line>
                        </svg>
                        <span>Unduh CSV</span>
                    </button>
                </div>
            </div>
        </header>

        <main id="main-content" class="flex-1 p-4 sm:p-6 lg:p-8 space-y-6">
            <!-- NOTICE BANNER -->
            <p class="text-xs text-brand-secondary bg-brand-surface border border-brand-border rounded-xl px-4 py-2.5">
                <strong>Catatan Pratinjau:</strong> Angka metrik di bawah ini adalah data contoh antarmuka sebelum terhubung ke basis data analitik produksi.
            </p>

            <!-- KPI SUMMARY ROW -->
            <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4" aria-label="Ringkasan metrik contoh">
                <div class="bg-brand-surface rounded-2xl border border-brand-border p-4 sm:p-5">
                    <p class="text-xs font-medium text-brand-muted">Total Pengunjung [DATA CONTOH]</p>
                    <p class="mt-2 text-2xl font-extrabold text-brand-dark">12.480</p>
                    <p class="mt-1 text-xs font-semibold text-brand-successText">Periode pratinjau</p>
                </div>

                <div class="bg-brand-surface rounded-2xl border border-brand-border p-4 sm:p-5">
                    <p class="text-xs font-medium text-brand-muted">Panduan Aktif di Katalog</p>
                    <p class="mt-2 text-2xl font-extrabold text-brand-dark">9 Panduan</p>
                    <p class="mt-1 text-xs text-brand-muted">5 Kategori tersedia</p>
                </div>

                <div class="bg-brand-surface rounded-2xl border border-brand-border p-4 sm:p-5">
                    <p class="text-xs font-medium text-brand-muted">Rasio Solusi Berhasil [DATA CONTOH]</p>
                    <p class="mt-2 text-2xl font-extrabold text-brand-dark">94,5%</p>
                    <p class="mt-1 text-xs text-brand-muted">Contoh umpan balik</p>
                </div>

                <div class="bg-brand-surface rounded-2xl border border-brand-border p-4 sm:p-5">
                    <p class="text-xs font-medium text-brand-muted">Antrean Pertanyaan Relawan</p>
                    <p class="mt-2 text-2xl font-extrabold text-brand-dark">3 Tiket</p>
                    <a href="/relawan/tiket" class="mt-1 inline-block text-xs font-semibold text-brand-infoText hover:underline underline-offset-4">
                        Buka Panel Relawan &rarr;
                    </a>
                </div>
            </section>

            <!-- MIDDLE ROW: TOP SEARCHED TOPICS + LATEST FEEDBACK -->
            <div class="grid grid-cols-1 xl:grid-cols-12 gap-5">
                <!-- Topics Chart -->
                <section id="topik-populer" class="xl:col-span-7 bg-brand-surface rounded-2xl border border-brand-border p-5 sm:p-6" aria-labelledby="heading-topics">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">
                        <div>
                            <h2 id="heading-topics" class="text-sm sm:text-base font-bold text-brand-dark">
                                Topik Permasalahan Terbanyak [DATA CONTOH]
                            </h2>
                            <p class="text-xs text-brand-muted">Distribusi pencarian pengunjung berdasarkan topik panduan.</p>
                        </div>
                        <label for="period-select" class="sr-only">Pilih periode laporan</label>
                        <select id="period-select" class="min-h-[38px] px-3 py-1.5 rounded-xl bg-brand-canvas border border-brand-border text-xs font-semibold text-brand-dark focus:border-brand-dark focus:outline-none">
                            <option value="7d">7 Hari Terakhir</option>
                            <option value="30d">30 Hari Terakhir</option>
                        </select>
                    </div>

                    <div id="topics-bars" class="space-y-4"></div>
                </section>

                <!-- Feedback Feed -->
                <section id="umpan-balik" class="xl:col-span-5 bg-brand-surface rounded-2xl border border-brand-border p-5 sm:p-6" aria-labelledby="heading-feedback-feed">
                    <h2 id="heading-feedback-feed" class="text-sm sm:text-base font-bold text-brand-dark">
                        Contoh Umpan Balik Pengguna
                    </h2>
                    <p class="text-xs text-brand-muted mb-4">Tampilan respon anonim dari halaman detail panduan.</p>

                    <div class="space-y-3">
                        <article class="rounded-xl bg-brand-canvas border border-brand-border p-3.5">
                            <div class="flex items-center justify-between gap-2 text-xs">
                                <span class="px-2 py-0.5 rounded-md bg-brand-successBg text-brand-successText font-semibold">Berhasil</span>
                                <span class="text-brand-muted">Contoh masukan</span>
                            </div>
                            <p class="mt-2 text-xs text-brand-dark leading-relaxed">
                                &ldquo;Langkah ubah Word ke PDF mudah diikuti tanpa perlu pasang aplikasi tambahan.&rdquo;
                            </p>
                            <p class="mt-1.5 text-[11px] text-brand-muted">Oleh: Pengunjung Anonim (Contoh)</p>
                        </article>

                        <article class="rounded-xl bg-brand-canvas border border-brand-border p-3.5">
                            <div class="flex items-center justify-between gap-2 text-xs">
                                <span class="px-2 py-0.5 rounded-md bg-brand-successBg text-brand-successText font-semibold">Berhasil</span>
                                <span class="text-brand-muted">Contoh masukan</span>
                            </div>
                            <p class="mt-2 text-xs text-brand-dark leading-relaxed">
                                &ldquo;Panduan membersihkan folder sampah di galeri langsung membuat memori HP lebih lega.&rdquo;
                            </p>
                            <p class="mt-1.5 text-[11px] text-brand-muted">Oleh: Pengunjung Anonim (Contoh)</p>
                        </article>
                    </div>
                </section>
            </div>

            <!-- TABLE: GUIDE PERFORMANCE -->
            <section class="bg-brand-surface rounded-2xl border border-brand-border p-5 sm:p-6" aria-labelledby="heading-table">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
                    <div>
                        <h2 id="heading-table" class="text-sm sm:text-base font-bold text-brand-dark">
                            Daftar Panduan &amp; Ringkasan Interaksi [DATA CONTOH]
                        </h2>
                        <p class="text-xs text-brand-muted">Klik judul untuk membuka tampilan detail panduan.</p>
                    </div>
                    <div class="md:hidden">
                        <label for="admin-table-search-mobile" class="sr-only">Cari panduan di tabel</label>
                        <input
                            type="search"
                            id="admin-table-search-mobile"
                            placeholder="Cari judul panduan..."
                            class="w-full min-h-[40px] px-3 py-1.5 rounded-xl bg-brand-canvas border border-brand-border text-xs text-brand-dark placeholder-brand-muted focus:border-brand-dark focus:outline-none"
                        >
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse min-w-[640px]">
                        <thead>
                            <tr class="border-b border-brand-border text-[11px] font-bold uppercase tracking-wider text-brand-muted">
                                <th class="py-3 pr-4">Judul Panduan</th>
                                <th class="py-3 px-3">Kategori</th>
                                <th class="py-3 px-3">Total Dilihat (Contoh)</th>
                                <th class="py-3 px-3">Estimasi</th>
                                <th class="py-3 pl-3">Status</th>
                            </tr>
                        </thead>
                        <tbody id="admin-guides-tbody" class="divide-y divide-slate-100 text-xs sm:text-sm">
                            <tr data-table-row>
                                <td class="py-3.5 pr-4 font-bold text-brand-dark">
                                    <a href="/panduan/ubah-dokumen-word-ke-pdf" class="hover:underline underline-offset-4">Cara Mengubah Dokumen Word Menjadi PDF</a>
                                </td>
                                <td class="py-3.5 px-3 text-brand-secondary">Dokumen &amp; Office</td>
                                <td class="py-3.5 px-3 font-semibold text-brand-dark">6.420 x</td>
                                <td class="py-3.5 px-3 text-brand-secondary">3 Menit</td>
                                <td class="py-3.5 pl-3"><span class="px-2.5 py-1 rounded-md bg-brand-successBg text-brand-successText text-xs font-semibold">Aktif</span></td>
                            </tr>
                            <tr data-table-row>
                                <td class="py-3.5 pr-4 font-bold text-brand-dark">
                                    <a href="/panduan/mengatasi-memori-hp-penuh" class="hover:underline underline-offset-4">Mengatasi Memori HP Penuh Terus</a>
                                </td>
                                <td class="py-3.5 px-3 text-brand-secondary">Perangkat &amp; HP</td>
                                <td class="py-3.5 px-3 font-semibold text-brand-dark">5.810 x</td>
                                <td class="py-3.5 px-3 text-brand-secondary">4 Menit</td>
                                <td class="py-3.5 pl-3"><span class="px-2.5 py-1 rounded-md bg-brand-successBg text-brand-successText text-xs font-semibold">Aktif</span></td>
                            </tr>
                            <tr data-table-row>
                                <td class="py-3.5 pr-4 font-bold text-brand-dark">
                                    <a href="/panduan/kirim-berkas-email-besar" class="hover:underline underline-offset-4">Langkah Aman Kirim File Besar (&gt;25 MB)</a>
                                </td>
                                <td class="py-3.5 px-3 text-brand-secondary">Komunikasi &amp; Email</td>
                                <td class="py-3.5 px-3 font-semibold text-brand-dark">4.290 x</td>
                                <td class="py-3.5 px-3 text-brand-secondary">3 Menit</td>
                                <td class="py-3.5 pl-3"><span class="px-2.5 py-1 rounded-md bg-brand-successBg text-brand-successText text-xs font-semibold">Aktif</span></td>
                            </tr>
                            <tr data-table-row>
                                <td class="py-3.5 pr-4 font-bold text-brand-dark">
                                    <a href="/panduan/membuat-kuesioner-google-forms" class="hover:underline underline-offset-4">Membuat Formulir Pendaftaran Google Forms</a>
                                </td>
                                <td class="py-3.5 px-3 text-brand-secondary">Penyimpanan &amp; Cloud</td>
                                <td class="py-3.5 px-3 font-semibold text-brand-dark">3.120 x</td>
                                <td class="py-3.5 px-3 text-brand-secondary">5 Menit</td>
                                <td class="py-3.5 pl-3"><span class="px-2.5 py-1 rounded-md bg-brand-successBg text-brand-successText text-xs font-semibold">Aktif</span></td>
                            </tr>
                            <tr data-table-row>
                                <td class="py-3.5 pr-4 font-bold text-brand-dark">
                                    <a href="/panduan/antrean-paspor-m-paspor" class="hover:underline underline-offset-4">Panduan Layanan Antrean Paspor via M-Paspor</a>
                                </td>
                                <td class="py-3.5 px-3 text-brand-secondary">Layanan Publik Digital</td>
                                <td class="py-3.5 px-3 font-semibold text-brand-dark">2.450 x</td>
                                <td class="py-3.5 px-3 text-brand-secondary">6 Menit</td>
                                <td class="py-3.5 pl-3"><span class="px-2.5 py-1 rounded-md bg-brand-successBg text-brand-successText text-xs font-semibold">Aktif</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <p id="admin-table-empty" class="hidden py-6 text-center text-xs sm:text-sm text-brand-secondary">
                    Tidak ada panduan yang cocok dengan pencarian Anda.
                </p>

                <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs text-brand-muted">
                    <span id="admin-table-count">Menampilkan 5 panduan</span>
                    <a href="/katalog" class="font-semibold text-brand-infoText hover:underline underline-offset-4">
                        Lihat Semua di Katalog &rarr;
                    </a>
                </div>
            </section>
        </main>
    </div>

    <script>
        (function () {
            const sidebar = document.getElementById('admin-sidebar');
            const backdrop = document.getElementById('sidebar-backdrop');
            const openBtn = document.getElementById('open-sidebar-btn');
            const closeBtn = document.getElementById('close-sidebar-btn');

            function setSidebar(open) {
                sidebar.classList.toggle('-translate-x-full', !open);
                backdrop.classList.toggle('hidden', !open);
                openBtn.setAttribute('aria-expanded', String(open));
            }

            openBtn.addEventListener('click', function () { setSidebar(true); });
            closeBtn.addEventListener('click', function () { setSidebar(false); });
            backdrop.addEventListener('click', function () { setSidebar(false); });
            document.querySelectorAll('.sidebar-anchor').forEach(function (a) {
                a.addEventListener('click', function () { setSidebar(false); });
            });
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && !backdrop.classList.contains('hidden')) {
                    setSidebar(false);
                    openBtn.focus();
                }
            });

            // Topics bar chart data
            const topicData = {
                '7d': [
                    { name: 'Ubah Dokumen Word/Foto ke PDF', count: 4820, pct: 85 },
                    { name: 'Memori HP Penuh & Bersihkan File Sampah', count: 3650, pct: 66 },
                    { name: 'Cadangkan & Pulihkan Chat WhatsApp', count: 2410, pct: 44 },
                    { name: 'Kelola File & Izin Berbagi Google Drive', count: 1840, pct: 34 },
                    { name: 'Layanan Antrean Paspor via M-Paspor', count: 1290, pct: 24 }
                ],
                '30d': [
                    { name: 'Ubah Dokumen Word/Foto ke PDF', count: 16400, pct: 90 },
                    { name: 'Memori HP Penuh & Bersihkan File Sampah', count: 13200, pct: 72 },
                    { name: 'Cadangkan & Pulihkan Chat WhatsApp', count: 8950, pct: 49 },
                    { name: 'Kelola File & Izin Berbagi Google Drive', count: 6780, pct: 38 },
                    { name: 'Layanan Antrean Paspor via M-Paspor', count: 4910, pct: 27 }
                ]
            };

            const barsEl = document.getElementById('topics-bars');
            const periodSelect = document.getElementById('period-select');

            function renderBars(period) {
                const list = topicData[period] || topicData['7d'];
                barsEl.innerHTML = list.map(function (item) {
                    return '<div>' +
                        '<div class="flex items-center justify-between gap-2 text-xs mb-1.5">' +
                        '<span class="font-semibold text-brand-dark">' + item.name + '</span>' +
                        '<span class="font-bold text-brand-dark shrink-0">' + item.count.toLocaleString('id-ID') + ' pencarian</span>' +
                        '</div>' +
                        '<div class="w-full h-2.5 rounded-full bg-brand-subtle overflow-hidden">' +
                        '<div class="h-full rounded-full bg-blue-600" style="width:' + item.pct + '%"></div>' +
                        '</div>' +
                        '</div>';
                }).join('');
            }
            renderBars('7d');
            periodSelect.addEventListener('change', function () { renderBars(periodSelect.value); });

            // Table Search
            const searchDesktop = document.getElementById('admin-table-search');
            const searchMobile = document.getElementById('admin-table-search-mobile');
            const rows = Array.from(document.querySelectorAll('[data-table-row]'));
            const tableEmpty = document.getElementById('admin-table-empty');
            const tableCount = document.getElementById('admin-table-count');

            function filterTable(queryRaw) {
                const q = queryRaw.trim().toLowerCase();
                let visible = 0;
                rows.forEach(function (row) {
                    const show = !q || row.textContent.toLowerCase().includes(q);
                    row.classList.toggle('hidden', !show);
                    if (show) visible++;
                });
                tableEmpty.classList.toggle('hidden', visible > 0);
                tableCount.textContent = 'Menampilkan ' + visible + ' dari ' + rows.length + ' panduan';
            }

            searchDesktop.addEventListener('input', function () {
                searchMobile.value = searchDesktop.value;
                filterTable(searchDesktop.value);
            });
            searchMobile.addEventListener('input', function () {
                searchDesktop.value = searchMobile.value;
                filterTable(searchMobile.value);
            });

            // CSV Download
            document.getElementById('download-report-btn').addEventListener('click', function () {
                const lines = ['Judul Panduan,Kategori,Total Dilihat (Contoh),Estimasi'];
                rows.forEach(function (row) {
                    if (!row.classList.contains('hidden')) {
                        const cells = row.querySelectorAll('td');
                        lines.push('"' + cells[0].textContent.trim() + '","' + cells[1].textContent.trim() + '","' + cells[2].textContent.trim() + '","' + cells[3].textContent.trim() + '"');
                    }
                });
                const blob = new Blob([lines.join('\n')], { type: 'text/csv;charset=utf-8;' });
                const url = URL.createObjectURL(blob);
                const a = document.createElement('a');
                a.href = url;
                a.download = 'laporan-panduan-kliksolusi.csv';
                document.body.appendChild(a);
                a.click();
                document.body.removeChild(a);
                URL.revokeObjectURL(url);
            });
        })();
    </script>
</body>
</html>
