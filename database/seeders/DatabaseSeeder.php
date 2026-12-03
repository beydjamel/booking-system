<?php

namespace Database\Seeders;

use App\Models\Availability;
use App\Models\Service;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            ['name' => 'Haircut', 'description' => 'Wash, cut and style', 'duration_minutes' => 45, 'price' => 1500],
            ['name' => 'Color', 'description' => 'Full color with treatment', 'duration_minutes' => 90, 'price' => 4000],
            ['name' => 'Facial', 'description' => 'Deep cleanse and massage', 'duration_minutes' => 60, 'price' => 2500],
            ['name' => 'Manicure', 'description' => 'Shape, polish and care', 'duration_minutes' => 50, 'price' => 1800],
        ];

        foreach ($services as $service) {
            Service::firstOrCreate(
                ['name' => $service['name']],
                $service + ['is_active' => true]
            );
        }

        // 0 = الأحد ... 6 = السبت. الأحد مغلق كما في الواجهة.
        $weekdays = [
            0 => ['is_open' => false, 'opens_at' => null, 'closes_at' => null],
            1 => ['is_open' => true, 'opens_at' => '09:00', 'closes_at' => '18:00'],
            2 => ['is_open' => true, 'opens_at' => '09:00', 'closes_at' => '18:00'],
            3 => ['is_open' => true, 'opens_at' => '09:00', 'closes_at' => '18:00'],
            4 => ['is_open' => true, 'opens_at' => '09:00', 'closes_at' => '18:00'],
            5 => ['is_open' => true, 'opens_at' => '09:00', 'closes_at' => '18:00'],
            6 => ['is_open' => true, 'opens_at' => '09:00', 'closes_at' => '18:00'],
        ];

        foreach ($weekdays as $weekday => $hours) {
            Availability::updateOrCreate(['weekday' => $weekday], $hours);
        }
    }
}