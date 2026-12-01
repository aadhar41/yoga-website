<?php

use App\Models\Role;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;

beforeEach(fn () => $this->seed(RolePermissionSeeder::class));

it('renders core public routes without server or missing-route errors', function () {
    foreach (['/', '/about', '/programmes', '/expertise', '/schedule', '/blog', '/contact'] as $path) {
        $this->get($path)->assertOk();
    }
});

it('renders core admin sections for an active owner user', function () {
    $admin = User::factory()->create(['is_active' => true]);
    $admin->roles()->attach(Role::where('slug', 'owner')->value('id'));

    $this->actingAs($admin);

    foreach ([
        route('admin.dashboard'),
        route('admin.programmes.index'),
        route('admin.schedules.index'),
        route('admin.enquiries.index'),
        route('admin.audit-logs.index'),
        route('admin.settings.edit'),
    ] as $url) {
        $this->get($url)->assertOk();
    }
});
