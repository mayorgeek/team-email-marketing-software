<?php

namespace App\Http\Controllers;

use App\Models\SmtpSetting;
use App\Traits\ActivityLogger;
use App\Traits\HandlesSorting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SmtpSettingController extends Controller
{
    use ActivityLogger;
    use HandlesSorting;

    public function index(Request $request): View
    {
        $search = $request->input('search');

        $query = SmtpSetting::with('user');

        if (!$request->user()->is_admin) {
            $query->where(function ($q) use ($request) {
                $q->where('user_id', $request->user()->id)
                    ->orWhere('is_shared', true);
            });
        }

        $query = $this->applySearch($query, $search, ['name', 'host', 'from_address']);
        $query = $this->applySorting($query, $request, ['name', 'host', 'port', 'is_default', 'created_at'], 'created_at', 'desc');
        $settings = $query->paginate(20);

        return view('smtp-settings.index', compact('settings', 'request'));
    }

    public function create(): View
    {
        return view('smtp-settings.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'mailer' => ['required', 'string', 'in:smtp,sendmail,mail'],
            'host' => ['required', 'string', 'max:255'],
            'port' => ['required', 'integer', 'min:1', 'max:65535'],
            'encryption' => ['nullable', 'string', 'in:tls,ssl,null'],
            'username' => ['nullable', 'string', 'max:255'],
            'password' => ['nullable', 'string', 'max:255'],
            'from_address' => ['required', 'string', 'email', 'max:255'],
            'from_name' => ['nullable', 'string', 'max:255'],
            'is_default' => ['boolean'],
            'is_shared' => ['boolean'],
        ]);

        $validated['user_id'] = $request->user()->id;
        $validated['is_default'] = $request->boolean('is_default');
        $validated['is_shared'] = $request->boolean('is_shared');
        $validated['encryption'] = $validated['encryption'] === 'null' ? null : $validated['encryption'];

        if ($validated['is_default']) {
            SmtpSetting::where('is_default', true)->update(['is_default' => false]);
        }

        $setting = SmtpSetting::create($validated);

        $this->logActivity(
            'smtp_setting_created',
            "Created SMTP setting: {$setting->name}",
            SmtpSetting::class,
            $setting->id
        );

        return redirect()->route('smtp-settings.index')
            ->with('success', 'SMTP setting created successfully.');
    }

    public function edit(SmtpSetting $smtpSetting): View
    {
        $this->authorizeAccess($smtpSetting);
        return view('smtp-settings.edit', compact('smtpSetting'));
    }

    public function update(Request $request, SmtpSetting $smtpSetting): RedirectResponse
    {
        $this->authorizeAccess($smtpSetting);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'mailer' => ['required', 'string', 'in:smtp,sendmail,mail'],
            'host' => ['required', 'string', 'max:255'],
            'port' => ['required', 'integer', 'min:1', 'max:65535'],
            'encryption' => ['nullable', 'string', 'in:tls,ssl,null'],
            'username' => ['nullable', 'string', 'max:255'],
            'password' => ['nullable', 'string', 'max:255'],
            'from_address' => ['required', 'string', 'email', 'max:255'],
            'from_name' => ['nullable', 'string', 'max:255'],
            'is_default' => ['boolean'],
            'is_shared' => ['boolean'],
        ]);

        $validated['is_default'] = $request->boolean('is_default');
        $validated['is_shared'] = $request->boolean('is_shared');
        $validated['encryption'] = $validated['encryption'] === 'null' ? null : $validated['encryption'];

        if (empty($validated['password'])) {
            unset($validated['password']);
        }

        if ($validated['is_default']) {
            SmtpSetting::where('is_default', true)->where('id', '!=', $smtpSetting->id)->update(['is_default' => false]);
        }

        $smtpSetting->update($validated);

        $this->logActivity(
            'smtp_setting_updated',
            "Updated SMTP setting: {$smtpSetting->name}",
            SmtpSetting::class,
            $smtpSetting->id
        );

        return redirect()->route('smtp-settings.index')
            ->with('success', 'SMTP setting updated successfully.');
    }

    public function destroy(SmtpSetting $smtpSetting): RedirectResponse
    {
        $this->authorizeAccess($smtpSetting);

        $this->logActivity(
            'smtp_setting_deleted',
            "Deleted SMTP setting: {$smtpSetting->name}",
            SmtpSetting::class,
            $smtpSetting->id
        );

        $smtpSetting->delete();

        return redirect()->route('smtp-settings.index')
            ->with('success', 'SMTP setting deleted successfully.');
    }

    public function massDestroy(Request $request): RedirectResponse
    {
        $ids = $request->validate(['ids' => ['required', 'array']])['ids'];
        $user = $request->user();

        $query = SmtpSetting::whereIn('id', $ids);
        if (!$user->is_admin) {
            $query->where('user_id', $user->id);
        }

        $settings = $query->get();

        foreach ($settings as $setting) {
            $this->logActivity('smtp_setting_deleted', "Deleted SMTP setting: {$setting->name}", SmtpSetting::class, $setting->id);
        }

        SmtpSetting::whereIn('id', $settings->pluck('id'))->delete();

        return redirect()->route('smtp-settings.index')
            ->with('success', count($settings) . ' SMTP settings deleted successfully.');
    }

    protected function authorizeAccess(SmtpSetting $setting): void
    {
        $user = request()->user();
        if (!$user->is_admin && $setting->user_id !== $user->id) {
            abort(403);
        }
    }
}
