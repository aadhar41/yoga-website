<?php

namespace Database\Seeders;

use App\Models\WebsiteSetting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;

class WebsiteSettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $defaults = [
            'contact.phone' => ['value' => '9717846638', 'group' => 'contact'],
            'contact.business_email' => ['value' => 'deepaajm01@gmail.com', 'group' => 'contact'],
            'contact.whatsapp' => ['value' => '919717846638', 'group' => 'contact'],
            'social.instagram' => ['value' => '', 'group' => 'social'],
            'social.facebook' => ['value' => '', 'group' => 'social'],
            'social.youtube' => ['value' => '', 'group' => 'social'],
            'venue.map_url' => ['value' => '', 'group' => 'venue'],
        ];

        foreach ($defaults as $key => $item) {
            WebsiteSetting::firstOrCreate(
                ['key' => $key],
                [
                    'value' => $item['value'],
                    'group' => $item['group'],
                ]
            );
        }

        Cache::forget('settings.all');
    }
}
