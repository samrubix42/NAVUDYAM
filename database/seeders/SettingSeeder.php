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
        $settings = [
            'project_name' => 'NAVUDYAM Foundation',
            'address' => 'Mira Road East, Mumbai 401107',
            'phone' => '+91 712 255 0192',
            'whatsapp' => '+91 712 255 0192',
            'email' => 'connect@navyudam.com',
            'facebook' => 'https://www.facebook.com/share/18n9haJWPK/',
            'instagram' => 'https://www.instagram.com/navudyam/',
            'linkedin' => 'https://linkedin.com/company/navudyam',
            'logo' => 'logo.webp',
            'favicon' => 'logo.webp',
        ];

        foreach ($settings as $key => $value) {
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }
    }
}
