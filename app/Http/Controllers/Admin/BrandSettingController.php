<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BrandSetting;
use App\Traits\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BrandSettingController extends Controller
{
    use ActivityLogger;

    public function index(): View
    {
        $settings = BrandSetting::all()->keyBy('key');
        return view('admin.brand-settings.index', compact('settings'));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'company_name' => ['required', 'string', 'max:255'],
            'primary_color' => ['required', 'string', 'max:20'],
            'secondary_color' => ['required', 'string', 'max:20'],
            'accent_color' => ['required', 'string', 'max:20'],
        ]);

        foreach ($validated as $key => $value) {
            BrandSetting::setValue($key, $value);
        }

        $this->logActivity('brand_settings_updated', 'Updated brand settings');

        return redirect()->route('admin.brand-settings.index')
            ->with('success', 'Brand settings updated successfully.');
    }

    public function reset(): RedirectResponse
    {
        $defaults = [
            'company_name' => 'SalesVault',
            'primary_color' => '#6366f1',
            'secondary_color' => '#8b5cf6',
            'accent_color' => '#06b6d4',
        ];

        BrandSetting::query()->delete();

        foreach ($defaults as $key => $value) {
            BrandSetting::setValue($key, $value);
        }

        $this->logActivity('brand_settings_reset', 'Reset brand settings to defaults');

        return redirect()->route('admin.brand-settings.index')
            ->with('success', 'Brand settings reset to defaults.');
    }
}
