<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Panduan Baru - Admin Klik Solusi</title>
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
                            infoBg: '#EFF6FF',
                            infoText: '#1D4ED8',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Plus Jakarta Sans', system-ui, sans-serif; background-color: #F8F9FA; color: #1E1E2D; }
        a[href], button:not(:disabled), select:not(:disabled), label[for] { cursor: pointer; }
        :focus-visible { outline: 2px solid #1E1E2D; outline-offset: 2px; }
    </style>
</head>
<body class="min-h-screen flex bg-brand-canvas text-brand-text overflow-x-hidden">
    <div id="sidebar-backdrop" class="hidden fixed inset-0 z-40 bg-slate-900/40 lg:hidden" aria-hidden="true"></div>

    <!-- SIDEBAR -->
    <aside id="admin-sidebar" class="fixed inset-y-0 left-0 z-50 w-64 bg-brand-surface border-r border-brand-border flex flex-col justify-between transform -translate-x-full lg:translate-x-0 lg:static transition-transform" aria-label="Navigasi Admin">
        <div>
            <div class="h-16 sm:h-[72px] px-5 border-b border-brand-border flex items-center justify-between gap-2">
                <x-brand-logo size="sm" badge="Admin" badge-class="bg-brand-infoBg text-brand-infoText" />
                <button type="button" id="close-sidebar-btn" class="lg:hidden w-9 h-9 rounded-lg hover:bg-brand-subtle inline-flex items-center justify-center text-brand-secondary" aria-label="Tutup menu samping">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                </button>
            </div>
            <nav class="p-4 space-y-1">
                <p class="px-3 pb-2 text-[10px] font-bold uppercase tracking-wider text-brand-muted">Menu Utama</p>
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 min-h-[44px] px-3 rounded-xl text-brand-secondary hover:bg-brand-subtle hover:text-brand-dark text-xs sm:text-sm font-medium">Dashboard Analitik</a>
                <a href="{{ route('admin.panduan.create') }}" aria-current="page" class="flex items-center gap-3 min-h-[44px] px-3 rounded-xl bg-brand-subtle text-brand-dark text-xs sm:text-sm font-bold">Tambah Panduan</a>
                <a href="{{ route('katalog') }}" class="flex items-center gap-3 min-h-[44px] px-3 rounded-xl text-brand-secondary hover:bg-brand-subtle hover:text-brand-dark text-xs sm:text-sm font-medium">Lihat Katalog Pengguna</a>
                <a href="{{ route('relawan.tiket') }}" class="flex items-center gap-3 min-h-[44px] px-3 rounded-xl text-brand-secondary hover:bg-brand-subtle hover:text-brand-dark text-xs sm:text-sm font-medium">Tiket Relawan</a>
            </nav>
        </div>

        <div class="p-4 border-t border-brand-border flex items-center justify-between gap-2">
            <div class="min-w-0">
                <p class="text-xs font-bold text-brand-dark truncate">{{ auth()->user()?->name ?? 'Admin' }}</p>
                <p class="text-[11px] text-brand-muted truncate">{{ auth()->user()?->email }}</p>
            </div>
            <form method="POST" action="{{ route('portal-logout') }}">
                @csrf
                <button type="submit" class="w-9 h-9 rounded-lg hover:bg-brand-subtle text-brand-secondary hover:text-brand-dark inline-flex items-center justify-center" aria-label="Keluar">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg>
                </button>
            </form>
        </div>
    </aside>

    <!-- MAIN -->
    <div class="flex-1 min-w-0 flex flex-col">
        <header class="bg-brand-surface border-b border-brand-border sticky top-0 z-30">
            <div class="px-4 sm:px-6 lg:px-8 h-16 sm:h-[72px] flex items-center justify-between gap-3">
                <div class="flex items-center gap-3 min-w-0">
                    <button type="button" id="open-sidebar-btn" class="lg:hidden w-11 h-11 rounded-xl border border-brand-border bg-brand-surface text-brand-dark inline-flex items-center justify-center shrink-0" aria-label="Buka menu admin">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="3" y1="6" x2="21" y2="6"></line><line x1="3" y1="12" x2="21" y2="12"></line><line x1="3" y1="18" x2="21" y2="18"></line></svg>
                    </button>
                    <h1 class="text-sm sm:text-base font-extrabold text-brand-dark truncate">Tambah Panduan Digital Baru</h1>
                </div>
                <a href="{{ route('admin.dashboard') }}" class="min-h-[40px] px-3.5 py-2 rounded-xl border border-brand-borderStrong bg-brand-surface hover:bg-brand-subtle text-xs font-semibold text-brand-dark inline-flex items-center">
                    &larr; Kembali
                </a>
            </div>
        </header>

        <main class="flex-1 p-4 sm:p-6 lg:p-8">
            <form action="{{ route('admin.panduan.store') }}" method="POST" class="max-w-4xl space-y-6" novalidate>
                @csrf

                @if ($errors->any())
                    <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-xs text-red-700 space-y-1" role="alert">
                        <p class="font-bold">Periksa kembali isian formulir:</p>
                        <ul class="list-disc pl-4">
                            @foreach ($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <section class="bg-brand-surface rounded-2xl border border-brand-border p-5 sm:p-6 space-y-4">
                    <h2 class="text-sm sm:text-base font-bold text-brand-dark">Informasi Utama Panduan</h2>

                    <div>
                        <label for="title" class="block text-xs sm:text-sm font-bold text-brand-dark mb-1.5">Judul Panduan <span class="text-red-700">*</span></label>
                        <input type="text" id="title" name="title" value="{{ old('title') }}" required placeholder="Contoh: Cara Mengatur Privasi Status WhatsApp Agar Tidak Dilihat Semua Orang" class="w-full min-h-[44px] px-3.5 py-2.5 rounded-xl bg-brand-canvas border border-brand-border text-sm focus:border-brand-dark focus:bg-brand-surface focus:outline-none">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label for="category_id" class="block text-xs sm:text-sm font-bold text-brand-dark mb-1.5">Kategori <span class="text-red-700">*</span></label>
                            <select id="category_id" name="category_id" class="w-full min-h-[44px] px-3.5 py-2.5 rounded-xl bg-brand-canvas border border-brand-border text-sm focus:border-brand-dark focus:bg-brand-surface focus:outline-none">
                                @foreach ($categories as $cat)
                                    <option value="{{ $cat->id }}" @selected(old('category_id') == $cat->id)>{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="difficulty" class="block text-xs sm:text-sm font-bold text-brand-dark mb-1.5">Tingkat Kesulitan <span class="text-red-700">*</span></label>
                            <select id="difficulty" name="difficulty" class="w-full min-h-[44px] px-3.5 py-2.5 rounded-xl bg-brand-canvas border border-brand-border text-sm focus:border-brand-dark focus:bg-brand-surface focus:outline-none">
                                <option value="Pemula" @selected(old('difficulty') === 'Pemula')>Pemula</option>
                                <option value="Menengah" @selected(old('difficulty') === 'Menengah')>Menengah</option>
                            </select>
                        </div>

                        <div>
                            <label for="estimated_minutes" class="block text-xs sm:text-sm font-bold text-brand-dark mb-1.5">Estimasi (Menit) <span class="text-red-700">*</span></label>
                            <input type="number" id="estimated_minutes" name="estimated_minutes" min="1" max="60" value="{{ old('estimated_minutes', 4) }}" class="w-full min-h-[44px] px-3.5 py-2.5 rounded-xl bg-brand-canvas border border-brand-border text-sm focus:border-brand-dark focus:bg-brand-surface focus:outline-none">
                        </div>
                    </div>

                    <div>
                        <label for="problem_summary" class="block text-xs sm:text-sm font-bold text-brand-dark mb-1.5">Ringkasan Solusi <span class="text-red-700">*</span></label>
                        <textarea id="problem_summary" name="problem_summary" rows="3" required placeholder="Jelaskan secara singkat masalah yang diselesaikan oleh panduan ini..." class="w-full px-3.5 py-2.5 rounded-xl bg-brand-canvas border border-brand-border text-sm focus:border-brand-dark focus:bg-brand-surface focus:outline-none">{{ old('problem_summary') }}</textarea>
                    </div>

                    <label class="inline-flex items-center gap-2.5 text-xs sm:text-sm font-medium text-brand-dark min-h-[36px]">
                        <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', true)) class="w-4 h-4 rounded border-brand-borderStrong accent-brand-dark">
                        <span>Tampilkan di Beranda Utama (Panduan Paling Sering Dicari)</span>
                    </label>
                </section>

                <!-- DYNAMIC STEPS -->
                <section class="bg-brand-surface rounded-2xl border border-brand-border p-5 sm:p-6 space-y-4">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div>
                            <h2 class="text-sm sm:text-base font-bold text-brand-dark">Langkah-Langkah Panduan</h2>
                            <p class="text-xs text-brand-muted">Tambahkan langkah berurutan yang mudah diikuti pengguna awam.</p>
                        </div>
                        <button type="button" id="add-step-btn" class="min-h-[40px] px-4 py-2 rounded-xl border border-brand-borderStrong bg-brand-canvas hover:bg-brand-subtle text-xs font-bold text-brand-dark shrink-0">
                            + Tambah Langkah
                        </button>
                    </div>

                    <div id="steps-container" class="space-y-4">
                        <div class="step-item rounded-xl bg-brand-canvas border border-brand-border p-4 space-y-3">
                            <div class="flex items-center justify-between">
                                <span class="step-badge text-xs font-bold text-brand-dark">Langkah 1</span>
                                <button type="button" class="remove-step-btn hidden text-xs font-semibold text-red-700 hover:underline">Hapus</button>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                <div class="sm:col-span-2">
                                    <label class="block text-xs font-semibold text-brand-dark mb-1">Judul Langkah *</label>
                                    <input type="text" name="steps[0][step_title]" required placeholder="Contoh: Buka Setelan Privasi di WhatsApp" class="w-full min-h-[42px] px-3 py-2 rounded-lg bg-brand-surface border border-brand-border text-xs sm:text-sm">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-brand-dark mb-1">Ikon Ilustrasi</label>
                                    <select name="steps[0][icon_key]" class="w-full min-h-[42px] px-3 py-2 rounded-lg bg-brand-surface border border-brand-border text-xs sm:text-sm">
                                        <option value="doc">Dokumen</option>
                                        <option value="export">Menu / Proses</option>
                                        <option value="folder">Folder / Pilihan</option>
                                        <option value="download">Simpan / Selesai</option>
                                    </select>
                                </div>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-brand-dark mb-1">Instruksi Detail *</label>
                                <textarea name="steps[0][instruction]" rows="2" required placeholder="Tuliskan langkah yang harus dilakukan pengguna..." class="w-full px-3 py-2 rounded-lg bg-brand-surface border border-brand-border text-xs sm:text-sm"></textarea>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-xs font-semibold text-brand-dark mb-1">Kotak Tips (Opsional)</label>
                                    <input type="text" name="steps[0][tip_text]" placeholder="Tips: Pastikan aplikasi sudah diperbarui..." class="w-full min-h-[40px] px-3 py-2 rounded-lg bg-brand-surface border border-brand-border text-xs">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-brand-dark mb-1">Keterangan Ilustrasi (Opsional)</label>
                                    <input type="text" name="steps[0][illustration_caption]" placeholder="Ilustrasi: Menu Setelan > Privasi" class="w-full min-h-[40px] px-3 py-2 rounded-lg bg-brand-surface border border-brand-border text-xs">
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <div class="flex flex-col-reverse sm:flex-row justify-end gap-3">
                    <a href="{{ route('admin.dashboard') }}" class="min-h-[44px] px-5 py-2.5 rounded-xl border border-brand-borderStrong bg-brand-surface hover:bg-brand-subtle text-sm font-semibold text-brand-dark inline-flex items-center justify-center">
                        Batal
                    </a>
                    <button type="submit" class="min-h-[44px] px-6 py-2.5 rounded-xl bg-brand-dark hover:bg-brand-darkHover text-white text-sm font-semibold inline-flex items-center justify-center">
                        Simpan &amp; Publikasikan Panduan
                    </button>
                </div>
            </form>
        </main>
    </div>

    <script>
        (function () {
            const sidebar = document.getElementById('admin-sidebar');
            const backdrop = document.getElementById('sidebar-backdrop');
            document.getElementById('open-sidebar-btn').addEventListener('click', function () {
                sidebar.classList.remove('-translate-x-full');
                backdrop.classList.remove('hidden');
            });
            function closeSidebar() {
                sidebar.classList.add('-translate-x-full');
                backdrop.classList.add('hidden');
            }
            document.getElementById('close-sidebar-btn').addEventListener('click', closeSidebar);
            backdrop.addEventListener('click', closeSidebar);

            const container = document.getElementById('steps-container');
            const addBtn = document.getElementById('add-step-btn');

            function refreshIndexes() {
                const items = Array.from(container.querySelectorAll('.step-item'));
                items.forEach(function (item, idx) {
                    item.querySelector('.step-badge').textContent = 'Langkah ' + (idx + 1);
                    const removeBtn = item.querySelector('.remove-step-btn');
                    removeBtn.classList.toggle('hidden', items.length <= 1);
                    item.querySelectorAll('input, textarea, select').forEach(function (field) {
                        field.name = field.name.replace(/steps\[\d+\]/, 'steps[' + idx + ']');
                    });
                });
            }

            addBtn.addEventListener('click', function () {
                const first = container.querySelector('.step-item');
                const clone = first.cloneNode(true);
                clone.querySelectorAll('input, textarea').forEach(function (el) { el.value = ''; });
                clone.querySelector('.remove-step-btn').addEventListener('click', function () {
                    clone.remove();
                    refreshIndexes();
                });
                container.appendChild(clone);
                refreshIndexes();
            });
        })();
    </script>
</body>
</html>
