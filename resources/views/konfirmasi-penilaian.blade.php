<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Terima Kasih Atas Penilaian Anda - Klik Solusi</title>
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
                            successBorder: '#A7F3D0',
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
        a[href], button:not(:disabled) { cursor: pointer; }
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
    @php
        $guideTitle = trim((string) request('judul', 'Cara Mengubah Dokumen Word Menjadi PDF Tanpa Aplikasi Tambahan'));
        $guideCategory = trim((string) request('kategori', 'Dokumen & Office'));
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

            <nav class="hidden md:flex items-center gap-7 text-sm" aria-label="Navigasi utama">
                <a href="/" class="py-2 font-medium text-brand-secondary hover:text-brand-dark transition-colors">Beranda</a>
                <a href="/katalog" aria-current="page" class="relative py-2 font-bold text-brand-dark">
                    Katalog Panduan
                    <span class="absolute left-0 right-0 -bottom-0.5 h-0.5 bg-brand-dark rounded-full" aria-hidden="true"></span>
                </a>
                <a href="/tanya-relawan" class="py-2 font-medium text-brand-secondary hover:text-brand-dark transition-colors">Tanya Relawan</a>
                <a href="/tentang" class="py-2 font-medium text-brand-secondary hover:text-brand-dark transition-colors">Tentang KlikSolusi</a>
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
            <a href="/katalog" aria-current="page" class="flex items-center min-h-[44px] px-3 rounded-lg bg-brand-subtle text-brand-dark font-bold text-sm">Katalog Panduan</a>
            <a href="/tanya-relawan" class="flex items-center min-h-[44px] px-3 rounded-lg text-brand-secondary hover:bg-brand-subtle hover:text-brand-dark font-medium text-sm">Tanya Relawan</a>
            <a href="/tentang" class="flex items-center min-h-[44px] px-3 rounded-lg text-brand-secondary hover:bg-brand-subtle hover:text-brand-dark font-medium text-sm">Tentang KlikSolusi</a>
        </nav>
    </header>

    <main id="main-content" class="flex-1 py-6 sm:py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- BREADCRUMB -->
            <nav aria-label="Breadcrumb" class="text-xs text-brand-muted mb-2">
                <ol class="flex items-center gap-1.5 flex-wrap">
                    <li><a href="/" class="hover:text-brand-dark hover:underline underline-offset-4">Beranda</a></li>
                    <li aria-hidden="true">&gt;</li>
                    <li><a href="/katalog" class="hover:text-brand-dark hover:underline underline-offset-4">{{ $guideCategory }}</a></li>
                    <li aria-hidden="true">&gt;</li>
                    <li class="text-brand-secondary font-medium" aria-current="page">Konfirmasi Penilaian</li>
                </ol>
            </nav>

            <p class="text-sm sm:text-base font-bold text-brand-secondary mb-5">
                {{ $guideTitle }}
            </p>

            <!-- CONFIRMATION CARD -->
            <section class="rounded-2xl bg-brand-successBg border border-brand-successBorder p-5 sm:p-7" aria-labelledby="heading-confirm">
                <div class="flex flex-col sm:flex-row sm:items-start gap-4">
                    <span class="w-11 h-11 rounded-full bg-emerald-100 border border-brand-successBorder text-brand-successText inline-flex items-center justify-center shrink-0" aria-hidden="true">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="20 6 9 17 4 12"></polyline>
                        </svg>
                    </span>
                    <div class="min-w-0 flex-1">
                        <h1 id="heading-confirm" class="text-base sm:text-lg font-extrabold text-brand-successText leading-snug">
                            Terima kasih! Penilaian Anda membantu meningkatkan kualitas panduan KlikSolusi
                        </h1>
                        <p class="mt-1.5 text-xs sm:text-sm text-brand-successText leading-relaxed">
                            Umpan balik Anda telah kami catat secara anonim untuk memutakhirkan tutorial ini secara berkala.
                        </p>
                        <div class="mt-4 pt-3.5 border-t border-brand-successBorder text-xs font-semibold text-brand-successText">
                            Status Masukan: Tersimpan &middot; Ditinjau oleh tim relawan pada pembaruan panduan berikutnya.
                        </div>
                    </div>
                </div>
            </section>

            <!-- RELATED GUIDES -->
            <section class="mt-8" aria-labelledby="heading-related">
                <h2 id="heading-related" class="text-base sm:text-lg font-bold text-brand-dark">
                    Panduan Terkait yang Mungkin Anda Butuhkan:
                </h2>
                <p class="mt-1 text-xs sm:text-sm text-brand-muted">
                    Berdasarkan topik lanjutan yang sering dibutuhkan setelah menyelesaikan panduan ini.
                </p>

                <div class="mt-4 space-y-4">
                    <article class="bg-brand-surface rounded-2xl border border-brand-border hover:border-brand-borderStrong transition-colors p-5 sm:p-6">
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-brand-successBg text-brand-successText text-[11px] font-semibold">
                            Dokumen &amp; Office
                        </span>
                        <h3 class="mt-3 text-base font-bold text-brand-dark">
                            Cara Menggabungkan Beberapa Berkas PDF Menjadi Satu File Rapi
                        </h3>
                        <p class="mt-1.5 text-xs sm:text-sm text-brand-secondary leading-relaxed">
                            Lanjutkan menyatukan dokumen Word yang baru saja Anda ubah ke PDF dengan berkas scan KTP atau ijazah lainnya secara mandiri.
                        </p>
                        <div class="mt-4 pt-4 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <span class="text-xs text-brand-muted font-medium">Estimasi: 4 Menit &middot; Tingkat: Pemula</span>
                            <a href="/panduan/gabung-file-pdf" class="min-h-[44px] px-5 py-2.5 rounded-xl bg-brand-dark hover:bg-brand-darkHover text-white text-xs sm:text-sm font-semibold inline-flex items-center justify-center gap-2 transition-colors w-full sm:w-auto shrink-0">
                                <span>Buka Panduan Ini</span>
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <line x1="5" y1="12" x2="19" y2="12"></line>
                                    <polyline points="12 5 19 12 12 19"></polyline>
                                </svg>
                            </a>
                        </div>
                    </article>

                    <article class="bg-brand-surface rounded-2xl border border-brand-border hover:border-brand-borderStrong transition-colors p-5 sm:p-6">
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-brand-successBg text-brand-successText text-[11px] font-semibold">
                            Dokumen &amp; Office
                        </span>
                        <h3 class="mt-3 text-base font-bold text-brand-dark">
                            Cara Memperkecil (Kompres) Ukuran PDF Agar Lolos Syarat Unggah
                        </h3>
                        <p class="mt-1.5 text-xs sm:text-sm text-brand-secondary leading-relaxed">
                            Jika berkas PDF hasil konversi terlalu besar untuk diunggah di situs administrasi, gunakan cara mudah kompres ukuran file ini.
                        </p>
                        <div class="mt-4 pt-4 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <span class="text-xs text-brand-muted font-medium">Estimasi: 3 Menit &middot; Tingkat: Pemula</span>
                            <a href="/panduan/kompres-ukuran-pdf" class="min-h-[44px] px-5 py-2.5 rounded-xl bg-brand-dark hover:bg-brand-darkHover text-white text-xs sm:text-sm font-semibold inline-flex items-center justify-center gap-2 transition-colors w-full sm:w-auto shrink-0">
                                <span>Buka Panduan Ini</span>
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <line x1="5" y1="12" x2="19" y2="12"></line>
                                    <polyline points="12 5 19 12 12 19"></polyline>
                                </svg>
                            </a>
                        </div>
                    </article>
                </div>
            </section>

            <!-- BOTTOM BACK CARD -->
            <section class="mt-6 sm:mt-8 pb-4">
                <div class="rounded-2xl bg-brand-surface border border-brand-border p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <h2 class="text-sm sm:text-base font-bold text-brand-dark">Ingin membaca artikel lainnya?</h2>
                        <p class="mt-1 text-xs sm:text-sm text-brand-secondary">Lihat tutorial pemula lainnya di katalog resmi KlikSolusi.</p>
                    </div>
                    <a href="/katalog" class="min-h-[44px] px-5 py-2.5 rounded-xl bg-brand-dark hover:bg-brand-darkHover text-white text-xs sm:text-sm font-semibold inline-flex items-center justify-center gap-2 transition-colors w-full sm:w-auto shrink-0">
                        <span aria-hidden="true">&larr;</span>
                        <span>Kembali ke Katalog Panduan</span>
                    </a>
                </div>
            </section>
        </div>
    </main>

    <!-- FOOTER -->
    <footer class="bg-brand-surface border-t border-brand-border mt-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-brand-muted">
            <p class="text-center sm:text-left">&copy; 2026 PT Solusi Digital Indonesia (Klik Solusi). Seluruh hak cipta dilindungi undang-undang.</p>
            <button type="button" id="portal-modal-trigger" class="min-h-[44px] sm:min-h-0 py-2 sm:py-0 font-semibold text-brand-secondary hover:text-brand-dark transition-colors">
                Portal Admin &amp; Relawan (Segera Hadir)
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
                <button type="button" id="portal-modal-cancel" class="min-h-[44px] px-4 py-2 rounded-xl border border-brand-borderStrong text-sm font-semibold text-brand-dark hover:bg-brand-subtle">Tutup</button>
                <a href="/tanya-relawan" class="min-h-[44px] px-4 py-2 rounded-xl bg-brand-dark hover:bg-brand-darkHover text-white text-sm font-semibold inline-flex items-center justify-center">Ke Tanya Relawan</a>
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
                mobileMenu.classList.toggle('hidden', !open);
                menuOpenIcon.classList.toggle('hidden', open);
                menuCloseIcon.classList.toggle('hidden', !open);
            }
            mobileMenuBtn.addEventListener('click', function () {
                setMobileMenu(mobileMenuBtn.getAttribute('aria-expanded') !== 'true');
            });

            const portalTrigger = document.getElementById('portal-modal-trigger');
            const portalModal = document.getElementById('portal-modal');
            const portalClose = document.getElementById('portal-modal-close');
            const portalCancel = document.getElementById('portal-modal-cancel');
            function openPortalModal() { portalModal.classList.remove('hidden'); portalClose.focus(); }
            function closePortalModal() { portalModal.classList.add('hidden'); portalTrigger.focus(); }
            portalTrigger.addEventListener('click', openPortalModal);
            portalClose.addEventListener('click', closePortalModal);
            portalCancel.addEventListener('click', closePortalModal);
            portalModal.addEventListener('click', function (e) { if (e.target === portalModal) closePortalModal(); });
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') {
                    if (!portalModal.classList.contains('hidden')) closePortalModal();
                    if (mobileMenuBtn.getAttribute('aria-expanded') === 'true') { setMobileMenu(false); mobileMenuBtn.focus(); }
                }
            });
        })();
    </script>
</body>
</html>
