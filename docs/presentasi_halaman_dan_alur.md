# Dokumentasi Presentasi: 12 Halaman & Alur Penggunaan Website KlikSolusi

**KlikSolusi** adalah platform pusat literasi dan panduan teknologi digital berbahasa Indonesia yang dirancang untuk membantu masyarakat umum, pelajar, pekerja, hingga lansia menyelesaikan kendala digital sehari-hari secara mandiri dan gratis tanpa perlu mendaftar akun.

Seluruh antarmuka telah dibangun secara **responsif** (nyaman digunakan di layar HP maupun laptop/PC) serta memenuhi standar aksesibilitas (**WCAG AA**, navigasi keyboard, dan struktur semantik).

---

## Ringkasan 12 Halaman KlikSolusi

| No | Nama Halaman | Rute URL | File View (`resources/views/`) | Kelompok |
| --- | --- | --- | --- | --- |
| 1 | Beranda Utama | `/` | `welcome.blade.php` | Pengunjung |
| 2 | Hasil Pencarian | `/hasil-pencarian` | `hasil-pencarian.blade.php` | Pengunjung |
| 3 | Katalog Panduan | `/katalog` | `katalog.blade.php` | Pengunjung |
| 4 | Detail Panduan Visual | `/panduan/{slug?}` | `panduan-detail.blade.php` | Pengunjung |
| 5 | Konfirmasi Penilaian Panduan | `/konfirmasi-penilaian` | `konfirmasi-penilaian.blade.php` | Pengunjung |
| 6 | Tanya Relawan (Form Konsultasi) | `/tanya-relawan` | `tanya-relawan.blade.php` | Pengunjung |
| 7 | Tiket Berhasil Dibuat | `/tiket-berhasil` | `tiket-berhasil.blade.php` | Pengunjung |
| 8 | Cek Status & Balasan Relawan | `/tanya-relawan?tab=cek` | `tanya-relawan.blade.php` | Pengunjung |
| 9 | Tentang KlikSolusi | `/tentang` | `tentang.blade.php` | Pengunjung |
| 10 | Login Portal Pengelola | `/portal-login` | `portal-login.blade.php` | Internal |
| 11 | Dashboard Admin & Analitik | `/admin/dashboard` | `admin-dashboard.blade.php` | Internal |
| 12 | Panel Jawab Tiket (Relawan Digital) | `/relawan/tiket` | `relawan-panel.blade.php` | Internal |

---

## Penjelasan Tiap Halaman & Fungsinya

### 1. Beranda Utama (`/`)
- **File**: `resources/views/welcome.blade.php`
- **Fungsi Utama**: Pintu masuk utama pengunjung untuk langsung mengetikkan kendala teknologi atau memilih topik populer tanpa harus login.
- **Fitur Kunci**:
  - Kolom pencarian utama (`Cari Solusi`) yang langsung mengarahkan ke halaman `/hasil-pencarian`.
  - **Pencarian Cepat** (chip topik seperti *Ubah Dokumen ke PDF*, *Kirim File Email*, *Kelola Penyimpanan HP*).
  - **5 Kategori Permasalahan** (*Dokumen & Office*, *Perangkat & HP*, *Penyimpanan & Cloud*, *Komunikasi & Email*, *Layanan Publik Digital*) untuk memfilter panduan populer.
  - **6 Kartu Panduan Paling Sering Dicari** yang terhubung langsung ke detail panduan.
  - Banner ajakan konsultasi menuju `/tanya-relawan` dan menu hamburger responsif di HP.

