<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateSettingsRequest;
use App\Models\WebsiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function edit(): View
    {
        $settings = WebsiteSetting::all()->keyBy('key');

        return view('admin.settings.index', compact('settings'));
    }

    public function update(UpdateSettingsRequest $request): RedirectResponse
    {
        $grouped = $request->input('settings', []);

        foreach ($grouped as $group => $pairs) {
            if (! is_array($pairs)) {
                continue;
            }

            foreach ($pairs as $name => $value) {
                $fullKey = "{$group}.{$name}";
                $cleanValue = is_string($value) ? trim($value) : $value;

                WebsiteSetting::updateOrCreate(
                    ['key' => $fullKey],
                    [
                        'value' => $cleanValue === '' ? null : $cleanValue,
                        'group' => $group,
                    ]
                );
            }
        }

        Cache::forget('settings.all');

        return back()->with('status', 'Website settings updated and cache refreshed.');
    }
}
