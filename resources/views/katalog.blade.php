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
        body { font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif; background-color: #F8F9FA; color: #1E1E2D; }
        a[href], button:not(:disabled), select:not(:disabled), label[for] { cursor: pointer; }
        button:disabled, select:disabled { cursor: not-allowed; }
        :focus-visible { outline: 2px solid #1E1E2D; outline-offset: 2px; }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { animation-duration: 0.01ms !important; transition-duration: 0.01ms !important; scroll-behavior: auto !important; }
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
            <x-brand-logo />

            <nav class="hidden md:flex items-center gap-7 text-sm" aria-label="Navigasi utama">
                <a href="/" class="py-2 font-medium text-brand-secondary hover:text-brand-dark transition-colors">Beranda</a>
                <a href="/katalog" aria-current="page" class="relative py-2 font-bold text-brand-dark">
                    Katalog Panduan
                    <span class="absolute left-0 right-0 -bottom-0.5 h-0.5 bg-brand-dark rounded-full" aria-hidden="true"></span>
                </a>
                <a href="/tanya-relawan" class="py-2 font-medium text-brand-secondary hover:text-brand-dark transition-colors">Tanya Relawan</a>
                <a href="/tentang" class="py-2 font-medium text-brand-secondary hover:text-brand-dark transition-colors">Tentang KlikSolusi</a>
            </nav>

            <button type="button" id="mobile-menu-btn" class="md:hidden inline-flex items-center justify-center w-11 h-11 rounded-xl border border-brand-border bg-brand-surface text-brand-dark hover:bg-brand-subtle" aria-expanded="false" aria-controls="mobile-menu" aria-label="Buka menu navigasi">
                <svg id="menu-icon-open" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="3" y1="6" x2="21" y2="6"></line><line x1="3" y1="12" x2="21" y2="12"></line><line x1="3" y1="18" x2="21" y2="18"></line></svg>
                <svg id="menu-icon-close" class="w-5 h-5 hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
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
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav aria-label="Breadcrumb" class="text-xs text-brand-muted mb-3">
                <ol class="flex items-center gap-1.5 flex-wrap">
                    <li><a href="/" class="hover:text-brand-dark hover:underline underline-offset-4">Beranda</a></li>
                    <li aria-hidden="true">/</li>
                    <li class="text-brand-secondary font-medium" aria-current="page">Katalog Panduan</li>
                </ol>
            </nav>

            <div class="mb-6">
                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-brand-dark">Katalog Seluruh Panduan Digital</h1>
                <p class="mt-1.5 text-sm text-brand-secondary max-w-2xl">
                    Telusuri materi tutorial mandiri langkah demi langkah yang telah disusun dan diverifikasi oleh tim relawan.
                </p>
            </div>

            <!-- FILTER & SEARCH TOOLBAR -->
            <form method="GET" action="{{ route('katalog') }}" class="flex flex-col lg:flex-row lg:items-center gap-3 mb-6">
                <input type="hidden" name="kategori" value="{{ $categorySlug }}">
                <div class="relative flex-1 lg:max-w-xs">
                    <label for="catalog-search" class="sr-only">Cari panduan dalam katalog</label>
                    <svg class="w-4 h-4 text-brand-muted absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                    <input
                        type="search"
                        id="catalog-search"
                        name="q"
                        value="{{ $query }}"
                        placeholder="Cari panduan dalam katalog..."
                        class="w-full min-h-[44px] pl-10 pr-3.5 py-2 rounded-xl bg-brand-surface border border-brand-border text-sm text-brand-dark placeholder-brand-muted focus:border-brand-dark focus:outline-none"
                    >
                </div>

                <!-- Category Tabs -->
                <div class="flex items-center gap-2 overflow-x-auto pb-1 lg:pb-0 flex-1" role="navigation" aria-label="Filter kategori panduan">
                    <a
                        href="{{ route('katalog', ['kategori' => 'all', 'q' => $query, 'urut' => $sort]) }}"
                        class="min-h-[40px] px-3.5 py-1.5 rounded-xl text-xs whitespace-nowrap shrink-0 inline-flex items-center transition-colors {{ $categorySlug === 'all' ? 'bg-brand-dark text-white font-semibold' : 'bg-brand-surface border border-brand-border text-brand-secondary hover:text-brand-dark font-medium' }}"
                    >
                        Semua ({{ $totalPublished }})
                    </a>
                    @foreach ($categories as $cat)
                        <a
                            href="{{ route('katalog', ['kategori' => $cat->slug, 'q' => $query, 'urut' => $sort]) }}"
                            class="min-h-[40px] px-3.5 py-1.5 rounded-xl text-xs whitespace-nowrap shrink-0 inline-flex items-center transition-colors {{ $categorySlug === $cat->slug ? 'bg-brand-dark text-white font-semibold' : 'bg-brand-surface border border-brand-border text-brand-secondary hover:text-brand-dark font-medium' }}"
                        >
                            {{ $cat->name }} ({{ $cat->solutions_count }})
                        </a>
                    @endforeach
                </div>

                <div class="shrink-0 flex items-center gap-2">
                    <label for="catalog-sort" class="sr-only">Urutkan panduan</label>
                    <select id="catalog-sort" name="urut" onchange="this.form.submit()" class="w-full lg:w-auto min-h-[44px] px-3.5 py-2 rounded-xl bg-brand-surface border border-brand-border text-xs font-semibold text-brand-dark focus:border-brand-dark focus:outline-none">
                        <option value="default" @selected($sort === 'default')>Urutan Terbaru</option>
                        <option value="duration-asc" @selected($sort === 'duration-asc')>Durasi Tercepat</option>
                        <option value="title-asc" @selected($sort === 'title-asc')>Judul (A - Z)</option>
                    </select>
                </div>
            </form>

            <div class="flex items-center justify-between mb-4">
                <p class="text-xs font-medium text-brand-secondary">
                    Menampilkan {{ $guides->count() }} dari {{ $guides->total() }} panduan
                </p>
            </div>

            @if ($guides->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-5">
                    @foreach ($guides as $guide)
                        <article class="flex flex-col justify-between h-full bg-brand-surface rounded-2xl border border-brand-border hover:border-brand-borderStrong transition-colors p-4">
                            <div>
                                <div class="h-28 rounded-xl bg-brand-subtle p-3.5 flex items-start justify-between">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-brand-surface text-[11px] font-semibold text-brand-secondary border border-brand-border">
                                        {{ $guide->category?->name ?? 'Umum' }}
                                    </span>
                                    <svg class="w-5 h-5 text-brand-muted mt-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                        <polyline points="14 2 14 8 20 8"></polyline>
                                    </svg>
                                </div>
                                <h2 class="mt-3.5 text-sm sm:text-[15px] font-bold text-brand-dark leading-snug line-clamp-2">
                                    {{ $guide->title }}
                                </h2>
                                <p class="mt-2 text-xs text-brand-secondary leading-relaxed line-clamp-2">
                                    {{ $guide->problem_summary }}
                                </p>
                            </div>
                            <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between gap-2 text-xs">
                                <span class="text-brand-muted font-medium">Estimasi: {{ $guide->estimated_minutes }} Menit &middot; {{ $guide->difficulty }}</span>
                                <a href="{{ route('panduan.show', $guide->slug) }}" class="font-bold text-brand-dark hover:underline underline-offset-4 inline-flex items-center gap-1 py-1 shrink-0">
                                    <span>Baca Panduan</span>
                                    <span aria-hidden="true">&rarr;</span>
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>

                @if ($guides->hasPages())
                    <nav aria-label="Navigasi halaman katalog" class="mt-8 flex items-center justify-center gap-2 flex-wrap">
                        @if ($guides->onFirstPage())
                            <span class="min-h-[40px] px-3.5 py-2 rounded-xl border border-brand-border bg-brand-surface text-xs font-semibold text-brand-muted opacity-50 inline-flex items-center">&larr; Prev</span>
                        @else
                            <a href="{{ $guides->previousPageUrl() }}" class="min-h-[40px] px-3.5 py-2 rounded-xl border border-brand-border bg-brand-surface text-xs font-semibold text-brand-secondary hover:bg-brand-subtle inline-flex items-center">&larr; Prev</a>
                        @endif

                        @foreach (range(1, $guides->lastPage()) as $page)
                            <a
                                href="{{ $guides->url($page) }}"
                                @if ($page === $guides->currentPage()) aria-current="page" @endif
                                class="min-h-[40px] w-10 rounded-xl text-xs inline-flex items-center justify-center {{ $page === $guides->currentPage() ? 'bg-brand-dark text-white font-bold' : 'border border-brand-border bg-brand-surface text-brand-secondary hover:bg-brand-subtle font-semibold' }}"
                            >
                                {{ $page }}
                            </a>
                        @endforeach

                        @if ($guides->hasMorePages())
                            <a href="{{ $guides->nextPageUrl() }}" class="min-h-[40px] px-3.5 py-2 rounded-xl border border-brand-border bg-brand-surface text-xs font-semibold text-brand-secondary hover:bg-brand-subtle inline-flex items-center">Next &rarr;</a>
                        @else
                            <span class="min-h-[40px] px-3.5 py-2 rounded-xl border border-brand-border bg-brand-surface text-xs font-semibold text-brand-muted opacity-50 inline-flex items-center">Next &rarr;</span>
                        @endif
                    </nav>
                @endif
            @else
                <div class="mt-4 p-6 sm:p-8 rounded-2xl bg-brand-surface border border-brand-border text-center">
                    <h2 class="text-base font-bold text-brand-dark">Panduan tidak ditemukan di katalog</h2>
                    <p class="mt-1.5 text-xs sm:text-sm text-brand-secondary max-w-md mx-auto">
                        Tidak ada panduan yang cocok dengan kata kunci atau kategori yang dipilih.
                    </p>
                    <div class="mt-5 flex flex-col sm:flex-row items-center justify-center gap-3">
                        <a href="{{ route('katalog') }}" class="min-h-[44px] px-5 py-2.5 rounded-xl border border-brand-borderStrong bg-brand-surface hover:bg-brand-subtle text-brand-dark text-sm font-semibold inline-flex items-center justify-center w-full sm:w-auto">
                            Tampilkan Semua Panduan
                        </a>
                        <a href="/tanya-relawan" class="min-h-[44px] px-5 py-2.5 rounded-xl bg-brand-dark hover:bg-brand-darkHover text-white text-sm font-semibold inline-flex items-center justify-center w-full sm:w-auto">
                            Tanya Relawan Sekarang
                        </a>
                    </div>
                </div>
            @endif

            <section class="mt-8 sm:mt-10 pb-4" aria-labelledby="heading-cta-catalog">
                <div class="rounded-2xl bg-brand-banner border border-brand-border p-6 sm:p-8 flex flex-col md:flex-row md:items-center justify-between gap-5">
                    <div class="max-w-2xl">
                        <h2 id="heading-cta-catalog" class="text-base sm:text-lg font-extrabold text-brand-dark">Tidak Menemukan Panduan yang Anda Butuhkan?</h2>
                        <p class="mt-1.5 text-xs sm:text-sm text-brand-secondary leading-relaxed">Ajukan kendala spesifik Anda ke sukarelawan digital KlikSolusi. Bebas biaya dan dijawab personal.</p>
                    </div>
                    <a href="/tanya-relawan" class="min-h-[44px] px-6 py-3 rounded-xl bg-brand-dark hover:bg-brand-darkHover text-white text-xs sm:text-sm font-semibold inline-flex items-center justify-center gap-2 shrink-0 w-full md:w-auto">
                        <span>Tanya Relawan Sekarang</span>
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
        })();
    </script>
</body>
</html>
