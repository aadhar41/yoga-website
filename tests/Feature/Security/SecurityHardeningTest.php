<?php

use App\Models\User;
use Illuminate\Support\Facades\Route;

it('attaches security headers and report-only CSP on web responses', function () {
    $this->get('/')
        ->assertOk()
        ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
        ->assertHeader('X-Content-Type-Options', 'nosniff')
        ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin')
        ->assertHeader('Permissions-Policy', 'camera=(), microphone=(), geolocation=()')
        ->assertHeader('Strict-Transport-Security', 'max-age=31536000; includeSubDomains')
        ->assertHeader('Content-Security-Policy-Report-Only');
});

it('throttles repeated failed login attempts', function () {
    $user = User::factory()->create([
        'email' => 'throttle-check@example.com',
        'password' => bcrypt('correct-password'),
        'is_active' => true,
    ]);

    for ($i = 0; $i < 5; $i++) {
        $this->post('/login', [
            'email' => $user->email,
            'password' => 'wrong-password',
        ])->assertSessionHasErrors();
    }

    $this->post('/login', [
        'email' => $user->email,
        'password' => 'wrong-password',
    ])->assertStatus(429);
});

it('keeps public registration disabled and protects all admin routes with auth and active middleware', function () {
    $this->get('/register')->assertNotFound();

    $adminRoutes = collect(Route::getRoutes())
        ->filter(fn ($route) => str_starts_with($route->uri(), 'admin'));

    expect($adminRoutes)->not->toBeEmpty();

    foreach ($adminRoutes as $route) {
        $middleware = $route->gatherMiddleware();

        expect($middleware)
            ->toContain('auth')
            ->toContain('active');
    }
});
