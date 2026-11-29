<?php

use App\Http\Controllers\Admin\AuditLogController;
use App\Http\Controllers\Admin\BlogPostController;
use App\Http\Controllers\Admin\ClassScheduleController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EnquiryController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\MediaController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\ProgrammeController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\StaffController;
use App\Http\Controllers\Admin\TestimonialController;
use Illuminate\Support\Facades\Route;

Route::get('profile', [ProfileController::class, 'edit'])->name('profile.edit');
Route::put('profile', [ProfileController::class, 'update'])->name('profile.update');

Route::get('settings', [SettingController::class, 'edit'])->name('settings.edit');
Route::put('settings', [SettingController::class, 'update'])->name('settings.update');

Route::get('media', [MediaController::class, 'index'])->name('media.index');
Route::post('media', [MediaController::class, 'store'])->name('media.store');
Route::delete('media/{filename}', [MediaController::class, 'destroy'])
    ->where('filename', '.*')
    ->name('media.destroy');

Route::get('/', DashboardController::class)->name('dashboard');
Route::get('audit-logs', AuditLogController::class)->name('audit-logs.index');

Route::prefix('staff')->name('staff.')->middleware('can:manage-staff')->group(function () {
    Route::get('/', [StaffController::class, 'index'])->name('index');
    Route::get('/create', [StaffController::class, 'create'])->name('create');
    Route::post('/', [StaffController::class, 'store'])->name('store');
});

Route::resource('programmes', ProgrammeController::class)->except(['show']);
Route::resource('schedules', ClassScheduleController::class)->except(['show']);
Route::resource('enquiries', EnquiryController::class)->only(['index', 'show', 'update', 'destroy']);

Route::resource('testimonials', TestimonialController::class)->except(['show']);
Route::resource('gallery', GalleryController::class)->except(['show']);
Route::resource('blog', BlogPostController::class)->except(['show']);
