<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'slug' => 'tiket-masuk',
                'category' => Product::CATEGORY_TIKET,
                'name' => 'Tiket Masuk',
                'price' => 5000,
                'unit_label' => 'orang',
                'capacity' => null,
                'rating' => 4.9,
                'short_description' => 'Akses area wisata alam Gurau Baturraden beserta wahana perahu dan area rekreasi.',
                'description' => 'Nikmati pengalaman berwisata di Gurau Baturraden dengan tiket masuk yang memberikan akses untuk menikmati keindahan alam dan suasana wisata yang asri.',
                'includes' => [
                    ['icon' => 'ticket', 'label' => 'Area wisata'],
                    ['icon' => 'boat', 'label' => 'Free Perahu'],
                    ['icon' => 'trees', 'label' => 'Area rekreasi'],
                ],
                'image_path' => 'images/gurau/hero-gurau.png',
                'is_popular' => false,
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'slug' => 'paket-camping',
                'category' => Product::CATEGORY_PAKET_WISATA,
                'name' => 'Paket Camping',
                'price' => 200000,
                'unit_label' => 'pax',
                'capacity' => null,
                'rating' => 4.9,
                'short_description' => 'Camping nyaman di tengah alam sejuk Baturraden lengkap dengan alat grill.',
                'description' => 'Rasakan pengalaman camping di tengah suasana alam Gurau Baturraden. Luangkan waktu untuk bersantai, menikmati lingkungan yang asri, dan berbagi momen bersama.',
                'includes' => [
                    ['icon' => 'trees', 'label' => 'Tiket masuk'],
                    ['icon' => 'tent', 'label' => 'Alat grill'],
                    ['icon' => 'handshake', 'label' => 'Kebersamaan'],
                ],
                'image_path' => 'images/gurau/paket-camping.png',
                'is_popular' => true,
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'slug' => 'paket-outbound',
                'category' => Product::CATEGORY_PAKET_WISATA,
                'name' => 'Paket Outbound',
                'price' => 150000,
                'unit_label' => 'pax',
                'capacity' => null,
                'rating' => 4.8,
                'short_description' => 'Aktivitas kelompok seru dipandu coach profesional dengan fasilitas sound system.',
                'description' => 'Bangun kekompakan melalui aktivitas kelompok di Gurau Baturraden. Nikmati momen kebersamaan dengan suasana alam yang asri sebagai latar pengalaman outbound Anda.',
                'includes' => [
                    ['icon' => 'users', 'label' => 'Free Sound'],
                    ['icon' => 'handshake', 'label' => 'Coach'],
                    ['icon' => 'trees', 'label' => 'Area wisata'],
                ],
                'image_path' => 'images/gurau/paket-outbound.png',
                'is_popular' => true,
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'slug' => 'paket-event',
                'category' => Product::CATEGORY_PAKET_WISATA,
                'name' => 'Event atau Makrab',
                'price' => 100000,
                'unit_label' => 'pax',
                'capacity' => null,
                'rating' => 4.8,
                'short_description' => 'Malam keakraban dan acara komunitas dengan peralatan event dan area wisata.',
                'description' => 'Ciptakan momen akrab bersama komunitas atau kelompok Anda di Gurau Baturraden. Suasana wisata yang asri menjadi latar untuk berkumpul, berbagi cerita, dan mempererat kebersamaan.',
                'includes' => [
                    ['icon' => 'users', 'label' => 'Tiket Masuk'],
                    ['icon' => 'handshake', 'label' => 'Peralatan event'],
                    ['icon' => 'trees', 'label' => 'Area wisata'],
                ],
                'image_path' => 'images/gurau/paket-event.png',
                'is_popular' => true,
                'is_active' => true,
                'sort_order' => 4,
            ],
            [
                'slug' => 'gazebo-kecil',
                'category' => Product::CATEGORY_SEWA_TEMPAT,
                'name' => 'Gazebo Kecil',
                'price' => 100000,
                'unit_label' => 'pax',
                'capacity' => '20 Orang',
                'rating' => 4.9,
                'short_description' => 'Cocok untuk keluarga kecil, arisan santai, tikar & colokan listrik tersedia',
                'description' => 'Sewa Gazebo Kecil berkapasitas hingga 20 orang di area teduh Gurau Baturraden. Dilengkapi tikar duduk nyaman dan akses colokan listrik untuk bersantai bersama keluarga atau arisan.',
                'includes' => [
                    ['icon' => 'users', 'label' => 'Kapasitas 20 org'],
                    ['icon' => 'trees', 'label' => 'Tikar & Listrik'],
                    ['icon' => 'ticket', 'label' => 'Area Teduh'],
                ],
                'image_path' => 'images/gurau/gazebo-kecil.png',
                'is_popular' => true,
                'is_active' => true,
                'sort_order' => 5,
            ],
            [
                'slug' => 'gazebo-sedang',
                'category' => Product::CATEGORY_SEWA_TEMPAT,
                'name' => 'Gazebo Sedang',
                'price' => 150000,
                'unit_label' => 'pax',
                'capacity' => '30 Orang',
                'rating' => 4.8,
                'short_description' => 'Gathering komunitas sedang, sound speaker portable, akses dekat cafe',
                'description' => 'Sewa Gazebo Sedang berkapasitas hingga 30 orang, ideal untuk gathering komunitas atau keluarga besar. Dilengkapi speaker portable dan lokasi strategis dekat area cafe.',
                'includes' => [
                    ['icon' => 'users', 'label' => 'Kapasitas 30 org'],
                    ['icon' => 'handshake', 'label' => 'Speaker Portable'],
                    ['icon' => 'trees', 'label' => 'Dekat Cafe'],
                ],
                'image_path' => 'images/gurau/gazebo-sedang.png',
                'is_popular' => false,
                'is_active' => true,
                'sort_order' => 6,
            ],
            [
                'slug' => 'gazebo-besar',
                'category' => Product::CATEGORY_SEWA_TEMPAT,
                'name' => 'Gazebo Besar',
                'price' => 250000,
                'unit_label' => 'pax',
                'capacity' => '60 Orang',
                'rating' => 4.9,
                'short_description' => 'Reuni akbar, gathering kantor, area luas, mic wireless & panggung mini',
                'description' => 'Sewa Gazebo Besar berkapasitas hingga 60 orang untuk reuni akbar atau gathering kantor. Tersedia area lapang, mikrofon wireless, dan panggung mini untuk rangkaian acara.',
                'includes' => [
                    ['icon' => 'users', 'label' => 'Kapasitas 60 org'],
                    ['icon' => 'handshake', 'label' => 'Mic Wireless'],
                    ['icon' => 'trees', 'label' => 'Panggung Mini'],
                ],
                'image_path' => 'images/gurau/gazebo-besar.png',
                'is_popular' => false,
                'is_active' => true,
                'sort_order' => 7,
            ],
            [
                'slug' => 'gazebo-utama',
                'category' => Product::CATEGORY_SEWA_TEMPAT,
                'name' => 'Gazebo Utama',
                'price' => 350000,
                'unit_label' => 'pax',
                'capacity' => '100 Orang',
                'rating' => 5.0,
                'short_description' => 'Acara akbar / komunitas besar, fasilitas lengkap sound system & panggung',
                'description' => 'Sewa Gazebo Utama berkapasitas hingga 100 orang untuk acara akbar dan komunitas besar. Fasilitas terlengkap dengan sound system penuh, panggung utama, dan pemandangan terbaik Gurau Baturraden.',
                'includes' => [
                    ['icon' => 'users', 'label' => 'Kapasitas 100 org'],
                    ['icon' => 'handshake', 'label' => 'Full Sound System'],
                    ['icon' => 'trees', 'label' => 'Panggung Utama'],
                ],
                'image_path' => 'images/gurau/gazebo-utama.png',
                'is_popular' => false,
                'is_active' => true,
                'sort_order' => 8,
            ],
        ];

        foreach ($products as $data) {
            Product::updateOrCreate(
                ['slug' => $data['slug']],
                $data
            );
        }
    }
}
