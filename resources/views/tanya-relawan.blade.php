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
                <a
                    href="{{ route('tanya-relawan', ['tab' => 'kirim']) }}"
                    class="min-h-[44px] px-4 py-2 rounded-xl {{ $activeTab === 'kirim' ? 'bg-brand-dark text-white' : 'bg-brand-subtle text-brand-secondary hover:text-brand-dark' }} text-xs sm:text-sm font-semibold inline-flex items-center transition-colors"
                >
                    Ajukan Pertanyaan Baru
                </a>
                <a
                    href="{{ route('tanya-relawan', ['tab' => 'cek']) }}"
                    class="min-h-[44px] px-4 py-2 rounded-xl {{ $activeTab === 'cek' ? 'bg-brand-dark text-white' : 'bg-brand-subtle text-brand-secondary hover:text-brand-dark' }} text-xs sm:text-sm font-semibold inline-flex items-center transition-colors"
                >
                    Cek Status Tiket
                </a>
            </div>

            <!-- PANEL 1: AJUKAN PERTANYAAN BARU -->
            <section id="panel-kirim" class="{{ $activeTab === 'kirim' ? '' : 'hidden' }}">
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
                    <form id="question-form" action="{{ route('tanya-relawan.store') }}" method="POST" enctype="multipart/form-data" class="lg:col-span-8 bg-brand-surface rounded-2xl border border-brand-border p-5 sm:p-7 space-y-5" novalidate>
                        @csrf
                        <div>
                            <label for="nama" class="block text-xs sm:text-sm font-bold text-brand-dark mb-1.5">
                                Nama Panggilan <span class="text-red-700" aria-hidden="true">*</span>
                            </label>
                            <input
                                type="text"
                                id="nama"
                                name="nama"
                                value="{{ old('nama') }}"
                                required
                                placeholder="Contoh: Pak Joko atau Ibu Sari"
                                class="w-full min-h-[44px] px-3.5 py-2.5 rounded-xl bg-brand-canvas border border-brand-border text-sm text-brand-dark placeholder-brand-muted focus:border-brand-dark focus:bg-brand-surface focus:outline-none"
                            >
                            <p id="err-nama" class="hidden mt-1.5 text-xs text-red-700 font-medium" role="alert">Nama panggilan wajib diisi.</p>
                            @error('nama')<p class="mt-1.5 text-xs text-red-700 font-medium" role="alert">{{ $message }}</p>@enderror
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
                                @foreach ($categories as $cat)
                                    <option value="{{ $cat->id }}" @selected(old('kategori') == $cat->id)>{{ $cat->name }}</option>
                                @endforeach
                            </select>
                            @error('kategori')<p class="mt-1.5 text-xs text-red-700 font-medium" role="alert">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label for="judul" class="block text-xs sm:text-sm font-bold text-brand-dark mb-1.5">
                                Judul Kendala <span class="text-red-700" aria-hidden="true">*</span>
                            </label>
                            <input
                                type="text"
                                id="judul"
                                name="judul"
                                value="{{ old('judul', $prefillTitle) }}"
                                required
                                placeholder="Contoh: Memori HP penuh terus padahal galeri foto sudah dihapus"
                                class="w-full min-h-[44px] px-3.5 py-2.5 rounded-xl bg-brand-canvas border border-brand-border text-sm text-brand-dark placeholder-brand-muted focus:border-brand-dark focus:bg-brand-surface focus:outline-none"
                            >
                            <p id="err-judul" class="hidden mt-1.5 text-xs text-red-700 font-medium" role="alert">Judul kendala wajib diisi.</p>
                            @error('judul')<p class="mt-1.5 text-xs text-red-700 font-medium" role="alert">{{ $message }}</p>@enderror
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
                            >{{ old('detail') }}</textarea>
                            <p id="err-detail" class="hidden mt-1.5 text-xs text-red-700 font-medium" role="alert">Ceritakan detail kendala Anda minimal 10 karakter.</p>
                            @error('detail')<p class="mt-1.5 text-xs text-red-700 font-medium" role="alert">{{ $message }}</p>@enderror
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
            <section id="panel-cek" class="{{ $activeTab === 'cek' ? '' : 'hidden' }}">
                <div class="max-w-3xl">
                    <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-brand-dark">
                        Cek Status &amp; Jawaban Tiket
                    </h1>
                    <p class="mt-1.5 text-sm text-brand-secondary">
                        Masukkan kode tiket konsultasi Anda (misal contoh tiket: <code class="px-1.5 py-0.5 rounded bg-brand-subtle text-brand-dark font-semibold">KS-2026-849</code>) untuk melihat status terbaru.
                    </p>

                    <form id="track-form" action="{{ route('tanya-relawan') }}" method="GET" class="mt-6 bg-brand-surface rounded-2xl border border-brand-border p-5 sm:p-6" novalidate>
                        <input type="hidden" name="tab" value="cek">
                        <label for="kode-tiket-input" class="block text-xs sm:text-sm font-bold text-brand-dark mb-2">
                            Kode Tiket Konsultasi
                        </label>
                        <div class="flex flex-col sm:flex-row gap-2.5">
                            <input
                                type="text"
                                id="kode-tiket-input"
                                name="kode"
                                value="{{ $ticketCode }}"
                                placeholder="Masukkan kode tiket (contoh: KS-2026-849)"
                                class="flex-1 min-h-[44px] px-3.5 py-2.5 rounded-xl bg-brand-canvas border border-brand-border text-sm text-brand-dark uppercase placeholder:normal-case placeholder-brand-muted focus:border-brand-dark focus:bg-brand-surface focus:outline-none"
                            >
                            <button
                                type="submit"
                                class="min-h-[44px] px-6 py-2.5 rounded-xl bg-brand-dark hover:bg-brand-darkHover text-white text-sm font-semibold shrink-0 transition-colors"
                            >
                                Cek Status
                            </button>
                        </div>
                        <p id="track-error" class="hidden mt-2 text-xs text-red-700 font-medium" role="alert"></p>
                    </form>

                    @if (session('resolved_notice'))
                        <p class="mt-4 p-3.5 rounded-xl bg-brand-successBg border border-brand-successBorder text-xs sm:text-sm font-semibold text-brand-successText" role="status">
                            {{ session('resolved_notice') }}
                        </p>
                    @endif

                    @if ($trackedTicket)
                        <div class="mt-4 p-5 sm:p-6 rounded-2xl bg-brand-surface border border-brand-border space-y-5">
                            <div class="flex flex-wrap items-center justify-between gap-2 pb-4 border-b border-slate-100">
                                <p class="text-xs font-medium text-brand-muted">
                                    #{{ $trackedTicket->ticket_number }} &middot; {{ $trackedTicket->created_at->diffForHumans() }}
                                </p>
                                <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-brand-successBg text-brand-successText text-xs font-semibold">
                                    @if ($trackedTicket->status === 'selesai')
                                        Selesai &middot; Teratasi
                                    @elseif ($trackedTicket->status === 'dijawab')
                                        Sudah Dijawab oleh Relawan
                                    @elseif ($trackedTicket->status === 'diproses')
                                        Sedang Diproses Relawan
                                    @else
                                        Menunggu Jawaban Relawan
                                    @endif
                                </span>
                            </div>

                            <div class="rounded-xl bg-brand-subtle p-4">
                                <p class="text-xs text-brand-muted font-medium">
                                    Pertanyaan oleh: {{ $trackedTicket->requester_name }} (Kategori: {{ $trackedTicket->category?->name ?? 'Umum' }})
                                </p>
                                <h2 class="mt-1 text-sm sm:text-base font-bold text-brand-dark">
                                    &ldquo;{{ $trackedTicket->title }}&rdquo;
                                </h2>
                                <p class="mt-1.5 text-xs sm:text-sm text-brand-secondary leading-relaxed">
                                    {{ $trackedTicket->description }}
                                </p>
                            </div>

                            @if ($trackedTicket->replies->isNotEmpty())
                                @php $latestReply = $trackedTicket->replies->first(); @endphp
                                <div class="rounded-xl border border-brand-border p-4 sm:p-5 space-y-4">
                                    <div class="flex items-center gap-3">
                                        <span class="w-10 h-10 rounded-full bg-brand-subtle border border-brand-border text-brand-dark text-xs font-bold inline-flex items-center justify-center shrink-0" aria-hidden="true">
                                            {{ strtoupper(mb_substr($latestReply->sender_name, 0, 2)) }}
                                        </span>
                                        <div class="min-w-0">
                                            <p class="text-sm font-bold text-brand-dark">{{ $latestReply->sender_name }}</p>
                                            <p class="text-xs text-brand-muted">{{ $latestReply->sender_role_label }} &middot; {{ $latestReply->created_at->diffForHumans() }}</p>
                                        </div>
                                    </div>

                                    <div class="text-xs sm:text-sm text-brand-dark leading-relaxed whitespace-pre-line">{{ $latestReply->message }}</div>

                                    @if ($latestReply->attachment_caption)
                                        <figure class="rounded-xl bg-brand-subtle border border-brand-border p-5 flex flex-col items-center justify-center text-center">
                                            <svg class="w-6 h-6 text-brand-muted mb-2" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                                                <circle cx="8.5" cy="8.5" r="1.5"></circle>
                                                <polyline points="21 15 16 10 5 21"></polyline>
                                            </svg>
                                            <figcaption class="text-xs text-brand-secondary font-medium">
                                                {{ $latestReply->attachment_caption }}
                                            </figcaption>
                                        </figure>
                                    @endif

                                    <div class="pt-2 grid grid-cols-1 sm:grid-cols-2 gap-3">
                                        @if ($trackedTicket->status !== 'selesai')
                                            <form action="{{ route('tiket.resolve', $trackedTicket->ticket_number) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="w-full min-h-[44px] px-4 py-2.5 rounded-xl bg-[#047857] hover:bg-[#065F46] text-white text-xs sm:text-sm font-semibold inline-flex items-center justify-center gap-2 transition-colors">
                                                    <span>Solusi Berhasil Membantu (Tandai Selesai)</span>
                                                </button>
                                            </form>
                                        @else
                                            <span class="min-h-[44px] px-4 py-2.5 rounded-xl bg-brand-successBg text-brand-successText text-xs sm:text-sm font-semibold inline-flex items-center justify-center">
                                                Tiket Sudah Ditandai Selesai
                                            </span>
                                        @endif

                                        <a href="{{ route('tanya-relawan', ['tab' => 'kirim', 'judul' => 'Lanjutan Tiket ' . $trackedTicket->ticket_number]) }}" class="min-h-[44px] px-4 py-2.5 rounded-xl border border-brand-borderStrong bg-brand-surface hover:bg-brand-subtle text-brand-dark text-xs sm:text-sm font-semibold inline-flex items-center justify-center gap-2 transition-colors">
                                            <span>Tanya Lanjutan ke Relawan</span>
                                        </a>
                                    </div>
                                </div>
                            @else
                                <p class="text-xs sm:text-sm text-brand-secondary leading-relaxed">
                                    Pertanyaan Anda telah masuk ke antrean dan akan ditangani oleh relawan digital pada jam operasional (08.00 - 21.00 WIB).
                                </p>
                            @endif
                        </div>
                    @elseif ($ticketCode !== '')
                        <div class="mt-4 p-6 rounded-2xl bg-brand-surface border border-brand-border text-center">
                            <p class="text-sm font-bold text-brand-dark">Kode tiket &ldquo;{{ strtoupper($ticketCode) }}&rdquo; tidak ditemukan</p>
                            <p class="mt-1 text-xs sm:text-sm text-brand-secondary">
                                Pastikan penulisan kode tiket sudah benar (format: KS-2026-XXX) atau ajukan pertanyaan baru.
                            </p>
                        </div>
                    @endif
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

            // Question Form Submit (client-side pre-check before POST)
            const qForm = document.getElementById('question-form');
            const namaInput = document.getElementById('nama');
            const judulInput = document.getElementById('judul');
            const detailInput = document.getElementById('detail');

            qForm.addEventListener('submit', function (event) {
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

                if (!valid) {
                    event.preventDefault();
                }
            });

            // Track Form pre-check before GET
            const trackForm = document.getElementById('track-form');
            const kodeInput = document.getElementById('kode-tiket-input');
            const trackError = document.getElementById('track-error');

            trackForm.addEventListener('submit', function (event) {
                if (!kodeInput.value.trim()) {
                    event.preventDefault();
                    trackError.textContent = 'Masukkan kode tiket terlebih dahulu.';
                    trackError.classList.remove('hidden');
                }
            });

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
