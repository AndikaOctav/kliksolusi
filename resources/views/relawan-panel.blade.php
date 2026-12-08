<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Jawab Tiket Relawan Digital - Klik Solusi</title>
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
<body class="min-h-screen flex bg-brand-canvas text-brand-text overflow-x-hidden">
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-[100] focus:px-4 focus:py-2 focus:bg-brand-dark focus:text-white focus:rounded-lg focus:text-sm focus:font-semibold">
        Langsung ke ruang kerja relawan
    </a>

    <!-- MOBILE SIDEBAR BACKDROP -->
    <div id="sidebar-backdrop" class="hidden fixed inset-0 z-40 bg-slate-900/40 lg:hidden" aria-hidden="true"></div>

    <!-- SIDEBAR -->
    <aside
        id="relawan-sidebar"
        class="fixed inset-y-0 left-0 z-50 w-64 bg-brand-surface border-r border-brand-border flex flex-col justify-between transform -translate-x-full lg:translate-x-0 lg:static transition-transform"
        aria-label="Navigasi Relawan"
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
                        <span class="inline-block mt-1 px-1.5 py-0.5 rounded bg-brand-successBg text-brand-successText text-[10px] font-bold uppercase">Relawan</span>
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
                <p class="px-3 pb-2 text-[10px] font-bold uppercase tracking-wider text-brand-muted">Ruang Kerja</p>
                <a href="/admin/dashboard" class="flex items-center gap-3 min-h-[44px] px-3 rounded-xl text-brand-secondary hover:bg-brand-subtle hover:text-brand-dark text-xs sm:text-sm font-medium transition-colors">
                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path></svg>
                    <span>Dashboard Admin</span>
                </a>
                <a href="/relawan/tiket" aria-current="page" class="flex items-center justify-between gap-2 min-h-[44px] px-3 rounded-xl bg-brand-infoBg text-brand-infoText text-xs sm:text-sm font-bold">
                    <span class="flex items-center gap-3">
                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
                        <span>Antrean Tiket</span>
                    </span>
                    <span id="sidebar-waiting-badge" class="px-2 py-0.5 rounded-md bg-amber-100 text-amber-900 text-[11px] font-bold">2</span>
                </a>
                <a href="/katalog" class="flex items-center gap-3 min-h-[44px] px-3 rounded-xl text-brand-secondary hover:bg-brand-subtle hover:text-brand-dark text-xs sm:text-sm font-medium transition-colors">
                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path></svg>
                    <span>Katalog Panduan</span>
                </a>
            </nav>
        </div>

        <div class="p-4 border-t border-brand-border flex items-center justify-between gap-2">
            <div class="flex items-center gap-2.5 min-w-0">
                <span class="w-9 h-9 rounded-full bg-brand-subtle border border-brand-border text-brand-dark text-xs font-bold inline-flex items-center justify-center shrink-0" aria-hidden="true">RD</span>
                <div class="min-w-0">
                    <p class="text-xs font-bold text-brand-dark truncate">{{ auth()->user()?->name ?? 'Relawan Digital' }}</p>
                    <p class="text-[11px] text-brand-muted truncate">{{ auth()->user()?->email ?? 'Relawan' }}</p>
                </div>
            </div>
            <form method="POST" action="{{ route('portal-logout') }}">
                @csrf
                <button type="submit" class="w-9 h-9 rounded-lg hover:bg-brand-subtle text-brand-secondary hover:text-brand-dark inline-flex items-center justify-center shrink-0" aria-label="Keluar dari portal" title="Keluar">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                        <polyline points="16 17 21 12 16 7"></polyline>
                        <line x1="21" y1="12" x2="9" y2="12"></line>
                    </svg>
                </button>
            </form>
        </div>
    </aside>

    <!-- MAIN WORKSPACE -->
    <div class="flex-1 min-w-0 flex flex-col">
        <header class="bg-brand-surface border-b border-brand-border sticky top-0 z-30">
            <div class="px-4 sm:px-6 lg:px-8 h-16 sm:h-[72px] flex items-center justify-between gap-3">
                <div class="flex items-center gap-3 min-w-0">
                    <button
                        type="button"
                        id="open-sidebar-btn"
                        class="lg:hidden w-11 h-11 rounded-xl border border-brand-border bg-brand-surface text-brand-dark inline-flex items-center justify-center shrink-0"
                        aria-expanded="false"
                        aria-controls="relawan-sidebar"
                        aria-label="Buka menu relawan"
                    >
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <line x1="3" y1="6" x2="21" y2="6"></line>
                            <line x1="3" y1="12" x2="21" y2="12"></line>
                            <line x1="3" y1="18" x2="21" y2="18"></line>
                        </svg>
                    </button>
                    <h1 class="text-sm sm:text-base font-extrabold text-brand-dark truncate">
                        Ruang Relawan / Penanganan &amp; Balasan Tiket
                    </h1>
                </div>

                <span class="hidden sm:inline-flex items-center px-3 py-1.5 rounded-full bg-brand-successBg text-brand-successText text-xs font-semibold shrink-0">
                    Antrean Contoh (Pratinjau)
                </span>
            </div>
        </header>

        <main id="main-content" class="flex-1 p-4 sm:p-6 lg:p-8">
            @if (session('reply_sent'))
                <p class="mb-4 p-3.5 rounded-xl bg-brand-successBg text-brand-successText text-xs sm:text-sm font-semibold" role="status">
                    {{ session('reply_sent') }}
                </p>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
                <!-- LEFT: TICKET QUEUE -->
                <section class="lg:col-span-4 bg-brand-surface rounded-2xl border border-brand-border p-4" aria-labelledby="heading-queue">
                    <h2 id="heading-queue" class="text-sm font-bold text-brand-dark mb-3">Antrean Tiket Masuk</h2>

                    <!-- Status Tabs -->
                    <div class="flex items-center gap-1.5 mb-3" role="tablist" aria-label="Filter status antrean">
                        <a href="{{ route('relawan.tiket', ['status' => 'menunggu', 'q' => $query]) }}" class="flex-1 min-h-[38px] px-2.5 py-1.5 rounded-xl {{ $status === 'menunggu' ? 'bg-brand-dark text-white' : 'bg-brand-subtle text-brand-secondary' }} text-xs font-semibold inline-flex items-center justify-center">
                            Menunggu ({{ $counts['menunggu'] }})
                        </a>
                        <a href="{{ route('relawan.tiket', ['status' => 'diproses', 'q' => $query]) }}" class="flex-1 min-h-[38px] px-2.5 py-1.5 rounded-xl {{ $status === 'diproses' ? 'bg-brand-dark text-white' : 'bg-brand-subtle text-brand-secondary' }} text-xs font-semibold inline-flex items-center justify-center">
                            Diproses ({{ $counts['diproses'] }})
                        </a>
                        <a href="{{ route('relawan.tiket', ['status' => 'selesai', 'q' => $query]) }}" class="flex-1 min-h-[38px] px-2.5 py-1.5 rounded-xl {{ $status === 'selesai' ? 'bg-brand-dark text-white' : 'bg-brand-subtle text-brand-secondary' }} text-xs font-semibold inline-flex items-center justify-center">
                            Selesai ({{ $counts['selesai'] }})
                        </a>
                    </div>

                    <!-- Search Queue -->
                    <form method="GET" action="{{ route('relawan.tiket') }}" class="mb-3">
                        <input type="hidden" name="status" value="{{ $status }}">
                        <label for="queue-search" class="sr-only">Cari kode tiket atau pemohon</label>
                        <input
                            type="search"
                            id="queue-search"
                            name="q"
                            value="{{ $query }}"
                            placeholder="Cari kode tiket / topik..."
                            class="w-full min-h-[40px] px-3 py-2 rounded-xl bg-brand-canvas border border-brand-border text-xs text-brand-dark placeholder-brand-muted focus:border-brand-dark focus:bg-brand-surface focus:outline-none"
                        >
                    </form>

                    <!-- Queue List -->
                    <div class="space-y-2.5">
                        @forelse ($tickets as $item)
                            @php $isSel = $selectedTicket && $selectedTicket->id === $item->id; @endphp
                            <a
                                href="{{ route('relawan.tiket', ['status' => $status, 'kode' => $item->ticket_number, 'q' => $query]) }}"
                                class="block w-full text-left p-3.5 rounded-xl border transition-colors {{ $isSel ? 'border-brand-dark bg-brand-subtle' : 'border-brand-border bg-brand-surface hover:bg-brand-canvas' }}"
                            >
                                <div class="flex items-center justify-between gap-2 text-[11px] mb-1">
                                    <span class="font-bold text-brand-infoText">#{{ $item->ticket_number }}</span>
                                    <span class="text-brand-muted">{{ $item->created_at->diffForHumans() }}</span>
                                </div>
                                <p class="text-xs font-bold text-brand-dark line-clamp-1">{{ $item->title }}</p>
                                <p class="mt-0.5 text-[11px] text-brand-muted">{{ $item->requester_name }} &middot; {{ $item->category?->name ?? 'Umum' }}</p>
                            </a>
                        @empty
                            <p class="py-6 text-center text-xs text-brand-muted">
                                Tidak ada tiket pada status atau pencarian ini.
                            </p>
                        @endforelse
                    </div>
                </section>

                <!-- RIGHT: TICKET DETAIL & REPLY EDITOR -->
                <section id="reply-workspace" class="lg:col-span-8 bg-brand-surface rounded-2xl border border-brand-border p-5 sm:p-6 space-y-5">
                    @if ($selectedTicket)
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="px-2.5 py-1 rounded-md bg-brand-infoBg text-brand-infoText text-xs font-bold">#{{ $selectedTicket->ticket_number }}</span>
                            <span class="px-2.5 py-1 rounded-md bg-brand-subtle text-brand-secondary text-xs font-semibold">{{ $selectedTicket->category?->name ?? 'Umum' }}</span>
                            <span class="px-2.5 py-1 rounded-md bg-amber-50 text-amber-800 text-xs font-semibold uppercase">{{ $selectedTicket->status }}</span>
                        </div>

                        <div>
                            <h2 class="text-lg sm:text-xl font-extrabold text-brand-dark leading-snug">
                                {{ $selectedTicket->title }}
                            </h2>
                            <p class="mt-1 text-xs text-brand-muted">
                                Pengirim: {{ $selectedTicket->requester_name }} &middot; Perangkat: {{ $selectedTicket->device_info ?: 'Tidak disebutkan' }} &middot; {{ $selectedTicket->created_at->diffForHumans() }}
                            </p>
                        </div>

                        <!-- User Problem Box -->
                        <div class="rounded-xl bg-brand-canvas border border-brand-border p-4">
                            <p class="text-xs font-bold text-brand-dark mb-1">Kendala Pengguna:</p>
                            <p class="text-xs sm:text-sm text-brand-secondary leading-relaxed">{{ $selectedTicket->description }}</p>
                        </div>

                        @if ($selectedTicket->replies->isNotEmpty())
                            <div class="rounded-xl bg-brand-successBg border border-emerald-200 p-4 space-y-2">
                                <p class="text-xs font-bold text-brand-successText">Balasan Terakhir Relawan:</p>
                                <p class="text-xs sm:text-sm text-brand-dark whitespace-pre-line">{{ $selectedTicket->replies->first()->message }}</p>
                            </div>
                        @endif

                        <!-- Reply Form -->
                        <form id="reply-form" action="{{ route('relawan.tiket.reply', $selectedTicket) }}" method="POST" enctype="multipart/form-data" class="space-y-4" novalidate>
                            @csrf
                            <div>
                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-1.5">
                                    <label for="reply-textarea" class="text-xs sm:text-sm font-bold text-brand-dark">
                                        Tulis Langkah-Langkah Solusi untuk Pengguna Awam <span class="text-red-700" aria-hidden="true">*</span>
                                    </label>
                                    <div class="shrink-0">
                                        <label for="reply-template" class="sr-only">Pilih template solusi</label>
                                        <select id="reply-template" class="min-h-[36px] px-3 py-1 rounded-lg bg-brand-canvas border border-brand-border text-xs font-semibold text-brand-dark focus:border-brand-dark focus:outline-none">
                                            <option value="">Sisipkan Template...</option>
                                            <option value="memori">Template: Solusi Memori HP</option>
                                            <option value="pdf">Template: Konversi Word ke PDF</option>
                                            <option value="email">Template: Kirim File Besar Email</option>
                                        </select>
                                    </div>
                                </div>
                                <p class="text-xs text-brand-muted mb-2">
                                    Gunakan bahasa santun, sederhana, dan nomor urut langkah yang jelas agar mudah dipraktikkan.
                                </p>
                                <textarea
                                    id="reply-textarea"
                                    name="message"
                                    rows="7"
                                    required
                                    placeholder="Tuliskan langkah penyelesaian secara berurutan..."
                                    class="w-full px-3.5 py-3 rounded-xl bg-brand-canvas border border-brand-border text-xs sm:text-sm text-brand-dark placeholder-brand-muted focus:border-brand-dark focus:bg-brand-surface focus:outline-none leading-relaxed"
                                >{{ old('message') }}</textarea>
                                <p id="err-reply" class="hidden mt-1.5 text-xs text-red-700 font-medium" role="alert">
                                    Tuliskan langkah jawaban terlebih dahulu sebelum mengirim.
                                </p>
                                @error('message')<p class="mt-1.5 text-xs text-red-700 font-medium" role="alert">{{ $message }}</p>@enderror
                            </div>

                            <!-- Attachment -->
                            <div>
                                <label for="reply-image" class="block text-xs font-bold text-brand-dark mb-1.5">
                                    Lampirkan Gambar Ilustrasi Solusi (Opsional)
                                </label>
                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 p-3.5 rounded-xl bg-brand-canvas border border-brand-border">
                                    <div class="min-w-0">
                                        <p id="reply-image-name" class="text-xs font-semibold text-brand-dark truncate">Belum ada gambar dipilih</p>
                                        <p class="text-[11px] text-brand-muted">Format PNG/JPG, maksimal 5 MB</p>
                                    </div>
                                    <div class="flex items-center gap-2 shrink-0">
                                        <label for="reply-image" class="min-h-[38px] px-3.5 py-1.5 rounded-lg border border-brand-borderStrong bg-brand-surface hover:bg-brand-subtle text-xs font-semibold text-brand-dark inline-flex items-center">
                                            Pilih Gambar
                                        </label>
                                        <button type="button" id="remove-image-btn" class="hidden min-h-[38px] px-3 py-1.5 rounded-lg text-xs font-semibold text-red-700 hover:bg-red-50">
                                            Hapus
                                        </button>
                                        <input type="file" id="reply-image" name="attachment" accept="image/png,image/jpeg" class="sr-only">
                                    </div>
                                </div>
                            </div>

                            <p id="reply-feedback" class="hidden p-3 rounded-xl bg-brand-successBg text-brand-successText text-xs font-semibold" role="status" aria-live="polite"></p>

                            <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-end gap-2.5 pt-2">
                                <button
                                    type="button"
                                    id="save-draft-btn"
                                    class="min-h-[44px] px-4 py-2.5 rounded-xl border border-brand-borderStrong bg-brand-surface hover:bg-brand-subtle text-brand-dark text-xs sm:text-sm font-semibold transition-colors"
                                >
                                    Simpan Draf
                                </button>
                                <button
                                    type="submit"
                                    class="min-h-[44px] px-5 py-2.5 rounded-xl bg-brand-dark hover:bg-brand-darkHover text-white text-xs sm:text-sm font-semibold inline-flex items-center justify-center gap-2 transition-colors"
                                >
                                    <span>Kirim Jawaban Solusi ke Pengguna</span>
                                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <line x1="5" y1="12" x2="19" y2="12"></line>
                                        <polyline points="12 5 19 12 12 19"></polyline>
                                    </svg>
                                </button>
                            </div>
                        </form>
                    @else
                        <div class="py-12 text-center">
                            <p class="text-sm font-bold text-brand-dark">Tidak ada tiket yang dipilih</p>
                            <p class="mt-1 text-xs text-brand-secondary">Pilih salah satu tiket dari antrean di sebelah kiri untuk mulai membalas.</p>
                        </div>
                    @endif
                </section>
            </div>
        </main>
    </div>

    <script>
        (function () {
            const sidebar = document.getElementById('relawan-sidebar');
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
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && !backdrop.classList.contains('hidden')) {
                    setSidebar(false);
                    openBtn.focus();
                }
            });

            const templates = {
                memori: 'Halo! Pada HP Android, foto yang dihapus dari galeri masih tersimpan di folder Sampah (Trash) selama 30 hari.\n\nIkuti 4 langkah mudah berikut:\n1. Buka aplikasi Galeri Foto di HP Anda.\n2. Ketuk ikon Menu (garis tiga) di pojok kanan bawah layar.\n3. Pilih menu Sampah (Trash).\n4. Ketuk Kosongkan lalu konfirmasi penghapusan permanen.\n\nSetelah folder sampah dikosongkan, ruang penyimpanan HP akan langsung bertambah. Semoga membantu!',
                pdf: 'Halo! Untuk mengubah dokumen Word ke PDF tanpa aplikasi tambahan:\n\n1. Buka dokumen Word Anda.\n2. Klik menu File lalu pilih Export atau Save As.\n3. Pada pilihan format, pilih PDF (*.pdf).\n4. Klik Save dan periksa hasilnya.',
                email: 'Halo! Batas lampiran email umumnya adalah 25 MB. Untuk file 32 MB:\n\n1. Unggah file PDF Anda ke Google Drive.\n2. Klik kanan file tersebut lalu pilih Bagikan (Share) dan atur akses tautan.\n3. Salin tautan dan tempelkan di isi pesan email Anda.'
            };

            const replyTextarea = document.getElementById('reply-textarea');
            const replyFeedback = document.getElementById('reply-feedback');
            const errReply = document.getElementById('err-reply');
            const selectedCode = @json($selectedTicket?->ticket_number ?? 'default');

            if (replyTextarea) {
                try {
                    const savedDraft = window.sessionStorage.getItem('draft_' + selectedCode);
                    if (savedDraft && !replyTextarea.value.trim()) {
                        replyTextarea.value = savedDraft;
                    }
                } catch (e) {}

                document.getElementById('reply-template').addEventListener('change', function (e) {
                    const key = e.target.value;
                    if (key && templates[key]) {
                        replyTextarea.value = templates[key];
                        errReply.classList.add('hidden');
                    }
                });

                const replyImage = document.getElementById('reply-image');
                const replyImageName = document.getElementById('reply-image-name');
                const removeImageBtn = document.getElementById('remove-image-btn');
                replyImage.addEventListener('change', function () {
                    const file = replyImage.files && replyImage.files[0];
                    if (!file) return;
                    replyImageName.textContent = file.name;
                    removeImageBtn.classList.remove('hidden');
                });
                removeImageBtn.addEventListener('click', function () {
                    replyImage.value = '';
                    replyImageName.textContent = 'Belum ada gambar dipilih';
                    removeImageBtn.classList.add('hidden');
                });

                document.getElementById('save-draft-btn').addEventListener('click', function () {
                    try {
                        window.sessionStorage.setItem('draft_' + selectedCode, replyTextarea.value);
                    } catch (e) {}
                    replyFeedback.textContent = 'Draf jawaban untuk #' + selectedCode + ' berhasil disimpan.';
                    replyFeedback.classList.remove('hidden');
                });

                document.getElementById('reply-form').addEventListener('submit', function (event) {
                    if (!replyTextarea.value.trim() || replyTextarea.value.trim().length < 10) {
                        event.preventDefault();
                        errReply.classList.remove('hidden');
                        replyFeedback.classList.add('hidden');
                        replyTextarea.focus();
                    }
                });
            }
        })();
    </script>
</body>
</html>
