<?php

namespace Database\Seeders;

use App\Models\{User, Category, Service, Testimonial, ManualPaymentAccount};
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create(['name' => 'Admin GRAPMEDIA', 'email' => 'admin@grapmedia.my.id', 'role' => 'admin', 'phone' => '628123456789']);
        User::factory()->create(['name' => 'Customer Demo', 'email' => 'customer@grapmedia.my.id', 'role' => 'customer', 'phone' => '628987654321']);

        $categories = collect([
            ['name' => 'Website', 'slug' => 'website', 'icon' => 'code'],
            ['name' => 'Arsitektur', 'slug' => 'arsitektur', 'icon' => 'building'],
            ['name' => 'Interior', 'slug' => 'interior', 'icon' => 'sofa'],
            ['name' => 'Branding', 'slug' => 'branding', 'icon' => 'pen-tool'],
        ])->map(fn ($category) => Category::create($category));

        $services = [
            ['category_id' => $categories[0]->id, 'name' => 'Website Company Profile', 'slug' => 'website-company-profile', 'short_description' => 'Website profesional untuk membangun kredibilitas perusahaan.', 'price' => 1500000, 'duration' => '7–14 hari', 'revision_count' => 2, 'features' => ['Desain responsif', 'SEO dasar', 'Kontak & form'], 'thumbnail' => 'images/services/website-company-profile.jpg', 'is_featured' => true],
            ['category_id' => $categories[0]->id, 'name' => 'Website E-Commerce', 'slug' => 'website-e-commerce', 'short_description' => 'Toko online lengkap untuk meningkatkan penjualan.', 'price' => 3500000, 'duration' => '14–30 hari', 'revision_count' => 3, 'features' => ['Katalog produk', 'Keranjang & checkout', 'Dashboard admin'], 'thumbnail' => 'images/services/website-e-commerce.jpg', 'is_featured' => true],
            ['category_id' => $categories[1]->id, 'name' => 'Jasa Arsitek dan Desain Rumah', 'slug' => 'jasa-arsitek-desain-rumah', 'short_description' => 'Konsep arsitektur rumah modern sesuai kebutuhan.', 'price' => 2000000, 'duration' => '14–21 hari', 'revision_count' => 3, 'features' => ['Gambar denah', 'Visual 3D', 'Rencana teknis'], 'thumbnail' => 'images/services/jasa-arsitek-desain-rumah.jpg', 'is_featured' => true],
            ['category_id' => $categories[2]->id, 'name' => 'Desain Interior', 'slug' => 'desain-interior', 'short_description' => 'Solusi interior fungsional, estetik, dan detail.', 'price' => 1500000, 'duration' => '10–20 hari', 'revision_count' => 3, 'features' => ['Moodboard', 'Visual 3D', 'Material & furnitur'], 'thumbnail' => 'images/services/desain-interior.jpg', 'is_featured' => true],
            ['category_id' => $categories[3]->id, 'name' => 'Graphic Design & Branding', 'slug' => 'graphic-design-branding', 'short_description' => 'Identitas visual konsisten untuk brand Anda.', 'price' => 250000, 'duration' => '3–7 hari', 'revision_count' => 3, 'features' => ['Logo', 'Brand guideline', 'Template sosial media'], 'thumbnail' => 'images/services/graphic-design-branding.jpg', 'is_featured' => true],
        ];
        foreach ($services as $service) {
            Service::create($service);
        }

        Testimonial::insert([
            ['customer_name' => 'Rizky Pratama', 'position' => 'Founder Startup', 'content' => 'Website kami jadi lebih profesional dan prosesnya sangat responsif.', 'rating' => 5, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['customer_name' => 'Nadia Putri', 'position' => 'Pemilik UMKM', 'content' => 'Hasil branding rapi, komunikatif, dan tepat waktu.', 'rating' => 5, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
        ]);
        $this->call(PortfolioSeeder::class);
        ManualPaymentAccount::create(['bank_name' => 'Bank Central Asia', 'account_name' => 'PT GRAPMEDIA DIGITAL', 'account_number' => '1234567890']);
    }
}
