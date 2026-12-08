<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Panduan Visual - Klik Solusi</title>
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
                            tipBg: '#FEFCE8',
                            tipBorder: '#FEF08A',
                            tipText: '#854D0E',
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

        button:disabled {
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
    <main id="main-content" class="flex-1 py-6 sm:py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- BREADCRUMB -->
            <nav aria-label="Breadcrumb" class="text-xs text-brand-muted mb-4">
                <ol class="flex items-center gap-1.5 flex-wrap">
                    <li>
                        <a href="/" class="hover:text-brand-dark hover:underline underline-offset-4 transition-colors">Beranda</a>
                    </li>
                    <li aria-hidden="true">&gt;</li>
                    <li>
                        <a href="/katalog?kategori={{ $guide->category?->slug }}" class="hover:text-brand-dark hover:underline underline-offset-4 transition-colors">{{ $guide->category?->name ?? 'Panduan' }}</a>
                    </li>
                    <li aria-hidden="true">&gt;</li>
                    <li class="text-brand-secondary font-medium" aria-current="page">{{ \Illuminate\Support\Str::limit($guide->title, 55) }}</li>
                </ol>
            </nav>

            <!-- METADATA PILLS -->
            <div class="flex flex-wrap items-center gap-2 mb-3">
                <span class="inline-flex items-center px-3 py-1 rounded-full bg-brand-successBg text-brand-successText text-xs font-semibold">
                    {{ $guide->category?->name ?? 'Umum' }}
                </span>
                <span class="inline-flex items-center px-3 py-1 rounded-full bg-brand-subtle border border-brand-border text-brand-secondary text-xs font-medium">
                    Estimasi: {{ $guide->estimated_minutes }} Menit
                </span>
                <span class="inline-flex items-center px-3 py-1 rounded-full bg-brand-subtle border border-brand-border text-brand-secondary text-xs font-medium">
                    Tingkat: {{ $guide->difficulty }}
                </span>
            </div>

            <!-- TITLE & SUB-META -->
            <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-brand-dark leading-snug">
                {{ $guide->title }}
            </h1>
            <p class="mt-2 text-xs sm:text-sm text-brand-muted">
                Diperbarui pada {{ ($guide->updated_at ?? now())->translatedFormat('d F Y') }} &middot; Diverifikasi oleh Tim Relawan Digital &middot; Bisa di HP Maupun Laptop
            </p>

            <!-- STEPS LIST -->
            <ol class="mt-6 sm:mt-8 space-y-5" aria-label="Langkah-langkah panduan">
                @foreach ($guide->steps as $step)
                <li class="bg-brand-surface rounded-2xl border border-brand-border p-5 sm:p-6 flex flex-col md:flex-row items-stretch md:items-center justify-between gap-5 sm:gap-6">
                    <!-- Left Content -->
                    <div class="flex-1 min-w-0">
                        <div class="flex items-start gap-3.5">
                            <span class="w-8 h-8 rounded-lg bg-brand-dark text-white text-xs font-bold inline-flex items-center justify-center shrink-0 mt-0.5" aria-hidden="true">
                                {{ str_pad((string) $step->step_number, 2, '0', STR_PAD_LEFT) }}
                            </span>
                            <div class="min-w-0">
                                <h2 class="text-base sm:text-lg font-bold text-brand-dark leading-snug">
                                    <span class="sr-only">Langkah {{ $step->step_number }}: </span>{{ $step->step_title }}
                                </h2>
                                <p class="mt-2 text-xs sm:text-sm text-brand-secondary leading-relaxed">
                                    {{ $step->instruction }}
                                </p>
                            </div>
                        </div>

                        @if ($step->tip_text)
                        <!-- Tip Box -->
                        <div class="mt-4 md:ml-11 px-3.5 py-2.5 rounded-xl bg-brand-tipBg border border-brand-tipBorder text-brand-tipText text-xs font-medium leading-relaxed">
                            {{ $step->tip_text }}
                        </div>
                        @endif
                    </div>

                    <!-- Right Visual Illustration Placeholder -->
                    <figure class="w-full md:w-56 lg:w-64 h-36 sm:h-40 rounded-xl bg-brand-subtle border border-brand-border flex flex-col items-center justify-center p-4 text-center shrink-0">
                        @if ($step->icon_key === 'doc')
                        <svg class="w-6 h-6 text-brand-muted mb-2" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                            <polyline points="14 2 14 8 20 8"></polyline>
                        </svg>
                        @elseif ($step->icon_key === 'export')
                        <svg class="w-6 h-6 text-brand-muted mb-2" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <polyline points="17 1 21 5 17 9"></polyline>
                            <path d="M3 11V9a4 4 0 0 1 4-4h14"></path>
                            <polyline points="7 23 3 19 7 15"></polyline>
                            <path d="M21 13v2a4 4 0 0 1-4 4H3"></path>
                        </svg>
                        @elseif ($step->icon_key === 'folder')
                        <svg class="w-6 h-6 text-brand-muted mb-2" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"></path>
                        </svg>
                        @else
                        <svg class="w-6 h-6 text-brand-muted mb-2" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                            <polyline points="7 10 12 15 17 10"></polyline>
                            <line x1="12" y1="15" x2="12" y2="3"></line>
                        </svg>
                        @endif
                        <figcaption class="text-[11px] font-medium text-brand-secondary leading-snug">
                            {{ $step->illustration_caption ?? 'Ilustrasi Langkah ' . $step->step_number }}
                        </figcaption>
                    </figure>
                </li>
                @endforeach
            </ol>

            <!-- FEEDBACK CARD -->
            <section class="mt-6 sm:mt-8 bg-brand-surface rounded-2xl border border-brand-border p-5 sm:p-6" aria-labelledby="heading-feedback">
                <h2 id="heading-feedback" class="text-sm sm:text-base font-bold text-brand-dark">
                    Apakah panduan ini berhasil menyelesaikan masalah Anda?
                </h2>

                <form id="feedback-form" action="{{ route('panduan.feedback.store') }}" method="POST" class="mt-4 space-y-3" novalidate>
                    @csrf
                    <input type="hidden" name="solution_id" value="{{ $guide->id }}">
                    <input type="hidden" name="is_helpful" id="is-helpful-input" value="">
                    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5">
                        <div class="flex items-center gap-2.5 shrink-0">
                            <button
                                type="button"
                                id="btn-helpful-yes"
                                aria-pressed="false"
                                class="flex-1 sm:flex-none min-h-[44px] px-4 py-2 rounded-xl bg-[#047857] hover:bg-[#065F46] text-white text-xs sm:text-sm font-semibold inline-flex items-center justify-center gap-1.5 transition-colors"
                            >
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <polyline points="20 6 9 17 4 12"></polyline>
                                </svg>
                                <span>Ya, Sangat Membantu</span>
                            </button>
                            <button
                                type="button"
                                id="btn-helpful-no"
                                aria-pressed="false"
                                class="flex-1 sm:flex-none min-h-[44px] px-4 py-2 rounded-xl bg-[#B91C1C] hover:bg-[#991B1B] text-white text-xs sm:text-sm font-semibold inline-flex items-center justify-center gap-1.5 transition-colors"
                            >
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <line x1="18" y1="6" x2="6" y2="18"></line>
                                    <line x1="6" y1="6" x2="18" y2="18"></line>
                                </svg>
                                <span>Belum Berhasil</span>
                            </button>
                        </div>

                        <div class="flex-1 flex items-center gap-2 min-w-0">
                            <label for="feedback-note" class="sr-only">Tuliskan saran singkat atau bagian yang belum jelas</label>
                            <input
                                type="text"
                                id="feedback-note"
                                name="note"
                                placeholder="Tuliskan saran singkat atau bagian yang belum jelas..."
                                class="w-full min-w-0 min-h-[44px] px-3.5 py-2 rounded-xl bg-brand-canvas border border-brand-border text-xs sm:text-sm text-brand-dark placeholder-brand-muted focus:border-brand-dark focus:outline-none"
                            >
                            <button
                                type="submit"
                                class="min-h-[44px] px-4 py-2 rounded-xl bg-brand-dark hover:bg-brand-darkHover text-white text-xs font-semibold shrink-0 transition-colors"
                            >
                                Kirim
                            </button>
                        </div>
                    </div>

                    <p id="feedback-status" class="hidden text-xs sm:text-sm font-medium text-brand-successText" role="status" aria-live="polite"></p>
                    <p id="feedback-error" class="hidden text-xs sm:text-sm font-medium text-red-700" role="alert"></p>
                    @error('is_helpful')
                        <p class="text-xs sm:text-sm font-medium text-red-700" role="alert">{{ $message }}</p>
                    @enderror
                </form>

                <div class="mt-4 pt-3 border-t border-slate-100">
                    <a href="/tanya-relawan" class="text-xs sm:text-sm font-semibold text-brand-dark hover:underline underline-offset-4 inline-flex items-center gap-1 py-1">
                        <span>Masih Bingung? Tanya Relawan Digital</span>
                        <span aria-hidden="true">&rarr;</span>
                    </a>
                </div>
            </section>

            <!-- BOTTOM CTA BANNER -->
            <section class="mt-6 sm:mt-8 pb-4" aria-labelledby="heading-cta-detail">
                <div class="rounded-2xl bg-brand-banner border border-brand-border p-6 sm:p-8 flex flex-col md:flex-row md:items-center justify-between gap-5">
                    <div class="max-w-xl">
                        <h2 id="heading-cta-detail" class="text-base sm:text-lg font-extrabold text-brand-dark">
                            Mengalami kendala berbeda pada laptop atau HP Anda?
                        </h2>
                        <p class="mt-1.5 text-xs sm:text-sm text-brand-secondary leading-relaxed">
                            Konsultasikan langsung dengan relawan kami tanpa dipungut biaya apa pun.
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

            // Feedback Interaction
            const btnYes = document.getElementById('btn-helpful-yes');
            const btnNo = document.getElementById('btn-helpful-no');
            const feedbackForm = document.getElementById('feedback-form');
            const feedbackNote = document.getElementById('feedback-note');
            const feedbackStatus = document.getElementById('feedback-status');
            const feedbackError = document.getElementById('feedback-error');
            let selectedVote = '';

            function selectVote(vote) {
                selectedVote = vote;
                document.getElementById('is-helpful-input').value = vote === 'yes' ? '1' : '0';
                btnYes.setAttribute('aria-pressed', String(vote === 'yes'));
                btnNo.setAttribute('aria-pressed', String(vote === 'no'));
                btnYes.classList.toggle('ring-2', vote === 'yes');
                btnYes.classList.toggle('ring-offset-2', vote === 'yes');
                btnYes.classList.toggle('ring-[#047857]', vote === 'yes');
                btnNo.classList.toggle('ring-2', vote === 'no');
                btnNo.classList.toggle('ring-offset-2', vote === 'no');
                btnNo.classList.toggle('ring-[#B91C1C]', vote === 'no');

                feedbackError.classList.add('hidden');
                feedbackStatus.classList.remove('hidden');
                feedbackStatus.textContent = vote === 'yes'
                    ? 'Pilihan "Ya, Sangat Membantu" dipilih. Klik Kirim untuk menyimpan penilaian Anda.'
                    : 'Pilihan "Belum Berhasil" dipilih. Anda dapat menambahkan saran lalu klik Kirim.';
            }

            btnYes.addEventListener('click', function () { selectVote('yes'); });
            btnNo.addEventListener('click', function () { selectVote('no'); });

            feedbackForm.addEventListener('submit', function (event) {
                if (!selectedVote) {
                    event.preventDefault();
                    feedbackStatus.classList.add('hidden');
                    feedbackError.classList.remove('hidden');
                    feedbackError.textContent = 'Pilih salah satu penilaian (Ya, Sangat Membantu / Belum Berhasil) terlebih dahulu.';
                    return;
                }
                feedbackError.classList.add('hidden');
            });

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
