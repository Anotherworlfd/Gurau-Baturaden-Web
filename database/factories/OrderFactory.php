<?php

namespace Database\Factories;

use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class OrderFactory extends Factory
{
    public function definition(): array
    {
        $subtotal = fake()->randomElement([15000, 100000, 150000, 200000]);
        $adminFee = 1000;

        return [
            'order_code' => 'GR-'.now()->format('Ymd').'-'.fake()->unique()->numerify('###'),
            'booking_code' => null,
            'user_id' => User::factory(),
            'customer_name' => fake()->name(),
            'customer_phone' => '08'.fake()->numerify('##########'),
            'visit_date' => now()->addDays(5)->toDateString(),
            'notes' => null,
            'subtotal' => $subtotal,
            'admin_fee' => $adminFee,
            'total_amount' => $subtotal + $adminFee,
            'payment_scheme' => 'full',
            'paid_amount' => 0,
            'payment_method' => Order::METHOD_QRIS,
            'status' => Order::STATUS_MENUNGGU_PEMBAYARAN,
            'payment_deadline' => now()->addHours(2),
        ];
    }
}