### 2. Hasil Pencarian (`/hasil-pencarian`)
- **File**: `resources/views/hasil-pencarian.blade.php`
- **Fungsi Utama**: Membantu pengunjung menyaring daftar panduan yang paling sesuai dengan kata kunci dan tingkat kemampuannya.
- **Fitur Kunci**:
  - Menampilkan judul kata kunci yang dicari beserta jumlah panduan yang relevan.
  - **Filter Hasil** berdasarkan **Kategori** dan **Tingkat Kesulitan** (*Pemula* / *Menengah*), termasuk fitur pencarian ulang.
  - Di layar HP, panel filter diringkas menjadi tombol *toggle* **Filter Hasil** agar daftar hasil langsung terlihat tanpa harus menggulir terlalu jauh.
  - Dilengkapi *empty state* jika hasil tidak ditemukan dengan tombol reset dan tautan ke `/tanya-relawan`.

### 3. Katalog Panduan (`/katalog`)
- **File**: `resources/views/katalog.blade.php`
- **Fungsi Utama**: Menyajikan seluruh koleksi panduan digital KlikSolusi secara terstruktur bagi pengunjung yang ingin menjelajah tanpa kata kunci spesifik.
- **Fitur Kunci**:
  - Pencarian internal katalog, tab kategori dengan jumlah item (*Semua*, *Dokumen & Office*, *Perangkat & HP*, *Penyimpanan & Cloud*, *Komunikasi & Email*, *Layanan Publik Digital*), dan pengurutan (*Urutan Bawaan*, *Durasi Tercepat*, *Judul A-Z*).
  - Tab kategori dapat digeser horizontal dengan rapi di layar HP.
  - *Pagination* fungsional (`Prev`, nomor halaman, `Next`).

### 4. Detail Panduan Visual (`/panduan/{slug?}`)
- **File**: `resources/views/panduan-detail.blade.php`
- **Fungsi Utama**: Menyajikan instruksi penyelesaian masalah langkah demi langkah dengan bahasa sederhana, kotak tips, dan ilustrasi visual.
- **Fitur Kunci**:
  - Breadcrumb navigasi dan metadata (*Kategori*, *Estimasi Waktu*, *Tingkat Kesulitan*).
  - Daftar langkah bernomor (`01`–`04`) lengkap dengan kotak **Tips** berwarna kuning lembut dan pratinjau ilustrasi di sisi kanan (bertumpuk rapi di HP).
  - Form umpan balik interaktif (*Ya, Sangat Membantu* / *Belum Berhasil* + kolom saran) yang mengarahkan ke halaman Konfirmasi Penilaian.

### 5. Konfirmasi Penilaian Panduan (`/konfirmasi-penilaian`)
- **File**: `resources/views/konfirmasi-penilaian.blade.php`
- **Fungsi Utama**: Memberikan konfirmasi kepada pengunjung bahwa penilaiannya telah tercatat, sekaligus menjaga alur eksplorasi ke panduan lanjutan.
- **Fitur Kunci**:
  - Kartu konfirmasi hijau bahwa umpan balik telah tersimpan.
  - Rekomendasi **Panduan Terkait** (misalnya lanjutan dari konversi Word ke PDF menuju gabung PDF dan kompres ukuran PDF).
  - Tombol kembali ke `/katalog`.

### 6. Tanya Relawan — Form Konsultasi (`/tanya-relawan`)
- **File**: `resources/views/tanya-relawan.blade.php` (Tab *Ajukan Pertanyaan Baru*)
- **Fungsi Utama**: Saluran konsultasi gratis bagi warga yang belum menemukan solusi di katalog panduan.
- **Fitur Kunci**:
  - Formulir terstruktur: *Nama Panggilan*, *Kategori Masalah*, *Judul Kendala*, *Detail Masalah*, unggah *Screenshot Error* (maksimal 5 MB), dan *Kontak Notifikasi* opsional.
  - Validasi *inline* pada setiap kolom wajib.
  - Sidebar **Tips Agar Pertanyaan Cepat Dijawab** serta informasi **Jam Operasional Relawan** (`08.00 - 21.00 WIB`).

