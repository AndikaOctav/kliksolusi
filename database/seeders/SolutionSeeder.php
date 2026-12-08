<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Solution;
use App\Models\SolutionStep;
use App\Models\User;
use Illuminate\Database\Seeder;

class SolutionSeeder extends Seeder
{
    public function run(): void
    {
        $author = User::where('email', 'admin@kliksolusi.id')->first();
        $categories = Category::pluck('id', 'slug');

        $solutions = [
            [
                'category_slug' => 'dokumen-office',
                'title' => 'Cara Mengubah Dokumen Word Menjadi PDF Tanpa Aplikasi Tambahan',
                'slug' => 'ubah-dokumen-word-ke-pdf',
                'problem_summary' => 'Buka berkas di aplikasi pengolah kata, klik Simpan Sebagai atau Ekspor, lalu pilih format PDF untuk mengunci tata letak dokumen secara permanen.',
                'difficulty' => 'Pemula',
                'estimated_minutes' => 3,
                'view_count' => 642,
                'helpful_count' => 48,
                'unhelpful_count' => 2,
                'is_featured' => true,
                'steps' => [
                    ['Buka File Word di Laptop atau Aplikasi HP Anda', 'Buka berkas dokumen Word (.docx) yang ingin Anda ubah. Pastikan seluruh isi tulisan, gambar, tabel, dan tanda tangan digital sudah rapi dan tidak ada halaman kosong.', 'Tips: Tekan tombol Save (Ctrl + S) sebelum ekspor agar revisi terakhir tidak hilang.', 'Ilustrasi: Menu File > Dokumen Word', 'doc'],
                    ["Pilih Menu File, lalu Klik 'Save As' atau 'Export'", 'Di pojok kiri atas aplikasi Word, klik tab File. Dari menu samping yang muncul, pilih opsi Export (Ekspor) atau Save As (Simpan Sebagai) sesuai versi aplikasi Word Anda.', "Tips: Memilih opsi 'Export' menghasilkan file PDF berukuran lebih ringkas dan tajam.", 'Ilustrasi: Menu File > Export / Create PDF', 'export'],
                    ["Pilih Format 'PDF (*.pdf)' & Tentukan Lokasi Penyimpanan", "Pada kotak dialog penyimpanan, cari dropdown 'Save as type' lalu ubah pilihannya menjadi 'PDF (*.pdf)'. Pilih folder yang mudah diingat (misalnya Desktop atau Downloads).", 'Tips: Jangan gunakan simbol khusus (#, %, &) pada nama file agar sistem tidak menolak dokumen.', 'Ilustrasi: Dialog Pemilihan Ekstensi PDF', 'folder'],
                    ["Klik Tombol 'Publish' / 'Save' dan Periksa Hasil PDF Baru", "Klik tombol 'Publish' atau 'Save'. Aplikasi akan memproses konversi selama beberapa detik dan membuka file PDF baru secara otomatis di pembaca dokumen Anda.", 'Tips: Gulir seluruh halaman PDF baru untuk memastikan format huruf dan margin tidak bergeser.', 'Ilustrasi: Dokumen PDF Sukses Terbuka', 'download'],
                ],
            ],
            [
                'category_slug' => 'perangkat-hp',
                'title' => 'Mengatasi Memori HP Penuh Terus Padahal Galeri Foto Sudah Bersih',
                'slug' => 'mengatasi-memori-hp-penuh',
                'problem_summary' => 'Bersihkan tumpukan cache aplikasi, folder Sampah di galeri, dan berkas unduhan tersembunyi di Android tanpa menghapus foto penting Anda.',
                'difficulty' => 'Pemula',
                'estimated_minutes' => 4,
                'view_count' => 581,
                'helpful_count' => 41,
                'unhelpful_count' => 3,
                'is_featured' => true,
                'steps' => [
                    ['Periksa Rincian Penyimpanan di Pengaturan HP', 'Buka Pengaturan (Settings) lalu pilih menu Penyimpanan (Storage). Lihat bagian mana yang paling banyak memakan ruang, biasanya berasal dari Aplikasi atau Berkas Lainnya.', 'Tips: Jangan langsung menghapus aplikasi penting; cek dulu ukuran cache-nya.', 'Ilustrasi: Menu Pengaturan > Penyimpanan', 'doc'],
                    ['Bersihkan Cache Aplikasi Media Sosial & Browser', 'Buka Daftar Aplikasi, pilih aplikasi yang ukurannya besar seperti WhatsApp, TikTok, atau Chrome, lalu tekan menu Penyimpanan dan pilih Hapus Cache (Clear Cache).', 'Tips: Pilih "Hapus Cache", bukan "Hapus Data", agar akun dan chat tidak ikut terhapus.', 'Ilustrasi: Info Aplikasi > Hapus Cache', 'export'],
                    ['Cek Folder Sampah (Trash) di Galeri & File Manager', 'Foto atau video yang baru dihapus sering kali masih tersimpan di folder Sampah selama 30 hari. Buka Galeri > Sampah lalu kosongkan secara permanen.', 'Tips: Pastikan tidak ada foto penting di folder Sampah sebelum mengosongkannya.', 'Ilustrasi: Galeri > Folder Sampah', 'folder'],
                    ['Hapus Berkas Unduhan Lama di Folder Downloads', 'Buka aplikasi File Saya / Files, masuk ke folder Downloads, lalu hapus dokumen PDF atau installer lama yang sudah tidak dibutuhkan.', 'Tips: Lakukan pengecekan folder Downloads sebulan sekali agar memori tetap lega.', 'Ilustrasi: File Manager > Folder Downloads', 'download'],
                ],
            ],
            [
                'category_slug' => 'komunikasi-email',
                'title' => 'Langkah Aman Mengirim Berkas Lebih dari 25 MB Melalui Email',
                'slug' => 'kirim-berkas-email-besar',
                'problem_summary' => 'Unggah berkas berukuran besar ke Google Drive lalu sisipkan tautan aksesnya di email agar tetap terkirim tanpa ditolak batas lampiran.',
                'difficulty' => 'Pemula',
                'estimated_minutes' => 3,
                'view_count' => 429,
                'helpful_count' => 35,
                'unhelpful_count' => 1,
                'is_featured' => true,
                'steps' => [
                    ['Siapkan Berkas & Buka Google Drive', 'Buka drive.google.com di browser laptop atau aplikasi Google Drive di HP Anda menggunakan akun Google yang sama dengan Gmail.', 'Tips: Pastikan koneksi internet stabil saat mengunggah file berukuran besar.', 'Ilustrasi: Halaman Utama Google Drive', 'folder'],
                    ['Unggah Berkas ke Google Drive', 'Tekan tombol "+ Baru" (New) lalu pilih "Upload file". Pilih berkas PDF, video, atau arsip ZIP yang melebihi 25 MB dan tunggu hingga proses unggah selesai.', 'Tips: Beri nama file yang jelas sebelum diunggah agar penerima mudah mengenalinya.', 'Ilustrasi: Proses Upload File ke Drive', 'download'],
                    ['Salin Tautan dan Atur Izin Akses', 'Klik kanan file tersebut lalu pilih "Bagikan" (Share). Ubah akses umum menjadi "Siapa saja yang memiliki link" dengan peran "Pelihat" (Viewer), lalu klik Salin Link.', 'Tips: Gunakan peran "Pelihat" agar file asli Anda tidak dapat diubah oleh penerima.', 'Ilustrasi: Pengaturan Izin Link', 'export'],
                    ['Tempelkan Tautan ke Isi Pesan Email', 'Buka email tujuan Anda, tulis pengantar singkat, lalu tempelkan (Paste) tautan Google Drive tadi sebelum menekan Kirim.', 'Tips: Periksa kembali alamat email penerima sebelum mengirim.', 'Ilustrasi: Tautan Drive di Email', 'doc'],
                ],
            ],
            [
                'category_slug' => 'penyimpanan-cloud',
                'title' => 'Cara Membuat Kuesioner & Formulir Pendaftaran di Google Forms',
                'slug' => 'membuat-kuesioner-google-forms',
                'problem_summary' => 'Susun pertanyaan formulir daring, atur tautan bagikan, dan unduh rekap jawaban peserta langsung ke format Excel / Google Sheets.',
                'difficulty' => 'Pemula',
                'estimated_minutes' => 5,
                'view_count' => 312,
                'helpful_count' => 29,
                'unhelpful_count' => 2,
                'is_featured' => true,
                'steps' => [
                    ['Buka Google Forms dan Buat Formulir Baru', 'Kunjungi forms.google.com lalu pilih tanda "+" (Formulir Kosong). Tuliskan judul formulir dan deskripsi singkat tujuan pendaftaran.', 'Tips: Gunakan judul yang spesifik agar pengisi langsung paham.', 'Ilustrasi: Formulir Kosong Google Forms', 'doc'],
                    ['Tambahkan Pertanyaan Sesuai Kebutuhan', 'Ketik pertanyaan pertama (misal: Nama Lengkap), pilih jenis jawaban seperti "Jawaban Singkat" atau "Pilihan Ganda", lalu aktifkan tombol "Wajib diisi" jika perlu.', 'Tips: Gunakan tombol "+" di sisi kanan untuk menambah pertanyaan baru.', 'Ilustrasi: Pilihan Jenis Pertanyaan', 'export'],
                    ['Bagikan Tautan Formulir ke Peserta', 'Klik tombol "Kirim" di kanan atas, pilih ikon rantai (Link), centang "Perpendek URL", lalu salin tautan untuk dibagikan ke WhatsApp atau email.', 'Tips: Uji isi formulir sendiri sekali sebelum dibagikan ke banyak orang.', 'Ilustrasi: Salin Tautan Pendek Formulir', 'folder'],
                    ['Lihat dan Unduh Rekap Jawaban', 'Buka tab "Jawaban" (Responses) di formulir Anda untuk melihat ringkasan, lalu klik ikon Google Sheets hijau untuk menyimpan tabel jawaban.', 'Tips: Jawaban baru akan otomatis masuk ke tabel Sheets secara real-time.', 'Ilustrasi: Rekap Jawaban di Sheets', 'download'],
                ],
            ],
            [
                'category_slug' => 'komunikasi-email',
                'title' => 'Mencadangkan & Memulihkan Chat WhatsApp ke Akun Google Drive',
                'slug' => 'cadangkan-chat-whatsapp-google-drive',
                'problem_summary' => 'Amankan riwayat percakapan dan foto penting WhatsApp ke akun Google Drive sebelum mengganti ponsel baru agar data tidak hilang.',
                'difficulty' => 'Pemula',
                'estimated_minutes' => 4,
                'view_count' => 287,
                'helpful_count' => 26,
                'unhelpful_count' => 1,
                'is_featured' => true,
                'steps' => [
                    ['Buka Setelan Chat di Aplikasi WhatsApp', 'Ketuk ikon titik tiga di pojok kanan atas WhatsApp, pilih Setelan (Settings), lalu masuk ke menu Chat > Cadangan Chat.', 'Tips: Gunakan jaringan WiFi agar kuota seluler tidak terkuras saat mencadangkan.', 'Ilustrasi: Setelan > Chat > Cadangan Chat', 'doc'],
                    ['Pilih Akun Google Tujuan Cadangan', 'Pada bagian "Akun Google", pilih alamat Gmail aktif yang juga akan Anda pakai di HP baru nantinya.', 'Tips: Catat alamat Gmail dan pastikan Anda ingat kata sandinya.', 'Ilustrasi: Pemilihan Akun Google', 'folder'],
                    ['Tekan Tombol Cadangkan Sekarang', 'Tekan tombol hijau "CADANGKAN" dan tunggu hingga proses unggah chat ke Google Drive mencapai 100%.', 'Tips: Nonaktifkan "Sertakan Video" jika ruang Google Drive Anda hampir penuh.', 'Ilustrasi: Proses Cadangan WhatsApp', 'export'],
                    ['Pulihkan Chat Saat Login di HP Baru', 'Pasang WhatsApp di HP baru, verifikasi nomor yang sama, lalu tekan "PULIHKAN" ketika muncul deteksi cadangan dari Google Drive.', 'Tips: Pastikan akun Google yang sama sudah masuk di HP baru terlebih dahulu.', 'Ilustrasi: Layar Pemulihan Cadangan', 'download'],
                ],
            ],
            [
                'category_slug' => 'layanan-publik-digital',
                'title' => 'Panduan Mengakses Layanan Antrean Paspor via Aplikasi M-Paspor',
                'slug' => 'antrean-paspor-m-paspor',
                'problem_summary' => 'Tahapan daftar akun M-Paspor, pilih kantor imigrasi terdekat, unggah dokumen persyaratan, hingga pembayaran kode billing resmi.',
                'difficulty' => 'Menengah',
                'estimated_minutes' => 6,
                'view_count' => 245,
                'helpful_count' => 22,
                'unhelpful_count' => 2,
                'is_featured' => true,
                'steps' => [
                    ['Unduh & Daftar Akun di Aplikasi M-Paspor', 'Pasang aplikasi resmi M-Paspor dari Play Store atau App Store, lalu lakukan pendaftaran akun dengan email aktif dan data diri sesuai KTP.', 'Tips: Gunakan email pribadi yang aktif karena bukti antrean dikirim ke sana.', 'Ilustrasi: Layar Registrasi M-Paspor', 'doc'],
                    ['Pilih Pengajuan Permohonan & Lokasi Kantor', 'Masuk ke aplikasi, pilih Pengajuan Permohonan, lalu tentukan kantor imigrasi dan tanggal kedatangan yang masih tersedia kuotanya.', 'Tips: Cek kuota antrean di pagi hari agar pilihan tanggal lebih banyak.', 'Ilustrasi: Pemilihan Kantor Imigrasi', 'folder'],
                    ['Unggah Foto Dokumen Persyaratan', 'Foto KTP, Kartu Keluarga, dan Akta Kelahiran/Ijazah dengan pencahayaan terang dan tidak terpotong sesuai panduan di layar.', 'Tips: Pastikan seluruh teks pada KTP terbaca tajam tanpa pantulan lampu.', 'Ilustrasi: Unggah Dokumen Persyaratan', 'export'],
                    ['Selesaikan Pembayaran Sebelum Batas Waktu', 'Salin kode billing PNBP yang muncul lalu bayar melalui mobile banking atau ATM sebelum batas waktu kedaluwarsa, lalu simpan surat pengantar PDF.', 'Tips: Bawa dokumen asli saat datang ke kantor imigrasi sesuai jadwal.', 'Ilustrasi: Kode Billing & Bukti Antrean', 'download'],
                ],
            ],
            [
                'category_slug' => 'dokumen-office',
                'title' => 'Menggabungkan Beberapa File PDF Menjadi Satu Dokumen Rapi',
                'slug' => 'gabung-file-pdf',
                'problem_summary' => 'Gunakan fitur merge PDF langsung di browser untuk menyusun urutan berkas dari halaman sampul hingga lampiran menjadi satu file.',
                'difficulty' => 'Pemula',
                'estimated_minutes' => 4,
                'view_count' => 210,
                'helpful_count' => 19,
                'unhelpful_count' => 1,
                'is_featured' => false,
                'steps' => [
                    ['Kumpulkan Semua File PDF dalam Satu Folder', 'Pastikan seluruh dokumen (misalnya CV, KTP, dan ijazah dalam format PDF) sudah berada di satu folder agar mudah dipilih.', 'Tips: Beri nomor awalan (01_, 02_) pada nama file agar urutannya jelas.', 'Ilustrasi: Folder Berkas Persyaratan', 'folder'],
                    ['Buka Layanan Penggabung PDF di Browser', 'Buka layanan merge PDF terpercaya melalui browser laptop atau HP, lalu pilih tombol "Pilih File PDF".', 'Tips: Hindari mengunggah dokumen sangat rahasia ke situs yang tidak jelas keamanannya.', 'Ilustrasi: Halaman Pilih File Merge PDF', 'doc'],
                    ['Atur Urutan Halaman Dokumen', 'Geser posisi kotak file hingga urutannya sesuai dengan syarat pendaftaran yang diminta.', 'Tips: Periksa kembali halaman pertama hingga terakhir sebelum menggabungkan.', 'Ilustrasi: Pengurutan Berkas PDF', 'export'],
                    ['Gabungkan dan Unduh File Hasilnya', 'Tekan tombol "Gabungkan PDF" lalu klik "Unduh" dan simpan file gabungan dengan nama yang mudah dikenali.', 'Tips: Buka file hasil unduhan untuk memastikan semua halaman lengkap.', 'Ilustrasi: Unduh PDF Gabungan', 'download'],
                ],
            ],
            [
                'category_slug' => 'dokumen-office',
                'title' => 'Memperkecil (Kompres) Ukuran File PDF Agar Lolos Syarat Lamaran Kerja',
                'slug' => 'kompres-ukuran-pdf',
                'problem_summary' => 'Solusi praktis mereduksi ukuran file PDF yang melampaui 500 KB atau 1 MB tanpa membuat teks buram atau sulit dibaca.',
                'difficulty' => 'Pemula',
                'estimated_minutes' => 3,
                'view_count' => 198,
                'helpful_count' => 18,
                'unhelpful_count' => 1,
                'is_featured' => false,
                'steps' => [
                    ['Cek Ukuran File PDF Saat Ini', 'Klik kanan pada file PDF lalu pilih Properties (atau Info di HP) untuk melihat ukuran file dalam KB/MB.', 'Tips: Catat batas ukuran maksimal yang diminta portal tujuan (misal 500 KB).', 'Ilustrasi: Cek Ukuran File PDF', 'doc'],
                    ['Pilih Fitur Kompres PDF Tingkat Sedang', 'Buka alat kompres PDF di browser, unggah file Anda, lalu pilih tingkat kompresi "Recommended / Sedang" agar teks tetap tajam.', 'Tips: Hindari kompresi ekstrem jika di dalam PDF terdapat hasil scan tanda tangan.', 'Ilustrasi: Pilihan Tingkat Kompresi', 'export'],
                    ['Unduh dan Periksa Kualitas Teks', 'Setelah proses selesai, unduh file baru lalu perbesar tampilan (zoom 100%) untuk memastikan tulisan tetap jelas dibaca.', 'Tips: Simpan file hasil kompresi dengan akhiran "_kompres" agar file asli tidak tertimpa.', 'Ilustrasi: Pratinjau Hasil Kompres PDF', 'download'],
                ],
            ],
            [
                'category_slug' => 'penyimpanan-cloud',
                'title' => 'Menyimpan Dokumen Hasil Scan Kamera HP Menjadi File PDF',
                'slug' => 'scan-dokumen-kamera-hp-pdf',
                'problem_summary' => 'Manfaatkan fitur pemindai kamera bawaan Google Drive di HP Android untuk menghasilkan scan dokumen rapi berformat PDF otomatis.',
                'difficulty' => 'Menengah',
                'estimated_minutes' => 4,
                'view_count' => 176,
                'helpful_count' => 16,
                'unhelpful_count' => 1,
                'is_featured' => false,
                'steps' => [
                    ['Buka Aplikasi Google Drive di HP Android', 'Buka Google Drive lalu tekan tombol "+" (Tambah) atau ikon kamera bertuliskan "Pindai" (Scan) di pojok kanan bawah.', 'Tips: Letakkan kertas dokumen di atas meja yang kontras dan terang.', 'Ilustrasi: Tombol Pindai di Google Drive', 'folder'],
                    ['Ambil Foto Dokumen Secara Lurus', 'Arahkan kamera tegak lurus dari atas dokumen dan tekan tombol rana, lalu potong (crop) bagian tepi kertas jika perlu.', 'Tips: Gunakan tombol "+" jika ingin memindai beberapa halaman ke dalam satu PDF.', 'Ilustrasi: Pemotongan Tepi Dokumen', 'doc'],
                    ['Simpan Sebagai File PDF', 'Tekan "Simpan" (Save), tuliskan nama file, pastikan formatnya PDF, lalu tekan Simpan untuk mengunggah ke Drive.', 'Tips: Anda dapat langsung mengunduhnya ke memori HP setelah tersimpan di Drive.', 'Ilustrasi: Simpan Hasil Pindai PDF', 'download'],
                ],
            ],
        ];

        foreach ($solutions as $item) {
            $categoryId = $categories[$item['category_slug']] ?? null;
            if (! $categoryId) {
                continue;
            }

            $solution = Solution::updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'category_id' => $categoryId,
                    'author_id' => $author?->id,
                    'title' => $item['title'],
                    'problem_summary' => $item['problem_summary'],
                    'difficulty' => $item['difficulty'],
                    'estimated_minutes' => $item['estimated_minutes'],
                    'view_count' => $item['view_count'],
                    'helpful_count' => $item['helpful_count'],
                    'unhelpful_count' => $item['unhelpful_count'],
                    'is_featured' => $item['is_featured'],
                    'is_published' => true,
                    'published_at' => now(),
                ]
            );

            $solution->steps()->delete();
            foreach ($item['steps'] as $idx => $step) {
                SolutionStep::create([
                    'solution_id' => $solution->id,
                    'step_number' => $idx + 1,
                    'step_title' => $step[0],
                    'instruction' => $step[1],
                    'tip_text' => $step[2],
                    'illustration_caption' => $step[3],
                    'icon_key' => $step[4],
                ]);
            }
        }
    }
}
