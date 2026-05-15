<?php

namespace Database\Seeders;

use App\Models\BrandSetting;
use Illuminate\Database\Seeder;

class BrandSettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            ['key' => 'company_name', 'value' => 'CyberDeals'],
            ['key' => 'primary_color', 'value' => '#6366f1'],
            ['key' => 'secondary_color', 'value' => '#8b5cf6'],
            ['key' => 'accent_color', 'value' => '#06b6d4'],
            ['key' => 'logo_url', 'value' => null],
            ['key' => 'favicon_url', 'value' => null],
        ];

        foreach ($settings as $setting) {
            BrandSetting::firstOrCreate(['key' => $setting['key']], $setting);
        }
    }
}
