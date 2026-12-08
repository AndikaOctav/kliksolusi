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
        body { font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif; background-color: #F8F9FA; color: #1E1E2D; }
        a[href], button:not(:disabled), label[for], input[type="checkbox"]:not(:disabled) { cursor: pointer; }
        :focus-visible { outline: 2px solid #1E1E2D; outline-offset: 2px; }
    </style>
</head>
<body class="min-h-screen flex flex-col antialiased bg-brand-canvas text-brand-text overflow-x-hidden">
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-[100] focus:px-4 focus:py-2 focus:bg-brand-dark focus:text-white focus:rounded-lg focus:text-sm focus:font-semibold">
        Langsung ke konten utama
    </a>

    <header class="bg-brand-surface border-b border-brand-border sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 sm:h-[72px] flex items-center justify-between gap-4">
            <x-brand-logo />

            <nav class="hidden md:flex items-center gap-7 text-sm" aria-label="Navigasi utama">
                <a href="/" class="py-2 font-medium text-brand-secondary hover:text-brand-dark">Beranda</a>
                <a href="/katalog" aria-current="page" class="relative py-2 font-bold text-brand-dark">
                    Katalog Panduan
                    <span class="absolute left-0 right-0 -bottom-0.5 h-0.5 bg-brand-dark rounded-full" aria-hidden="true"></span>
                </a>
                <a href="/tanya-relawan" class="py-2 font-medium text-brand-secondary hover:text-brand-dark">Tanya Relawan</a>
                <a href="/tentang" class="py-2 font-medium text-brand-secondary hover:text-brand-dark">Tentang KlikSolusi</a>
            </nav>

            <button type="button" id="mobile-menu-btn" class="md:hidden inline-flex items-center justify-center w-11 h-11 rounded-xl border border-brand-border bg-brand-surface text-brand-dark" aria-expanded="false" aria-controls="mobile-menu" aria-label="Buka menu navigasi">
                <svg id="menu-icon-open" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="3" y1="6" x2="21" y2="6"></line><line x1="3" y1="12" x2="21" y2="12"></line><line x1="3" y1="18" x2="21" y2="18"></line></svg>
                <svg id="menu-icon-close" class="w-5 h-5 hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
            </button>
        </div>

        <nav id="mobile-menu" class="hidden md:hidden border-t border-brand-border bg-brand-surface px-4 py-3 space-y-1" aria-label="Navigasi seluler">
            <a href="/" class="flex items-center min-h-[44px] px-3 rounded-lg text-brand-secondary font-medium text-sm">Beranda</a>
            <a href="/katalog" aria-current="page" class="flex items-center min-h-[44px] px-3 rounded-lg bg-brand-subtle text-brand-dark font-bold text-sm">Katalog Panduan</a>
            <a href="/tanya-relawan" class="flex items-center min-h-[44px] px-3 rounded-lg text-brand-secondary font-medium text-sm">Tanya Relawan</a>
            <a href="/tentang" class="flex items-center min-h-[44px] px-3 rounded-lg text-brand-secondary font-medium text-sm">Tentang KlikSolusi</a>
        </nav>
    </header>

    <main id="main-content" class="flex-1 py-6 sm:py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav aria-label="Breadcrumb" class="text-xs text-brand-muted mb-3">
                <ol class="flex items-center gap-1.5 flex-wrap">
                    <li><a href="/" class="hover:text-brand-dark hover:underline underline-offset-4">Beranda</a></li>
                    <li aria-hidden="true">/</li>
                    <li class="text-brand-secondary font-medium" aria-current="page">Hasil Pencarian</li>
                </ol>
            </nav>

            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-6">
                <div class="flex flex-wrap items-center gap-3">
                    <h1 class="text-xl sm:text-2xl font-extrabold tracking-tight text-brand-dark">
                        Hasil Pencarian untuk: &ldquo;{{ $query !== '' ? $query : 'Semua Panduan' }}&rdquo;
                    </h1>
                    <span class="inline-flex items-center px-3 py-1 rounded-full bg-brand-subtle border border-brand-border text-xs font-semibold text-brand-secondary">
                        Menampilkan {{ $results->count() }} panduan relevan
                    </span>
                </div>

                <form action="{{ route('hasil-pencarian') }}" method="GET" class="w-full lg:w-80 shrink-0">
                    <label for="refine-search-input" class="sr-only">Ubah kata kunci pencarian</label>
                    <div class="flex items-center gap-2 bg-brand-surface rounded-xl border border-brand-border focus-within:border-brand-dark px-3 py-1.5">
                        <input type="search" id="refine-search-input" name="q" value="{{ $query }}" placeholder="Cari topik lain..." class="w-full min-w-0 bg-transparent text-sm text-brand-dark placeholder-brand-muted focus:outline-none py-1">
                        <button type="submit" class="min-h-[36px] px-3 rounded-lg bg-brand-dark hover:bg-brand-darkHover text-white text-xs font-semibold shrink-0">Cari</button>
                    </div>
                </form>
            </div>

            <div class="lg:hidden mb-4">
                <button type="button" id="mobile-filter-toggle" aria-expanded="false" aria-controls="filter-sidebar" class="w-full min-h-[44px] px-4 py-2.5 rounded-xl bg-brand-surface border border-brand-border text-sm font-bold text-brand-dark flex items-center justify-between">
                    <span>Filter Hasil</span>
                    <span id="mobile-filter-chevron" class="text-xs font-medium text-brand-secondary">Tampilkan</span>
                </button>
            </div>

            <div class="flex flex-col lg:flex-row items-start gap-6">
                <!-- SIDEBAR FILTER -->
                <aside id="filter-sidebar" class="hidden lg:block w-full lg:w-64 xl:w-72 shrink-0 bg-brand-surface rounded-2xl border border-brand-border p-5" aria-label="Filter hasil pencarian">
                    <form method="GET" action="{{ route('hasil-pencarian') }}">
                        <input type="hidden" name="q" value="{{ $query }}">
                        <h2 class="text-sm font-bold text-brand-dark">Filter Hasil</h2>

                        <fieldset class="mt-5">
                            <legend class="text-[11px] font-bold uppercase tracking-wider text-brand-muted mb-3">Kategori</legend>
                            <div class="space-y-2.5">
                                @foreach ($categories as $cat)
                                    <label class="flex items-center justify-between gap-2 text-xs sm:text-[13px] text-brand-dark min-h-[36px] lg:min-h-0">
                                        <span class="flex items-center gap-2.5">
                                            <input type="checkbox" name="kategori[]" value="{{ $cat->slug }}" @checked(in_array($cat->slug, $selectedCategories, true)) class="w-4 h-4 rounded border-brand-borderStrong accent-brand-dark">
                                            <span class="font-medium">{{ $cat->name }}</span>
                                        </span>
                                        <span class="text-brand-muted font-medium">({{ $cat->solutions_count }})</span>
                                    </label>
                                @endforeach
                            </div>
                        </fieldset>

                        <fieldset class="mt-6">
                            <legend class="text-[11px] font-bold uppercase tracking-wider text-brand-muted mb-3">Tingkat Kesulitan</legend>
                            <div class="space-y-2.5">
                                @foreach (['Pemula', 'Menengah'] as $lvl)
                                    <label class="flex items-center gap-2.5 text-xs sm:text-[13px] text-brand-dark min-h-[36px] lg:min-h-0">
                                        <input type="checkbox" name="tingkat[]" value="{{ $lvl }}" @checked(in_array($lvl, $selectedLevels, true)) class="w-4 h-4 rounded border-brand-borderStrong accent-brand-dark">
                                        <span class="font-medium">{{ $lvl }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </fieldset>

                        <div class="mt-6 space-y-2">
                            <button type="submit" class="w-full min-h-[44px] px-4 py-2 rounded-xl bg-brand-dark hover:bg-brand-darkHover text-white text-xs font-bold transition-colors">
                                Terapkan Filter
                            </button>
                            <a href="{{ route('hasil-pencarian', ['q' => $query]) }}" class="w-full min-h-[44px] px-4 py-2 rounded-xl border border-brand-borderStrong bg-brand-surface hover:bg-brand-subtle text-xs font-bold text-brand-dark inline-flex items-center justify-center">
                                Reset Filter
                            </a>
                        </div>
                    </form>
                </aside>

                <!-- RESULTS LIST -->
                <div class="flex-1 min-w-0 w-full">
                    @if ($results->count() > 0)
                        <div class="space-y-4">
                            @foreach ($results as $guide)
                                <article class="bg-brand-surface rounded-2xl border border-brand-border hover:border-brand-borderStrong transition-colors p-5 sm:p-6">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-brand-successBg text-brand-successText text-[11px] font-semibold">
                                        {{ $guide->category?->name ?? 'Umum' }}
                                    </span>
                                    <h2 class="mt-3 text-base sm:text-lg font-bold text-brand-dark leading-snug">
                                        {{ $guide->title }}
                                    </h2>
                                    <p class="mt-1.5 text-xs sm:text-sm text-brand-secondary leading-relaxed">
                                        {{ $guide->problem_summary }}
                                    </p>
                                    <div class="mt-4 pt-4 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                        <p class="text-xs text-brand-muted font-medium">
                                            Estimasi: {{ $guide->estimated_minutes }} Menit &middot; Tingkat: {{ $guide->difficulty }}
                                        </p>
                                        <a href="{{ route('panduan.show', $guide->slug) }}" class="min-h-[44px] px-5 py-2.5 rounded-xl bg-brand-dark hover:bg-brand-darkHover text-white text-xs sm:text-sm font-semibold inline-flex items-center justify-center gap-2 shrink-0 w-full sm:w-auto">
                                            <span>Baca Panduan</span>
                                            <span aria-hidden="true">&rarr;</span>
                                        </a>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    @else
                        <div class="p-6 sm:p-8 rounded-2xl bg-brand-surface border border-brand-border text-center">
                            <h2 class="text-base font-bold text-brand-dark">Tidak ada panduan yang cocok dengan pencarian ini</h2>
                            <p class="mt-1.5 text-xs sm:text-sm text-brand-secondary max-w-md mx-auto">
                                Coba ubah kata kunci atau reset filter, atau ajukan kendala Anda langsung kepada relawan digital kami.
                            </p>
                            <div class="mt-5 flex flex-col sm:flex-row items-center justify-center gap-3">
                                <a href="{{ route('hasil-pencarian') }}" class="min-h-[44px] px-5 py-2.5 rounded-xl border border-brand-borderStrong bg-brand-surface hover:bg-brand-subtle text-brand-dark text-sm font-semibold inline-flex items-center justify-center w-full sm:w-auto">
                                    Lihat Semua Panduan
                                </a>
                                <a href="/tanya-relawan" class="min-h-[44px] px-5 py-2.5 rounded-xl bg-brand-dark hover:bg-brand-darkHover text-white text-sm font-semibold inline-flex items-center justify-center w-full sm:w-auto">
                                    Ajukan ke Relawan Digital
                                </a>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <section class="mt-8 sm:mt-10 pb-4">
                <div class="rounded-2xl bg-brand-surface border border-brand-border p-6 sm:p-8 flex flex-col md:flex-row md:items-center justify-between gap-5">
                    <div class="max-w-2xl">
                        <h2 class="text-base sm:text-lg font-extrabold text-brand-dark">Tidak menemukan solusi yang sesuai dengan masalah Anda?</h2>
                        <p class="mt-1.5 text-xs sm:text-sm text-brand-secondary">Jangan menyerah! Ajukan kendala dan screenshot Anda kepada Relawan Digital secara cuma-cuma.</p>
                    </div>
                    <a href="/tanya-relawan" class="min-h-[44px] px-6 py-3 rounded-xl bg-brand-dark hover:bg-brand-darkHover text-white text-xs sm:text-sm font-semibold inline-flex items-center justify-center gap-2 shrink-0 w-full md:w-auto">
                        <span>Ajukan ke Relawan Digital</span>
                        <span aria-hidden="true">&rarr;</span>
                    </a>
                </div>
            </section>
        </div>
    </main>

    <footer class="bg-brand-surface border-t border-brand-border mt-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-brand-muted">
            <p class="text-center sm:text-left">&copy; 2026 PT Solusi Digital Indonesia (Klik Solusi). Seluruh hak cipta dilindungi undang-undang.</p>
            <a href="/tentang" class="min-h-[44px] sm:min-h-0 py-2 sm:py-0 font-semibold text-brand-secondary hover:text-brand-dark">Tentang KlikSolusi</a>
        </div>
    </footer>

    <script>
        (function () {
            const btn = document.getElementById('mobile-menu-btn');
            const menu = document.getElementById('mobile-menu');
            const openIcon = document.getElementById('menu-icon-open');
            const closeIcon = document.getElementById('menu-icon-close');
            btn.addEventListener('click', function () {
                const open = btn.getAttribute('aria-expanded') !== 'true';
                btn.setAttribute('aria-expanded', String(open));
                menu.classList.toggle('hidden', !open);
                openIcon.classList.toggle('hidden', open);
                closeIcon.classList.toggle('hidden', !open);
            });

            const toggle = document.getElementById('mobile-filter-toggle');
            const sidebar = document.getElementById('filter-sidebar');
            const chevron = document.getElementById('mobile-filter-chevron');
            toggle.addEventListener('click', function () {
                const open = toggle.getAttribute('aria-expanded') === 'true';
                toggle.setAttribute('aria-expanded', String(!open));
                sidebar.classList.toggle('hidden', open);
                chevron.textContent = open ? 'Tampilkan' : 'Sembunyikan';
            });
        })();
    </script>
</body>
</html>
