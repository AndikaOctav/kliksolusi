<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang KlikSolusi - Pusat Panduan Digital Terbuka</title>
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
        a[href], button:not(:disabled), summary { cursor: pointer; }
        button:disabled { cursor: not-allowed; }
        :focus-visible { outline: 2px solid #1E1E2D; outline-offset: 2px; }
        details > summary { list-style: none; }
        details > summary::-webkit-details-marker { display: none; }
        details[open] .faq-chevron { transform: rotate(180deg); }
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

            <nav class="hidden md:flex items-center gap-7 text-sm" aria-label="Navigasi utama">
                <a href="/" class="py-2 font-medium text-brand-secondary hover:text-brand-dark transition-colors">Beranda</a>
                <a href="/katalog" class="py-2 font-medium text-brand-secondary hover:text-brand-dark transition-colors">Katalog Panduan</a>
                <a href="/tanya-relawan" class="py-2 font-medium text-brand-secondary hover:text-brand-dark transition-colors">Tanya Relawan</a>
                <a href="/tentang" aria-current="page" class="relative py-2 font-bold text-brand-dark">
                    Tentang KlikSolusi
                    <span class="absolute left-0 right-0 -bottom-0.5 h-0.5 bg-brand-dark rounded-full" aria-hidden="true"></span>
                </a>
            </nav>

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

        <nav id="mobile-menu" class="hidden md:hidden border-t border-brand-border bg-brand-surface px-4 py-3 space-y-1" aria-label="Navigasi seluler">
            <a href="/" class="flex items-center min-h-[44px] px-3 rounded-lg text-brand-secondary hover:bg-brand-subtle hover:text-brand-dark font-medium text-sm">Beranda</a>
            <a href="/katalog" class="flex items-center min-h-[44px] px-3 rounded-lg text-brand-secondary hover:bg-brand-subtle hover:text-brand-dark font-medium text-sm">Katalog Panduan</a>
            <a href="/tanya-relawan" class="flex items-center min-h-[44px] px-3 rounded-lg text-brand-secondary hover:bg-brand-subtle hover:text-brand-dark font-medium text-sm">Tanya Relawan</a>
            <a href="/tentang" aria-current="page" class="flex items-center min-h-[44px] px-3 rounded-lg bg-brand-subtle text-brand-dark font-bold text-sm">Tentang KlikSolusi</a>
        </nav>
    </header>

    <main id="main-content" class="flex-1 py-6 sm:py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- BREADCRUMB -->
            <nav aria-label="Breadcrumb" class="text-xs text-brand-muted mb-3">
                <ol class="flex items-center gap-1.5 flex-wrap">
                    <li><a href="/" class="hover:text-brand-dark hover:underline underline-offset-4">Beranda</a></li>
                    <li aria-hidden="true">/</li>
                    <li class="text-brand-secondary font-medium" aria-current="page">Tentang KlikSolusi</li>
                </ol>
            </nav>

            <!-- HERO INTRO -->
            <section class="max-w-4xl">
                <h1 class="text-2xl sm:text-3xl lg:text-[34px] font-extrabold tracking-tight text-brand-dark leading-snug">
                    Membantu Setiap Warga Berdaya &amp; Mandiri di Era Digital
                </h1>
                <p class="mt-3 text-sm sm:text-base text-brand-secondary leading-relaxed">
                    Perkembangan teknologi telah menyentuh seluruh aspek kehidupan masyarakat, mulai dari komunikasi, pendidikan, hingga layanan publik. KlikSolusi hadir sebagai pusat literasi dan panduan digital terbuka yang gratis, praktis, bergambar, serta didukung komunitas relawan digital untuk meningkatkan kemandirian teknologi masyarakat Indonesia.
                </p>
            </section>

            <!-- 6 LANGKAH ALUR PENGGUNAAN -->
            <section class="mt-8 sm:mt-10" aria-labelledby="heading-alur">
                <h2 id="heading-alur" class="text-base sm:text-lg font-bold text-brand-dark mb-4">
                    6 Langkah Alur Penggunaan Platform KlikSolusi
                </h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3.5">
                    <div class="bg-brand-surface rounded-2xl border border-brand-border p-4">
                        <span class="w-8 h-8 rounded-lg bg-brand-subtle text-brand-dark inline-flex items-center justify-center mb-3" aria-hidden="true">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon></svg>
                        </span>
                        <h3 class="text-sm font-bold text-brand-dark">1. Buka Web</h3>
                        <p class="mt-1 text-xs text-brand-muted leading-relaxed">Akses situs tanpa perlu login akun.</p>
                    </div>

                    <div class="bg-brand-surface rounded-2xl border border-brand-border p-4">
                        <span class="w-8 h-8 rounded-lg bg-brand-subtle text-brand-dark inline-flex items-center justify-center mb-3" aria-hidden="true">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                        </span>
                        <h3 class="text-sm font-bold text-brand-dark">2. Pilih / Cari</h3>
                        <p class="mt-1 text-xs text-brand-muted leading-relaxed">Ketik kata kunci atau pilih kategori.</p>
                    </div>

                    <div class="bg-brand-surface rounded-2xl border border-brand-border p-4">
                        <span class="w-8 h-8 rounded-lg bg-brand-subtle text-brand-dark inline-flex items-center justify-center mb-3" aria-hidden="true">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path></svg>
                        </span>
                        <h3 class="text-sm font-bold text-brand-dark">3. Lihat Panduan</h3>
                        <p class="mt-1 text-xs text-brand-muted leading-relaxed">Buka tutorial sesuai kebutuhan.</p>
                    </div>

                    <div class="bg-brand-surface rounded-2xl border border-brand-border p-4">
                        <span class="w-8 h-8 rounded-lg bg-brand-subtle text-brand-dark inline-flex items-center justify-center mb-3" aria-hidden="true">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect><circle cx="8.5" cy="8.5" r="1.5"></circle><polyline points="21 15 16 10 5 21"></polyline></svg>
                        </span>
                        <h3 class="text-sm font-bold text-brand-dark">4. Ikuti Visual</h3>
                        <p class="mt-1 text-xs text-brand-muted leading-relaxed">Panduan bergambar langkah demi langkah.</p>
                    </div>

                    <div class="bg-brand-surface rounded-2xl border border-brand-border p-4">
                        <span class="w-8 h-8 rounded-lg bg-brand-subtle text-brand-dark inline-flex items-center justify-center mb-3" aria-hidden="true">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                        </span>
                        <h3 class="text-sm font-bold text-brand-dark">5. Beri Penilaian</h3>
                        <p class="mt-1 text-xs text-brand-muted leading-relaxed">Beri feedback apakah panduan berhasil.</p>
                    </div>

                    <div class="bg-brand-surface rounded-2xl border border-brand-border p-4">
                        <span class="w-8 h-8 rounded-lg bg-brand-subtle text-brand-dark inline-flex items-center justify-center mb-3" aria-hidden="true">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
                        </span>
                        <h3 class="text-sm font-bold text-brand-dark">6. Tanya Relawan</h3>
                        <p class="mt-1 text-xs text-brand-muted leading-relaxed">Konsultasi gratis jika masih kesulitan.</p>
                    </div>
                </div>
            </section>

            <!-- 4 TARGET PENGGUNA UTAMA -->
            <section class="mt-8 sm:mt-10" aria-labelledby="heading-target">
                <h2 id="heading-target" class="text-base sm:text-lg font-bold text-brand-dark mb-4">
                    4 Target Pengguna Utama
                </h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div class="bg-brand-surface rounded-2xl border border-brand-border p-5">
                        <h3 class="text-sm font-bold text-brand-dark">Masyarakat Pemula Digital</h3>
                        <p class="mt-1.5 text-xs sm:text-[13px] text-brand-secondary leading-relaxed">
                            Ibu rumah tangga, pedagang kecil, dan warga yang baru menggunakan ponsel pintar untuk aktivitas sehari-hari.
                        </p>
                    </div>

                    <div class="bg-brand-surface rounded-2xl border border-brand-border p-5">
                        <h3 class="text-sm font-bold text-brand-dark">Pelajar &amp; Mahasiswa</h3>
                        <p class="mt-1.5 text-xs sm:text-[13px] text-brand-secondary leading-relaxed">
                            Membutuhkan solusi tugas sekolah: konversi PDF, format dokumen, Google Drive, dan formulir pendaftaran.
                        </p>
                    </div>

                    <div class="bg-brand-surface rounded-2xl border border-brand-border p-5">
                        <h3 class="text-sm font-bold text-brand-dark">Pekerja &amp; Karyawan</h3>
                        <p class="mt-1.5 text-xs sm:text-[13px] text-brand-secondary leading-relaxed">
                            Menyelesaikan kendala administrasi: kirim file email besar, kompres berkas lamaran, dan layanan online.
                        </p>
                    </div>

                    <div class="bg-brand-surface rounded-2xl border border-brand-border p-5">
                        <h3 class="text-sm font-bold text-brand-dark">Orang Dewasa &amp; Lansia</h3>
                        <p class="mt-1.5 text-xs sm:text-[13px] text-brand-secondary leading-relaxed">
                            Panduan dengan instruksi santun, gambar jelas, serta bebas dari istilah teknologi yang membingungkan.
                        </p>
                    </div>
                </div>
            </section>

            <!-- FAQ -->
            <section class="mt-8 sm:mt-10 pb-4" aria-labelledby="heading-faq">
                <h2 id="heading-faq" class="text-base sm:text-lg font-bold text-brand-dark mb-4">
                    Pertanyaan yang Sering Diajukan (FAQ)
                </h2>
                <div class="space-y-3">
                    <details class="bg-brand-surface rounded-2xl border border-brand-border p-5" open>
                        <summary class="flex items-center justify-between gap-4 text-sm font-bold text-brand-dark">
                            <span>Apakah seluruh layanan di KlikSolusi benar-benar gratis?</span>
                            <svg class="faq-chevron w-4 h-4 text-brand-muted shrink-0 transition-transform" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <polyline points="6 9 12 15 18 9"></polyline>
                            </svg>
                        </summary>
                        <p class="mt-2.5 text-xs sm:text-sm text-brand-secondary leading-relaxed">
                            Ya, 100% gratis untuk seluruh katalog tutorial, pencarian solusi, hingga sesi tanya jawab bersama relawan.
                        </p>
                    </details>

                    <details class="bg-brand-surface rounded-2xl border border-brand-border p-5">
                        <summary class="flex items-center justify-between gap-4 text-sm font-bold text-brand-dark">
                            <span>Apakah saya harus mendaftar akun atau login terlebih dahulu?</span>
                            <svg class="faq-chevron w-4 h-4 text-brand-muted shrink-0 transition-transform" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <polyline points="6 9 12 15 18 9"></polyline>
                            </svg>
                        </summary>
                        <p class="mt-2.5 text-xs sm:text-sm text-brand-secondary leading-relaxed">
                            Sama sekali tidak perlu. Anda dapat langsung membaca panduan atau bertanya dan mendapatkan kode tiket unik.
                        </p>
                    </details>

                    <details class="bg-brand-surface rounded-2xl border border-brand-border p-5">
                        <summary class="flex items-center justify-between gap-4 text-sm font-bold text-brand-dark">
                            <span>Kapan pertanyaan saya ditangani oleh Relawan Digital?</span>
                            <svg class="faq-chevron w-4 h-4 text-brand-muted shrink-0 transition-transform" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <polyline points="6 9 12 15 18 9"></polyline>
                            </svg>
                        </summary>
                        <p class="mt-2.5 text-xs sm:text-sm text-brand-secondary leading-relaxed">
                            Pertanyaan ditangani oleh tim relawan sesuai urutan antrean pada jam operasional harian (08.00 - 21.00 WIB).
                        </p>
                    </details>

                    <details class="bg-brand-surface rounded-2xl border border-brand-border p-5">
                        <summary class="flex items-center justify-between gap-4 text-sm font-bold text-brand-dark">
                            <span>Apakah data dan screenshot kendala saya aman?</span>
                            <svg class="faq-chevron w-4 h-4 text-brand-muted shrink-0 transition-transform" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <polyline points="6 9 12 15 18 9"></polyline>
                            </svg>
                        </summary>
                        <p class="mt-2.5 text-xs sm:text-sm text-brand-secondary leading-relaxed">
                            Data hanya dipakai untuk membantu diagnosis kendala teknis Anda dan tidak dibagikan ke pihak lain. Hindari mengunggah foto PIN, OTP, atau data rekening.
                        </p>
                    </details>

                    <details class="bg-brand-surface rounded-2xl border border-brand-border p-5">
                        <summary class="flex items-center justify-between gap-4 text-sm font-bold text-brand-dark">
                            <span>Bagaimana cara masuk ke Portal Admin &amp; Relawan KlikSolusi?</span>
                            <svg class="faq-chevron w-4 h-4 text-brand-muted shrink-0 transition-transform" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <polyline points="6 9 12 15 18 9"></polyline>
                            </svg>
                        </summary>
                        <p class="mt-2.5 text-xs sm:text-sm text-brand-secondary leading-relaxed">
                            Relawan terdaftar dapat masuk melalui halaman <a href="/portal-login" class="font-semibold text-brand-dark underline underline-offset-4">Portal Admin &amp; Relawan</a> di bagian bawah website.
                        </p>
                    </details>
                </div>
            </section>
        </div>
    </main>

    <!-- FOOTER -->
    <footer class="bg-brand-surface border-t border-brand-border mt-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-brand-muted">
            <p class="text-center sm:text-left">&copy; 2026 PT Solusi Digital Indonesia (Klik Solusi). Seluruh hak cipta dilindungi undang-undang.</p>
            <a href="/portal-login" class="min-h-[44px] sm:min-h-0 py-2 sm:py-0 font-semibold text-brand-secondary hover:text-brand-dark transition-colors inline-flex items-center gap-1">
                <span>Portal Admin &amp; Relawan</span>
                <span aria-hidden="true">&rarr;</span>
            </a>
        </div>
    </footer>

    <script>
        (function () {
            const mobileMenuBtn = document.getElementById('mobile-menu-btn');
            const mobileMenu = document.getElementById('mobile-menu');
            const menuOpenIcon = document.getElementById('menu-icon-open');
            const menuCloseIcon = document.getElementById('menu-icon-close');
            function setMobileMenu(open) {
                mobileMenuBtn.setAttribute('aria-expanded', String(open));
                mobileMenu.classList.toggle('hidden', !open);
                menuOpenIcon.classList.toggle('hidden', open);
                menuCloseIcon.classList.toggle('hidden', !open);
            }
            mobileMenuBtn.addEventListener('click', function () {
                setMobileMenu(mobileMenuBtn.getAttribute('aria-expanded') !== 'true');
            });
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && mobileMenuBtn.getAttribute('aria-expanded') === 'true') {
                    setMobileMenu(false);
                    mobileMenuBtn.focus();
                }
            });
        })();
    </script>
</body>
</html>
