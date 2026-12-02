<?php

namespace Database\Seeders;

use App\Models\Portfolio;
use Illuminate\Database\Seeder;

class PortfolioSeeder extends Seeder
{
    public function run(): void
    {
        Portfolio::where('slug', 'corporate-digital-transformation')->delete();

        $portfolios = [
            [
                'title' => 'New Presensi',
                'slug' => 'new-presensi',
                'description' => 'Sistem presensi sekolah berbasis web dengan QR Code dan RFID, dashboard admin dan wali kelas, pengelolaan kehadiran, serta laporan. Dibangun dengan React, TypeScript, Vite, dan Tailwind CSS.',
                'url' => 'https://github.com/GrapickArsip/new-presensi',
                'is_featured' => true,
            ],
            [
                'title' => 'EduAttend Pro — Presensi Android',
                'slug' => 'presensi-apk',
                'description' => 'Aplikasi Android presensi sekolah offline-first dengan Jetpack Compose, pemindaian QR/barcode/RFID, beberapa peran pengguna, dashboard, dan ekspor laporan. Dibangun dengan Kotlin.',
                'url' => 'https://github.com/GrapickArsip/presensi-apk',
                'is_featured' => true,
            ],
            [
                'title' => 'Absensi Sekolah QR Code',
                'slug' => 'absensi-sekolah-qr-code',
                'description' => 'Sistem absensi sekolah berbasis web CodeIgniter 4 dengan QR Code dan RFID, notifikasi WhatsApp, portal cek kehadiran, manajemen data, dan laporan.',
                'url' => 'https://github.com/GrapickArsip/absensi-sekolah-qr-code',
                'is_featured' => true,
            ],
            [
                'title' => 'Company Profile CV Mekar Asih Sugar',
                'slug' => 'company-profil',
                'description' => 'Website company profile responsif untuk CV Mekar Asih Sugar yang menampilkan profil perusahaan, layanan, portofolio, dan informasi kontak.',
                'url' => 'https://github.com/GrapickArsip/company-profil',
                'is_featured' => true,
            ],
            [
                'title' => 'Website Pabrik Gula Merah Elang',
                'slug' => 'cvmekarasihsugar',
                'description' => 'Website profil dan katalog digital Pabrik Gula Merah Elang untuk memperkenalkan produk gula, kualitas, dan informasi perusahaan. Demo: cvmekarasihsugar.com.',
                'url' => 'https://github.com/GrapickArsip/Cvmekarasihsugar',
                'is_featured' => true,
            ],
            [
                'title' => 'AI Jobs Search',
                'slug' => 'ai-jobs-seacrh',
                'description' => 'Platform pencarian lowongan berbantuan AI dengan pencarian kerja, analisis resume, pembuat resume, dan fitur pendamping karier.',
                'url' => 'https://github.com/GrapickArsip/AI-Jobs-Seacrh',
                'is_featured' => true,
            ],
            [
                'title' => 'Grapick SIAKAD',
                'slug' => 'grapick-siakad',
                'description' => 'Sistem informasi akademik berbasis Laravel dan Livewire untuk mengelola mahasiswa, dosen, mata kuliah, KRS/KHS, jadwal, presensi, dan pembayaran.',
                'url' => 'https://github.com/GrapickArsip/grapick-siakad',
                'is_featured' => true,
            ],
            [
                'title' => 'Inventory Gudang',
                'slug' => 'invontory-gudang',
                'description' => 'Aplikasi inventaris gudang berbasis Laravel untuk mencatat stok masuk dan keluar, data produk dan pemasok, laporan, kontrol akses, serta log aktivitas.',
                'url' => 'https://github.com/GrapickArsip/invontory-gudang',
                'is_featured' => true,
            ],
            [
                'title' => 'WIN-D Pool & Cafe68',
                'slug' => 'win-d-billiard-cave68',
                'description' => 'Landing page WIN-D Pool & Cafe68 untuk menampilkan informasi venue dan tautan media sosial, dibuat dengan HTML, CSS, dan JavaScript.',
                'url' => 'https://github.com/GrapickArsip/win-d-billiard-cave68',
                'is_featured' => true,
            ],
        ];

        foreach ($portfolios as $portfolio) {
            Portfolio::updateOrCreate(['slug' => $portfolio['slug']], $portfolio);
        }
    }
}
