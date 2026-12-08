<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Dokumen & Office',
                'slug' => 'dokumen-office',
                'icon_name' => 'doc',
                'description' => 'Konversi PDF, kompres file Word, edit lembar kerja.',
                'sort_order' => 1,
            ],
            [
                'name' => 'Perangkat & HP',
                'slug' => 'perangkat-hp',
                'icon_name' => 'phone',
                'description' => 'Penyimpanan Android, setelan WiFi, pembaruan aplikasi.',
                'sort_order' => 2,
            ],
            [
                'name' => 'Penyimpanan & Cloud',
                'slug' => 'penyimpanan-cloud',
                'icon_name' => 'cloud',
                'description' => 'Google Drive, iCloud, kelola foto & backup data.',
                'sort_order' => 3,
            ],
            [
                'name' => 'Komunikasi & Email',
                'slug' => 'komunikasi-email',
                'icon_name' => 'mail',
                'description' => 'Kirim lampiran besar, WhatsApp backup, kontak.',
                'sort_order' => 4,
            ],
            [
                'name' => 'Layanan Publik Digital',
                'slug' => 'layanan-publik-digital',
                'icon_name' => 'building',
                'description' => 'Aplikasi M-Paspor, BPJS, pembayaran & tagihan.',
                'sort_order' => 5,
            ],
        ];

        foreach ($categories as $item) {
            Category::updateOrCreate(
                ['slug' => $item['slug']],
                array_merge($item, ['is_active' => true])
            );
        }
    }
}
