<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\TicketReply;
use App\Models\User;
use App\Models\VolunteerTicket;
use Illuminate\Database\Seeder;

class TicketSeeder extends Seeder
{
    public function run(): void
    {
        $volunteer = User::where('email', 'relawan@kliksolusi.id')->first();
        $catHp = Category::where('slug', 'perangkat-hp')->first();
        $catEmail = Category::where('slug', 'komunikasi-email')->first();
        $catCloud = Category::where('slug', 'penyimpanan-cloud')->first();
        $catPublik = Category::where('slug', 'layanan-publik-digital')->first();

        if (! $catHp) {
            return;
        }

        $ticket1 = VolunteerTicket::updateOrCreate(
            ['ticket_number' => 'KS-2026-849'],
            [
                'category_id' => $catHp->id,
                'assigned_to' => $volunteer?->id,
                'requester_name' => 'Pak Joko (Contoh)',
                'requester_contact' => null,
                'device_info' => 'Samsung Galaxy A14 (Android 13)',
                'title' => 'Memori HP Samsung Penuh Terus Padahal Galeri Foto Sudah Dihapus',
                'description' => 'Saya sudah hapus foto-foto di galeri dan video kiriman WhatsApp, tetapi ruang penyimpanan HP tetap penuh.',
                'status' => 'dijawab',
            ]
        );

        if ($ticket1->replies()->count() === 0) {
            TicketReply::create([
                'ticket_id' => $ticket1->id,
                'user_id' => $volunteer?->id,
                'sender_name' => $volunteer?->name ?? 'Relawan Digital',
                'sender_role_label' => 'Relawan Digital Android & Gadget',
                'message' => "Pada HP Samsung Android, foto yang dihapus dari galeri tidak langsung hilang seketika, melainkan dipindahkan ke folder Sampah (Trash / Recycle Bin) selama 30 hari. Ikuti 4 langkah berikut:\n1. Buka aplikasi Galeri Foto di HP Samsung Anda.\n2. Ketuk ikon Menu Garis Tiga (Menu) di pojok kanan bawah layar.\n3. Pilih menu bergambar tempat sampah bertuliskan Sampah (Trash).\n4. Ketuk tombol Kosongkan di pojok kanan atas, lalu konfirmasi penghapusan permanen.\n\nSetelah folder sampah dikosongkan, ruang penyimpanan HP akan langsung bertambah. Semoga membantu!",
                'attachment_caption' => "Ilustrasi Tangkapan Layar: Letak Menu 'Sampah' (Trash) pada Aplikasi Galeri",
            ]);
        }

        if ($catEmail) {
            VolunteerTicket::updateOrCreate(
                ['ticket_number' => 'KS-2026-848'],
                [
                    'category_id' => $catEmail->id,
                    'requester_name' => 'Pemohon Contoh B',
                    'device_info' => 'Laptop / Browser',
                    'title' => 'Cara Kirim File PDF 32 MB di Email',
                    'description' => 'Email selalu ditolak karena ukuran file terlalu besar melebihi batas 25 MB.',
                    'status' => 'menunggu',
                ]
            );
        }

        if ($catCloud) {
            VolunteerTicket::updateOrCreate(
                ['ticket_number' => 'KS-2026-847'],
                [
                    'category_id' => $catCloud->id,
                    'assigned_to' => $volunteer?->id,
                    'requester_name' => 'Pemohon Contoh C',
                    'device_info' => 'Android',
                    'title' => 'Google Drive Penuh Padahal Berkas Sudah Dihapus',
                    'description' => 'Sudah hapus file tetapi kuota penyimpanan masih terbaca penuh.',
                    'status' => 'diproses',
                ]
            );
        }

        if ($catPublik) {
            VolunteerTicket::updateOrCreate(
                ['ticket_number' => 'KS-2026-845'],
                [
                    'category_id' => $catPublik->id,
                    'assigned_to' => $volunteer?->id,
                    'requester_name' => 'Pemohon Contoh D',
                    'device_info' => 'HP Android',
                    'title' => 'Kendala Verifikasi Wajah di Aplikasi M-Paspor',
                    'description' => 'Kamera gagal memindai wajah saat pendaftaran antrean.',
                    'status' => 'selesai',
                    'resolved_at' => now()->subHours(2),
                ]
            );
        }
    }
}
