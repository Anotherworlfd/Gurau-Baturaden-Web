<?php

namespace Database\Seeders;

use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(ProductSeeder::class);

        User::updateOrCreate(
            ['email' => 'admin@guraubaturraden.id'],
            [
                'name' => 'Ranger Ardiansyah',
                'phone' => '081122334455',
                'role' => 'admin',
                'password' => Hash::make('password123'),
                'email_verified_at' => now(),
            ]
        );

        $customer = User::updateOrCreate(
            ['email' => 'pengguna@example.com'],
            [
                'name' => 'Nama Pengguna',
                'phone' => '081234567890',
                'role' => 'customer',
                'password' => Hash::make('password123'),
                'email_verified_at' => now(),
            ]
        );

        if (Review::count() === 0) {
            Review::insert([
                [
                    'user_id' => $customer->id,
                    'reviewer_name' => 'Raka Pratama',
                    'rating' => 5,
                    'suasana_rating' => 5.0,
                    'kebersihan_rating' => 4.9,
                    'pelayanan_rating' => 5.0,
                    'comment' => 'Suasana sangat sejuk dan asri, cocok sekali untuk liburan keluarga akhir pekan. Anak-anak senang naik perahu gratis.',
                    'created_at' => now()->subDays(4),
                    'updated_at' => now()->subDays(4),
                ],
                [
                    'user_id' => $customer->id,
                    'reviewer_name' => 'Sarah Amalia',
                    'rating' => 5,
                    'suasana_rating' => 4.9,
                    'kebersihan_rating' => 4.8,
                    'pelayanan_rating' => 4.9,
                    'comment' => 'Paket campingnya lengkap, alat grill sudah disiapkan dan staf ramah membantu sejak check-in.',
                    'created_at' => now()->subDays(2),
                    'updated_at' => now()->subDays(2),
                ],
                [
                    'user_id' => $customer->id,
                    'reviewer_name' => 'Dina Kusuma',
                    'rating' => 5,
                    'suasana_rating' => 4.9,
                    'kebersihan_rating' => 4.7,
                    'pelayanan_rating' => 4.8,
                    'comment' => 'Gazebo luas, bersih, dan proses booking online sangat praktis.',
                    'created_at' => now()->subDay(),
                    'updated_at' => now()->subDay(),
                ],
            ]);
        }
    }
}