### 7. Tiket Berhasil Dibuat (`/tiket-berhasil`)
- **File**: `resources/views/tiket-berhasil.blade.php`
- **Fungsi Utama**: Memberikan kode tiket unik kepada pengunjung sebagai pengganti login akun untuk melacak jawaban relawan.
- **Fitur Kunci**:
  - Menampilkan kode tiket konsultasi (contoh: `KS-2026-849`) dan tombol **Salin Kode Tiket** ke *clipboard*.
  - Kotak peringatan agar pengunjung menyimpan kode tiket.
  - Tombol langsung menuju **Cek Status & Jawaban Tiket Sekarang** (`/tanya-relawan?tab=cek&kode=...`).

### 8. Cek Status & Balasan Relawan (`/tanya-relawan?tab=cek`)
- **File**: `resources/views/tanya-relawan.blade.php` (Tab *Cek Status Tiket*)
- **Fungsi Utama**: Memungkinkan pengunjung memantau status antrean dan membaca langkah solusi yang dikirimkan oleh relawan digital.
- **Fitur Kunci**:
  - Kolom pencarian kode tiket dengan state *loading*, hasil tiket, dan *empty state* jika kode tidak ditemukan.
  - Menampilkan ringkasan pertanyaan asli pengguna, badge status (*Menunggu Jawaban Relawan* / *Sudah Dijawab oleh Relawan* / *Selesai*), serta kartu balasan relawan berisi langkah bernomor dan ilustrasi tangkapan layar.
  - Tombol **Solusi Berhasil Membantu (Tandai Selesai)** dan **Tanya Lanjutan ke Relawan**.

### 9. Tentang KlikSolusi (`/tentang`)
- **File**: `resources/views/tentang.blade.php`
- **Fungsi Utama**: Menjelaskan visi literasi digital KlikSolusi, cara kerja platform, sasaran pengguna, dan menjawab pertanyaan umum.
- **Fitur Kunci**:
  - **6 Langkah Alur Penggunaan Platform KlikSolusi** dalam grid responsif.
  - **4 Target Pengguna Utama** (*Masyarakat Pemula Digital*, *Pelajar & Mahasiswa*, *Pekerja & Karyawan*, *Orang Dewasa & Lansia*).
  - **FAQ Interaktif** berbasis `<details>`/`<summary>` yang dapat dibuka-tutup via klik atau keyboard.
  - Tautan footer menuju `/portal-login`.

### 10. Login Portal Pengelola (`/portal-login`)
- **File**: `resources/views/portal-login.blade.php`
- **Fungsi Utama**: Pintu masuk khusus bagi administrator dan relawan digital terdaftar (terpisah dari halaman pengunjung umum).
- **Fitur Kunci**:
  - Header khusus portal dengan tautan kembali ke beranda pengunjung (`/`).
  - Form email dan kata sandi dengan validasi format, tombol tampilkan/sembunyikan kata sandi, opsi *Ingat sesi login*, serta bantuan *Lupa kata sandi?*.
  - Tautan pintasan pratinjau menuju `/admin/dashboard` dan `/relawan/tiket`.

### 11. Dashboard Admin & Analitik (`/admin/dashboard`)
- **File**: `resources/views/admin-dashboard.blade.php`
- **Fungsi Utama**: Memantau performa panduan, topik kendala yang paling banyak dicari, umpan balik pengguna, dan antrean tiket relawan.
- **Fitur Kunci**:
  - Sidebar navigasi yang otomatis berubah menjadi *drawer* di layar HP/tablet.
  - Kartu ringkasan metrik pratinjau, grafik batang **Topik Permasalahan Terbanyak** dengan filter periode (`7 Hari Terakhir` / `30 Hari Terakhir`), umpan balik terbaru, tabel daftar panduan dengan pencarian *live*, dan tombol **Unduh CSV**.

