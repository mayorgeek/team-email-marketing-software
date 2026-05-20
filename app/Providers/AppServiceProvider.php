<?php

namespace App\Providers;

use App\Models\BrandSetting;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        try {
            $settings = BrandSetting::pluck('value', 'key')->toArray();
            config([
                'brand' => $settings,
                'app.name' => $settings['company_name'] ?? 'SalesVault',
            ]);
        } catch (\Exception $e) {
            config(['brand' => ['company_name' => 'SalesVault']]);
        }
    }
}
