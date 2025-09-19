<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Setting::query()->insert([
            'name' => 'home services.',
            'email' => 'admin@admin.com',
            'contact_no' => '+91 99099 53035',
            'address' => 'Rajkot, Gujarat',
            'city' => 'Rajkot',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