### 12. Panel Jawab Tiket — Relawan Digital (`/relawan/tiket`)
- **File**: `resources/views/relawan-panel.blade.php`
- **Fungsi Utama**: Ruang kerja relawan digital untuk membaca kendala warga, menyusun jawaban terstruktur, dan menandai tiket selesai.
- **Fitur Kunci**:
  - Daftar antrean tiket dengan tab status (*Menunggu*, *Diproses*, *Selesai*) dan pencarian kode/topik.
  - Editor jawaban relawan dilengkapi **Sisipkan Template...**, unggah/hapus gambar ilustrasi solusi, **Simpan Draf**, dan tombol **Kirim Jawaban Solusi ke Pengguna** yang langsung memperbarui status tiket ke *Selesai*.

---

## Alur Penggunaan Website KlikSolusi

### Diagram Alur Utama

```mermaid
flowchart TD
    A["1. Beranda Utama (/)"] -->|Cari kata kunci| B["2. Hasil Pencarian (/hasil-pencarian)"]
    A -->|Jelajahi semua| C["3. Katalog Panduan (/katalog)"]
    A -->|Klik panduan populer| D["4. Detail Panduan Visual (/panduan/slug)"]
    B -->|Baca Panduan| D
    C -->|Baca Panduan| D
    D -->|Beri Penilaian & Saran| E["5. Konfirmasi Penilaian (/konfirmasi-penilaian)"]
    E -->|Baca panduan terkait| D
    E -->|Kembali jelajah| C

    A -->|Belum ketemu / Butuh bantuan| F["6. Tanya Relawan (/tanya-relawan)"]
    B -->|Ajukan ke Relawan| F
    D -->|Masih Bingung| F
    F -->|Kirim Pertanyaan| G["7. Tiket Berhasil Dibuat (/tiket-berhasil)"]
    G -->|Cek Status & Jawaban| H["8. Cek Status & Balasan (/tanya-relawan?tab=cek)"]

    A -->|Pelajari platform| I["9. Tentang KlikSolusi (/tentang)"]
    I -->|Portal Admin & Relawan| J["10. Login Portal Pengelola (/portal-login)"]
    J -->|Admin| K["11. Dashboard Admin (/admin/dashboard)"]
    J -->|Relawan| L["12. Panel Jawab Tiket (/relawan/tiket)"]
    L -.->|Balasan dikirim| H
```

### Penjelasan 3 Skenario Alur Penggunaan

1. **Alur Pengunjung Mencari Solusi Mandiri**:
   Pengunjung membuka **Beranda (`/`)**, mengetik masalah di kolom pencarian (atau memilih kategori / pencarian cepat), menyaring hasil di **Hasil Pencarian (`/hasil-pencarian`)** atau **Katalog (`/katalog`)**, lalu mengikuti langkah bergambar di **Detail Panduan (`/panduan/{slug}`)**. Setelah selesai, pengunjung memberi penilaian dan melihat halaman **Konfirmasi Penilaian (`/konfirmasi-penilaian`)** beserta rekomendasi panduan terkait.

2. **Alur Pengunjung Konsultasi ke Relawan Digital (Tanpa Login)**:
   Jika solusi belum ditemukan, pengunjung masuk ke **Tanya Relawan (`/tanya-relawan`)**, mengisi formulir kendala dan melampirkan tangkapan layar error, lalu mendapatkan kode tiket unik di **Tiket Berhasil Dibuat (`/tiket-berhasil`)**. Pengunjung dapat menyalin kode tersebut dan memantau balasan relawan kapan saja melalui tab **Cek Status Tiket (`/tanya-relawan?tab=cek`)**, lalu menandai tiket selesai atau mengajukan pertanyaan lanjutan.

3. **Alur Pengelola & Relawan Digital**:
   Admin dan relawan masuk melalui **Login Portal Pengelola (`/portal-login`)**. Admin memantau topik terbanyak, umpan balik, dan performa panduan di **Dashboard Admin (`/admin/dashboard`)**, sedangkan relawan menangani antrean pertanyaan warga, menggunakan template solusi, dan mengirim jawaban di **Panel Jawab Tiket (`/relawan/tiket`)**.
