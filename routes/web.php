<?php

use App\Http\Controllers\AboutUsController;
use App\Http\Controllers\BannerController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\SettingController;
use App\Models\AboutUs;
use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;

Route::get('/', [HomeController::class,'index'])->name('welcome');
Route::post('/', [HomeController::class, 'store'])->name('contacto.store');
Route::get('posts/{post}', [HomeController::class, 'showPost'])->name('posts.show');

Route::get('dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified', 'can:access-dashboard'])
    ->name('dashboard');

Route::middleware(['auth', 'can:access-dashboard'])->prefix('admin')->name('admin.')->group(function () {

   Route::resource('servicios', ServiceController::class);
    Route::resource('nosotros', AboutUsController::class);
    Route::resource('categories', CategoryController::class);
    Route::resource('comentarios', CommentController::class);
    Route::resource('posts', PostController::class);
    Route::resource('contacto', ContactController::class);
   Route::get('configuracion', [SettingController::class, 'index'])->name('configuracion.index');
Route::get('configuracion/edit', [SettingController::class, 'edit'])->name('configuracion.edit');
Route::put('configuracion', [SettingController::class, 'update'])->name('configuracion.update');

    Route::resource('horarios', ScheduleController::class);
    Route::resource('baner', BannerController::class);
});

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('settings.profile');
    Volt::route('settings/password', 'settings.password')->name('settings.password');
    Volt::route('settings/appearance', 'settings.appearance')->name('settings.appearance');
});

require __DIR__.'/auth.php';
