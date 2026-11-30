<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tanya Relawan Digital - Klik Solusi</title>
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
        a[href], button:not(:disabled), select:not(:disabled), label[for] { cursor: pointer; }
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
                <a href="/tanya-relawan" aria-current="page" class="relative py-2 font-bold text-brand-dark">
                    Tanya Relawan
                    <span class="absolute left-0 right-0 -bottom-0.5 h-0.5 bg-brand-dark rounded-full" aria-hidden="true"></span>
                </a>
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
            <a href="/katalog" class="flex items-center min-h-[44px] px-3 rounded-lg text-brand-secondary hover:bg-brand-subtle hover:text-brand-dark font-medium text-sm">Katalog Panduan</a>
            <a href="/tanya-relawan" aria-current="page" class="flex items-center min-h-[44px] px-3 rounded-lg bg-brand-subtle text-brand-dark font-bold text-sm">Tanya Relawan</a>
            <a href="/tentang" class="flex items-center min-h-[44px] px-3 rounded-lg text-brand-secondary hover:bg-brand-subtle hover:text-brand-dark font-medium text-sm">Tentang KlikSolusi</a>
        </nav>
    </header>

    <main id="main-content" class="flex-1 py-6 sm:py-8">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- TAB SWITCHER -->
            <div class="flex flex-wrap items-center gap-2 mb-6" role="tablist" aria-label="Menu Tanya Relawan">
                <button
                    type="button"
                    role="tab"
                    id="tab-btn-kirim"
                    aria-selected="true"
                    aria-controls="panel-kirim"
                    class="min-h-[44px] px-4 py-2 rounded-xl bg-brand-dark text-white text-xs sm:text-sm font-semibold transition-colors"
                >
                    Ajukan Pertanyaan Baru
                </button>
                <button
                    type="button"
                    role="tab"
                    id="tab-btn-cek"
                    aria-selected="false"
                    aria-controls="panel-cek"
                    class="min-h-[44px] px-4 py-2 rounded-xl bg-brand-subtle text-brand-secondary hover:text-brand-dark text-xs sm:text-sm font-semibold transition-colors"
                >
                    Cek Status Tiket
                </button>
            </div>

            <!-- PANEL 1: AJUKAN PERTANYAAN BARU -->
            <section id="panel-kirim" role="tabpanel" aria-labelledby="tab-btn-kirim">
                <div class="mb-6">
                    <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-brand-dark">
                        Kirim Pertanyaan Baru ke Relawan Digital
                    </h1>
                    <p class="mt-1.5 text-sm text-brand-secondary">
                        Konsultasikan masalah teknologi Anda secara langsung. Layanan 100% gratis tanpa perlu registrasi akun.
                    </p>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                    <!-- FORM COLUMN -->
                    <form id="question-form" class="lg:col-span-8 bg-brand-surface rounded-2xl border border-brand-border p-5 sm:p-7 space-y-5" novalidate>
                        <div>
                            <label for="nama" class="block text-xs sm:text-sm font-bold text-brand-dark mb-1.5">
                                Nama Panggilan <span class="text-red-700" aria-hidden="true">*</span>
                            </label>
                            <input
                                type="text"
                                id="nama"
                                name="nama"
                                required
                                placeholder="Contoh: Pak Joko atau Ibu Sari"
                                class="w-full min-h-[44px] px-3.5 py-2.5 rounded-xl bg-brand-canvas border border-brand-border text-sm text-brand-dark placeholder-brand-muted focus:border-brand-dark focus:bg-brand-surface focus:outline-none"
                            >
                            <p id="err-nama" class="hidden mt-1.5 text-xs text-red-700 font-medium" role="alert">Nama panggilan wajib diisi.</p>
                        </div>

                        <div>
                            <label for="kategori" class="block text-xs sm:text-sm font-bold text-brand-dark mb-1.5">
                                Kategori Masalah <span class="text-red-700" aria-hidden="true">*</span>
                            </label>
                            <select
                                id="kategori"
                                name="kategori"
                                required
                                class="w-full min-h-[44px] px-3.5 py-2.5 rounded-xl bg-brand-canvas border border-brand-border text-sm text-brand-dark focus:border-brand-dark focus:bg-brand-surface focus:outline-none"
                            >
                                <option value="Perangkat & HP (Android/iOS)">Perangkat &amp; HP (Android/iOS)</option>
                                <option value="Dokumen & Office">Dokumen &amp; Office</option>
                                <option value="Penyimpanan & Cloud">Penyimpanan &amp; Cloud</option>
                                <option value="Komunikasi & Email">Komunikasi &amp; Email</option>
                                <option value="Layanan Publik Digital">Layanan Publik Digital</option>
                            </select>
                        </div>

                        <div>
                            <label for="judul" class="block text-xs sm:text-sm font-bold text-brand-dark mb-1.5">
                                Judul Kendala <span class="text-red-700" aria-hidden="true">*</span>
                            </label>
                            <input
                                type="text"
                                id="judul"
                                name="judul"
                                required
                                placeholder="Contoh: Memori HP penuh terus padahal galeri foto sudah dihapus"
                                class="w-full min-h-[44px] px-3.5 py-2.5 rounded-xl bg-brand-canvas border border-brand-border text-sm text-brand-dark placeholder-brand-muted focus:border-brand-dark focus:bg-brand-surface focus:outline-none"
                            >
                            <p id="err-judul" class="hidden mt-1.5 text-xs text-red-700 font-medium" role="alert">Judul kendala wajib diisi.</p>
                        </div>

                        <div>
                            <label for="detail" class="block text-xs sm:text-sm font-bold text-brand-dark mb-1.5">
                                Ceritakan Masalah Secara Detail <span class="text-red-700" aria-hidden="true">*</span>
                            </label>
                            <textarea
                                id="detail"
                                name="detail"
                                rows="4"
                                required
                                placeholder="Tuliskan merek perangkat, langkah yang sudah dicoba, dan pesan error yang muncul..."
                                class="w-full px-3.5 py-2.5 rounded-xl bg-brand-canvas border border-brand-border text-sm text-brand-dark placeholder-brand-muted focus:border-brand-dark focus:bg-brand-surface focus:outline-none leading-relaxed"
                            ></textarea>
                            <p id="err-detail" class="hidden mt-1.5 text-xs text-red-700 font-medium" role="alert">Ceritakan detail kendala Anda minimal 10 karakter.</p>
                        </div>

                        <div>
                            <label for="screenshot" class="block text-xs sm:text-sm font-bold text-brand-dark mb-1.5">
                                Upload Screenshot Error (Opsional)
                            </label>
                            <label
                                for="screenshot"
                                id="dropzone"
                                class="flex flex-col items-center justify-center text-center p-5 rounded-xl border border-dashed border-brand-borderStrong bg-brand-canvas hover:bg-brand-subtle transition-colors min-h-[104px]"
                            >
                                <svg class="w-6 h-6 text-brand-muted mb-2" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                                    <circle cx="8.5" cy="8.5" r="1.5"></circle>
                                    <polyline points="21 15 16 10 5 21"></polyline>
                                </svg>
                                <span id="file-label" class="text-xs sm:text-sm font-semibold text-brand-dark">
                                    Tarik &amp; lepas tangkapan layar di sini, atau Klik untuk Memilih Berkas
                                </span>
                                <span class="mt-1 text-xs text-brand-muted">
                                    Mendukung format PNG, JPG, JPEG (Maksimal ukuran file 5 MB)
                                </span>
                                <input type="file" id="screenshot" name="screenshot" accept="image/png,image/jpeg" class="sr-only">
                            </label>
                            <p id="err-file" class="hidden mt-1.5 text-xs text-red-700 font-medium" role="alert"></p>
                        </div>

                        <div>
                            <label for="kontak" class="block text-xs sm:text-sm font-bold text-brand-dark mb-1.5">
                                Nomor WhatsApp / Email untuk Notifikasi (Opsional)
                            </label>
                            <input
                                type="text"
                                id="kontak"
                                name="kontak"
                                placeholder="Contoh: 0812-xxxx-xxxx atau nama@email.com"
                                class="w-full min-h-[44px] px-3.5 py-2.5 rounded-xl bg-brand-canvas border border-brand-border text-sm text-brand-dark placeholder-brand-muted focus:border-brand-dark focus:bg-brand-surface focus:outline-none"
                            >
                        </div>

                        <button
                            type="submit"
                            class="w-full min-h-[48px] px-6 py-3 rounded-xl bg-brand-dark hover:bg-brand-darkHover text-white text-sm font-semibold inline-flex items-center justify-center gap-2 transition-colors"
                        >
                            <span>Kirim Pertanyaan ke Relawan</span>
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <line x1="5" y1="12" x2="19" y2="12"></line>
                                <polyline points="12 5 19 12 12 19"></polyline>
                            </svg>
                        </button>
                    </form>

                    <!-- SIDEBAR TIPS -->
                    <aside class="lg:col-span-4 space-y-5" aria-label="Panduan pengisian pertanyaan">
                        <div class="bg-brand-surface rounded-2xl border border-brand-border p-5 sm:p-6">
                            <h2 class="text-sm sm:text-base font-bold text-brand-dark">Tips Agar Pertanyaan Cepat Dijawab</h2>
                            <ol class="mt-4 space-y-4 text-xs sm:text-sm">
                                <li>
                                    <p class="font-bold text-brand-dark">1. Sebutkan Merek &amp; Tipe Perangkat</p>
                                    <p class="mt-0.5 text-brand-muted leading-relaxed">Contoh: HP Android Samsung A14, Laptop Windows 11, atau iPhone.</p>
                                </li>
                                <li>
                                    <p class="font-bold text-brand-dark">2. Sertakan Foto atau Screenshot Error</p>
                                    <p class="mt-0.5 text-brand-muted leading-relaxed">Tangkapan layar membantu relawan mengenali menu yang bermasalah lebih cepat.</p>
                                </li>
                                <li>
                                    <p class="font-bold text-brand-dark">3. Tuliskan Apa yang Ingin Dicapai</p>
                                    <p class="mt-0.5 text-brand-muted leading-relaxed">Jelaskan tujuan akhir Anda, misalnya ingin mengosongkan memori atau ekspor PDF.</p>
                                </li>
                                <li>
                                    <p class="font-bold text-brand-dark">4. Lindungi Privasi Anda</p>
                                    <p class="mt-0.5 text-brand-muted leading-relaxed">Jangan pernah mengunggah foto rekening, PIN, OTP, atau kata sandi pribadi.</p>
                                </li>
                            </ol>
                        </div>

                        <div class="rounded-2xl bg-brand-successBg border border-brand-successBorder p-5 sm:p-6">
                            <h2 class="text-sm font-bold text-brand-successText">Jam Operasional Relawan</h2>
                            <p class="mt-1.5 text-xs sm:text-sm text-brand-successText leading-relaxed">
                                Pertanyaan ditangani oleh relawan digital setiap hari pukul 08.00 sampai 21.00 WIB sesuai urutan antrean tiket.
                            </p>
                        </div>
                    </aside>
                </div>
            </section>

            <!-- PANEL 2: CEK STATUS TIKET -->
            <section id="panel-cek" role="tabpanel" aria-labelledby="tab-btn-cek" class="hidden">
                <div class="max-w-2xl">
                    <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-brand-dark">
                        Cek Status &amp; Jawaban Tiket
                    </h1>
                    <p class="mt-1.5 text-sm text-brand-secondary">
                        Masukkan kode tiket konsultasi Anda (misal contoh tiket: <code class="px-1.5 py-0.5 rounded bg-brand-subtle text-brand-dark font-semibold">KS-2026-849</code>) untuk melihat status terbaru.
                    </p>

                    <form id="track-form" class="mt-6 bg-brand-surface rounded-2xl border border-brand-border p-5 sm:p-6" novalidate>
                        <label for="kode-tiket-input" class="block text-xs sm:text-sm font-bold text-brand-dark mb-2">
                            Kode Tiket Konsultasi
                        </label>
                        <div class="flex flex-col sm:flex-row gap-2.5">
                            <input
                                type="text"
                                id="kode-tiket-input"
                                placeholder="Masukkan kode tiket (contoh: KS-2026-849)"
                                class="flex-1 min-h-[44px] px-3.5 py-2.5 rounded-xl bg-brand-canvas border border-brand-border text-sm text-brand-dark uppercase placeholder:normal-case placeholder-brand-muted focus:border-brand-dark focus:bg-brand-surface focus:outline-none"
                            >
                            <button
                                type="submit"
                                class="min-h-[44px] px-6 py-2.5 rounded-xl bg-brand-dark hover:bg-brand-darkHover text-white text-sm font-semibold shrink-0 transition-colors"
                            >
                                Periksa Status
                            </button>
                        </div>
                        <p id="track-error" class="hidden mt-2 text-xs text-red-700 font-medium" role="alert"></p>
                    </form>

                    <!-- Track Loading -->
                    <div id="track-loading" class="hidden mt-4 p-6 rounded-2xl bg-brand-surface border border-brand-border text-center text-sm text-brand-secondary" role="status" aria-live="polite">
                        Memeriksa status tiket...
                    </div>

                    <!-- Track Result -->
                    <div id="track-result" class="hidden mt-4 p-5 sm:p-6 rounded-2xl bg-brand-surface border border-brand-border space-y-5">
                        <div class="flex flex-wrap items-center justify-between gap-2 pb-4 border-b border-slate-100">
                            <p id="track-res-meta" class="text-xs font-medium text-brand-muted"></p>
                            <span id="track-res-badge" class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-brand-successBg text-brand-successText text-xs font-semibold"></span>
                        </div>

                        <!-- User Question Box -->
                        <div class="rounded-xl bg-brand-subtle p-4">
                            <p id="track-res-author" class="text-xs text-brand-muted font-medium"></p>
                            <h2 id="track-res-title" class="mt-1 text-sm sm:text-base font-bold text-brand-dark"></h2>
                            <p id="track-res-question" class="mt-1.5 text-xs sm:text-sm text-brand-secondary leading-relaxed"></p>
                        </div>

                        <!-- Volunteer Reply Card (shown when answered) -->
                        <div id="track-reply-box" class="hidden rounded-xl border border-brand-border p-4 sm:p-5 space-y-4">
                            <div class="flex items-center gap-3">
                                <span class="w-10 h-10 rounded-full bg-brand-subtle border border-brand-border text-brand-dark text-xs font-bold inline-flex items-center justify-center shrink-0" aria-hidden="true">
                                    RP
                                </span>
                                <div class="min-w-0">
                                    <p id="track-reply-name" class="text-sm font-bold text-brand-dark"></p>
                                    <p id="track-reply-role" class="text-xs text-brand-muted"></p>
                                </div>
                            </div>

                            <div id="track-reply-body" class="text-xs sm:text-sm text-brand-dark leading-relaxed space-y-2.5"></div>

                            <figure class="rounded-xl bg-brand-subtle border border-brand-border p-6 flex flex-col items-center justify-center text-center">
                                <svg class="w-6 h-6 text-brand-muted mb-2" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                                    <circle cx="8.5" cy="8.5" r="1.5"></circle>
                                    <polyline points="21 15 16 10 5 21"></polyline>
                                </svg>
                                <figcaption class="text-xs text-brand-secondary font-medium">
                                    Ilustrasi Tangkapan Layar: Letak Menu &lsquo;Sampah&rsquo; (Trash) pada Aplikasi Galeri
                                </figcaption>
                            </figure>

                            <p id="track-reply-closing" class="text-xs sm:text-sm font-medium text-brand-successText"></p>

                            <div class="pt-2 grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <button
                                    type="button"
                                    id="mark-resolved-btn"
                                    class="min-h-[44px] px-4 py-2.5 rounded-xl bg-[#047857] hover:bg-[#065F46] text-white text-xs sm:text-sm font-semibold inline-flex items-center justify-center gap-2 transition-colors"
                                >
                                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <polyline points="20 6 9 17 4 12"></polyline>
                                    </svg>
                                    <span>Solusi Berhasil Membantu (Tandai Selesai)</span>
                                </button>
                                <button
                                    type="button"
                                    id="followup-btn"
                                    class="min-h-[44px] px-4 py-2.5 rounded-xl border border-brand-borderStrong bg-brand-surface hover:bg-brand-subtle text-brand-dark text-xs sm:text-sm font-semibold inline-flex items-center justify-center gap-2 transition-colors"
                                >
                                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                                        <polyline points="22,6 12,13 2,6"></polyline>
                                    </svg>
                                    <span>Tanya Lanjutan ke Relawan</span>
                                </button>
                            </div>
                            <p id="resolved-feedback" class="hidden text-xs font-semibold text-brand-successText" role="status" aria-live="polite"></p>
                        </div>

                        <p id="track-waiting-note" class="hidden text-xs sm:text-sm text-brand-secondary leading-relaxed"></p>
                    </div>

                    <!-- Track Empty -->
                    <div id="track-empty" class="hidden mt-4 p-6 rounded-2xl bg-brand-surface border border-brand-border text-center">
                        <p class="text-sm font-bold text-brand-dark">Kode tiket tidak ditemukan</p>
                        <p class="mt-1 text-xs sm:text-sm text-brand-secondary">
                            Pastikan penulisan kode tiket sudah benar (format: KS-2026-XXX) atau ajukan pertanyaan baru.
                        </p>
                    </div>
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
                Halaman masuk khusus relawan dan pengelola sedang disiapkan. Untuk mengajukan pertanyaan atau konsultasi kendala digital, gunakan formulir di halaman ini.
            </p>
            <div class="mt-5 flex justify-end">
                <button type="button" id="portal-modal-cancel" class="min-h-[44px] px-4 py-2 rounded-xl bg-brand-dark hover:bg-brand-darkHover text-white text-sm font-semibold">Tutup</button>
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

            // Tabs
            const tabKirim = document.getElementById('tab-btn-kirim');
            const tabCek = document.getElementById('tab-btn-cek');
            const panelKirim = document.getElementById('panel-kirim');
            const panelCek = document.getElementById('panel-cek');

            function switchTab(mode) {
                const isKirim = mode === 'kirim';
                tabKirim.setAttribute('aria-selected', String(isKirim));
                tabCek.setAttribute('aria-selected', String(!isKirim));
                panelKirim.classList.toggle('hidden', !isKirim);
                panelCek.classList.toggle('hidden', isKirim);

                tabKirim.className = isKirim
                    ? 'min-h-[44px] px-4 py-2 rounded-xl bg-brand-dark text-white text-xs sm:text-sm font-semibold transition-colors'
                    : 'min-h-[44px] px-4 py-2 rounded-xl bg-brand-subtle text-brand-secondary hover:text-brand-dark text-xs sm:text-sm font-semibold transition-colors';
                tabCek.className = !isKirim
                    ? 'min-h-[44px] px-4 py-2 rounded-xl bg-brand-dark text-white text-xs sm:text-sm font-semibold transition-colors'
                    : 'min-h-[44px] px-4 py-2 rounded-xl bg-brand-subtle text-brand-secondary hover:text-brand-dark text-xs sm:text-sm font-semibold transition-colors';
            }

            tabKirim.addEventListener('click', function () { switchTab('kirim'); });
            tabCek.addEventListener('click', function () { switchTab('cek'); });

            // File upload validation
            const fileInput = document.getElementById('screenshot');
            const fileLabel = document.getElementById('file-label');
            const errFile = document.getElementById('err-file');

            fileInput.addEventListener('change', function () {
                const file = fileInput.files && fileInput.files[0];
                if (!file) return;
                if (file.size > 5 * 1024 * 1024) {
                    errFile.textContent = 'Ukuran berkas melebihi 5 MB. Pilih gambar yang lebih kecil.';
                    errFile.classList.remove('hidden');
                    fileInput.value = '';
                    return;
                }
                errFile.classList.add('hidden');
                fileLabel.textContent = 'Berkas dipilih: ' + file.name;
            });

            // Question Form Submit
            const qForm = document.getElementById('question-form');
            const namaInput = document.getElementById('nama');
            const judulInput = document.getElementById('judul');
            const detailInput = document.getElementById('detail');
            const kategoriSelect = document.getElementById('kategori');
            const kontakInput = document.getElementById('kontak');

            qForm.addEventListener('submit', function (event) {
                event.preventDefault();
                let valid = true;

                const namaVal = namaInput.value.trim();
                const judulVal = judulInput.value.trim();
                const detailVal = detailInput.value.trim();

                document.getElementById('err-nama').classList.toggle('hidden', Boolean(namaVal));
                if (!namaVal) valid = false;

                document.getElementById('err-judul').classList.toggle('hidden', Boolean(judulVal));
                if (!judulVal) valid = false;

                document.getElementById('err-detail').classList.toggle('hidden', detailVal.length >= 10);
                if (detailVal.length < 10) valid = false;

                if (!valid) return;

                const code = 'KS-2026-' + String(Math.floor(100 + Math.random() * 900));
                const ticketData = {
                    code: code,
                    nama: namaVal,
                    kategori: kategoriSelect.value,
                    judul: judulVal,
                    kontak: kontakInput.value.trim()
                };

                try {
                    window.sessionStorage.setItem('kliksolusi_last_ticket', JSON.stringify(ticketData));
                } catch (e) {}

                window.location.href = '/tiket-berhasil?kode=' + encodeURIComponent(code);
            });

            // Track Ticket
            const trackForm = document.getElementById('track-form');
            const kodeInput = document.getElementById('kode-tiket-input');
            const trackError = document.getElementById('track-error');
            const trackLoading = document.getElementById('track-loading');
            const trackResult = document.getElementById('track-result');
            const trackEmpty = document.getElementById('track-empty');

            function lookupTicket(codeRaw) {
                const code = codeRaw.trim().toUpperCase();
                if (!code) {
                    trackError.textContent = 'Masukkan kode tiket terlebih dahulu.';
                    trackError.classList.remove('hidden');
                    return;
                }
                trackError.classList.add('hidden');
                trackResult.classList.add('hidden');
                trackEmpty.classList.add('hidden');
                trackLoading.classList.remove('hidden');

                window.setTimeout(function () {
                    trackLoading.classList.add('hidden');
                    let saved = null;
                    try {
                        saved = JSON.parse(window.sessionStorage.getItem('kliksolusi_last_ticket') || 'null');
                    } catch (e) {}

                    if (saved && saved.code === code) {
                        document.getElementById('track-res-meta').textContent = '#' + saved.code + ' · Baru saja dikirim';
                        document.getElementById('track-res-badge').textContent = 'Menunggu Jawaban Relawan';
                        document.getElementById('track-res-author').textContent = 'Pertanyaan oleh: ' + saved.nama + ' (Kategori: ' + saved.kategori + ')';
                        document.getElementById('track-res-title').textContent = '"' + saved.judul + '"';
                        document.getElementById('track-res-question').textContent = 'Tiket Anda telah masuk ke antrean konsultasi relawan digital.';
                        document.getElementById('track-reply-box').classList.add('hidden');
                        const waitingEl = document.getElementById('track-waiting-note');
                        waitingEl.textContent = 'Relawan akan meninjau pertanyaan Anda pada jam operasional (08.00 - 21.00 WIB).';
                        waitingEl.classList.remove('hidden');
                        trackResult.classList.remove('hidden');
                    } else if (code === 'KS-2026-849') {
                        document.getElementById('track-res-meta').textContent = '#KS-2026-849 · Contoh Tiket Terjawab';
                        document.getElementById('track-res-badge').textContent = 'Sudah Dijawab oleh Relawan';
                        document.getElementById('track-res-author').textContent = 'Contoh Pertanyaan (Kategori: Perangkat & HP)';
                        document.getElementById('track-res-title').textContent = '"Memori HP Samsung Penuh Terus Padahal Galeri Foto Sudah Dihapus"';
                        document.getElementById('track-res-question').textContent = '"Saya sudah hapus foto galeri dan video kiriman WA, tetapi ruang penyimpanan tetap penuh. Mohon panduannya..."';
                        document.getElementById('track-waiting-note').classList.add('hidden');

                        const replyBox = document.getElementById('track-reply-box');
                        document.getElementById('track-reply-name').textContent = 'Relawan Digital (Contoh Balasan)';
                        document.getElementById('track-reply-role').textContent = 'Spesialisasi Android & Gadget';
                        document.getElementById('track-reply-body').innerHTML =
                            '<p>Pada HP Samsung Android, foto yang dihapus dari galeri tidak langsung hilang seketika, melainkan dipindahkan ke folder Sampah (Trash / Recycle Bin) selama 30 hari. Ikuti 4 langkah berikut:</p>' +
                            '<ol class="list-decimal pl-5 space-y-1 font-medium">' +
                            '<li>Buka aplikasi Galeri Foto di HP Samsung Anda.</li>' +
                            '<li>Ketuk ikon Menu Garis Tiga (Menu) di pojok kanan bawah layar.</li>' +
                            '<li>Pilih menu bergambar tempat sampah bertuliskan Sampah (Trash).</li>' +
                            '<li>Ketuk tombol Kosongkan di pojok kanan atas, lalu konfirmasi penghapusan permanen.</li>' +
                            '</ol>';
                        document.getElementById('track-reply-closing').textContent = 'Setelah folder sampah dikosongkan, ruang penyimpanan HP akan langsung bertambah. Semoga membantu!';
                        document.getElementById('resolved-feedback').classList.add('hidden');
                        replyBox.classList.remove('hidden');
                        trackResult.classList.remove('hidden');
                    } else {
                        trackEmpty.classList.remove('hidden');
                    }
                }, 150);
            }

            trackForm.addEventListener('submit', function (event) {
                event.preventDefault();
                lookupTicket(kodeInput.value);
            });

            document.getElementById('mark-resolved-btn').addEventListener('click', function () {
                document.getElementById('track-res-badge').textContent = 'Selesai · Teratasi';
                const fb = document.getElementById('resolved-feedback');
                fb.textContent = 'Terima kasih! Status tiket telah ditandai sebagai selesai.';
                fb.classList.remove('hidden');
            });

            document.getElementById('followup-btn').addEventListener('click', function () {
                switchTab('kirim');
                judulInput.value = 'Lanjutan Tiket ' + (kodeInput.value.trim().toUpperCase() || 'KS-2026-849');
                detailInput.focus();
            });

            // Handle URL params (?tab=cek&kode=...)
            const params = new URLSearchParams(window.location.search);
            if (params.get('tab') === 'cek') {
                switchTab('cek');
                if (params.get('kode')) {
                    kodeInput.value = params.get('kode');
                    lookupTicket(params.get('kode'));
                }
            }

            // Portal Modal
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
