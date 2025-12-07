<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
   public function run()
    {
        $settings = [
            ['key' => 'company_name', 'value' => 'Orbit HR Systems', 'type' => 'text'],
            ['key' => 'company_email', 'value' => 'admin@orbit.com', 'type' => 'email'],
            ['key' => 'company_phone', 'value' => '+62 812 3456 7890', 'type' => 'text'],
            ['key' => 'company_address', 'value' => 'Jakarta, Indonesia', 'type' => 'textarea'],
            ['key' => 'app_version', 'value' => '2.4.0', 'type' => 'text'],
            ['key' => 'enable_biometric', 'value' => '1', 'type' => 'boolean'], // 1 = true, 0 = false
        ];

        foreach ($settings as $s) {
            Setting::updateOrCreate(['key' => $s['key']], $s);
        }
    }
}
