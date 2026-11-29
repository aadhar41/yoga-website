<?php

use App\Models\WebsiteSetting;
use Illuminate\Support\Facades\Cache;

if (! function_exists('setting')) {
    function setting(string $key, mixed $default = null): mixed
    {
        $all = Cache::rememberForever('settings.all', fn () => WebsiteSetting::pluck('value', 'key')->all());

        return $all[$key] ?? $default;
    }
}
