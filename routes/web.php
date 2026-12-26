<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\ActivityController;
use App\Http\Controllers\Admin\MemberController;
use App\Http\Controllers\Admin\DivisionController;
use App\Http\Controllers\Admin\RecruitmentController;
use App\Http\Controllers\Admin\InventoryController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\FinanceController;

use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\AboutController;
use App\Http\Controllers\Frontend\PostController as PublicPostController;
use App\Http\Controllers\Frontend\ActivityController as PublicActivityController;
use App\Http\Controllers\Frontend\InventoryController as PublicInventoryController;
use App\Http\Controllers\Frontend\RecruitmentController as PublicRecruitmentController;
use App\Http\Controllers\Frontend\GalleryController as PublicGalleryController;
use App\Http\Controllers\Frontend\FinanceController as PublicFinanceController;

// Public Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/tentang', [AboutController::class, 'index'])->name('about');

Route::get('/berita', [PublicPostController::class, 'index'])->name('posts.index');
Route::get('/berita/{post:slug}', [PublicPostController::class, 'show'])->name('posts.show');

Route::get('/kegiatan', [PublicActivityController::class, 'index'])->name('activities.index');
Route::get('/kegiatan/{activity}', [PublicActivityController::class, 'show'])->name('activities.show');

Route::get('/divisi', [\App\Http\Controllers\Frontend\DivisionController::class, 'index'])->name('divisions.index');
Route::get('/divisi/{division:slug}', [\App\Http\Controllers\Frontend\DivisionController::class, 'show'])->name('divisions.show');

Route::get('/inventaris', [PublicInventoryController::class, 'index'])->name('inventory.index');
Route::get('/transparansi-kas', [PublicFinanceController::class, 'index'])->name('finances.index');

Route::get('/rekrutmen', [PublicRecruitmentController::class, 'index'])->name('recruitment.index');
Route::post('/rekrutmen', [PublicRecruitmentController::class, 'store'])->name('recruitment.store');
Route::get('/rekrutmen/sukses', [PublicRecruitmentController::class, 'success'])->name('recruitment.success');

Route::get('/galeri', [PublicGalleryController::class, 'index'])->name('gallery.index');

// Redirect default dashboard to admin dashboard
Route::get('/dashboard', function () {
    return redirect()->route('admin.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Admin Routes
Route::middleware(['auth', 'verified'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Core Modules
    Route::resource('posts', PostController::class);
    Route::resource('activities', ActivityController::class);
    Route::post('/members/duplicate', [MemberController::class, 'duplicateFromPeriod'])->name('members.duplicate');
    Route::resource('members', MemberController::class);
    Route::resource('divisions', DivisionController::class);
    
    // Gallery Module
    Route::get('/gallery', [\App\Http\Controllers\Admin\GalleryController::class, 'index'])->name('gallery.index');
    Route::post('/gallery', [\App\Http\Controllers\Admin\GalleryController::class, 'store'])->name('gallery.store');
    Route::delete('/gallery/{gallery}', [\App\Http\Controllers\Admin\GalleryController::class, 'destroy'])->name('gallery.destroy');
    
    // Recruitment Module
    Route::get('/recruitment', [RecruitmentController::class, 'index'])->name('recruitment.index');
    Route::get('/recruitment/periods', [RecruitmentController::class, 'periods'])->name('recruitment.periods');
    Route::post('/recruitment/periods', [RecruitmentController::class, 'storePeriod'])->name('recruitment.periods.store');
    Route::put('/recruitment/periods/{period}', [RecruitmentController::class, 'updatePeriod'])->name('recruitment.periods.update');
    Route::delete('/recruitment/periods/{period}', [RecruitmentController::class, 'destroyPeriod'])->name('recruitment.periods.destroy');
    Route::patch('/recruitment/periods/{period}/toggle', [RecruitmentController::class, 'toggleStatus'])->name('recruitment.periods.toggle');
    Route::get('/recruitment/applicants', [RecruitmentController::class, 'applicants'])->name('recruitment.applicants');
    Route::patch('/recruitment/applicants/{applicant}/status', [RecruitmentController::class, 'updateApplicantStatus'])->name('recruitment.applicants.update-status');
    
    // Inventory Module
    Route::get('/inventory', [InventoryController::class, 'index'])->name('inventory.index');
    Route::post('/inventory/equipment', [InventoryController::class, 'storeEquipment'])->name('inventory.equipment.store');
    Route::put('/inventory/equipment/{equipment}', [InventoryController::class, 'updateEquipment'])->name('inventory.equipment.update');
    Route::delete('/inventory/equipment/{equipment}', [InventoryController::class, 'destroyEquipment'])->name('inventory.equipment.destroy');
    Route::get('/inventory/categories', [InventoryController::class, 'categories'])->name('inventory.categories');
    Route::post('/inventory/categories', [InventoryController::class, 'storeCategory'])->name('inventory.categories.store');
    
    // Finance / Cash Flow Module
    Route::resource('finances', FinanceController::class)->except(['create', 'show', 'edit']);
    
    // Settings Module
    Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
    Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');
    Route::post('/settings/contacts', [SettingController::class, 'storeContact'])->name('settings.contacts.store');
    Route::put('/settings/contacts/{contact}', [SettingController::class, 'updateContact'])->name('settings.contacts.update');
    Route::delete('/settings/contacts/{contact}', [SettingController::class, 'destroyContact'])->name('settings.contacts.destroy');
    Route::post('/settings/periods', [SettingController::class, 'storePeriod'])->name('settings.periods.store');
    Route::put('/settings/periods/{period}', [SettingController::class, 'updatePeriod'])->name('settings.periods.update');
    Route::patch('/settings/periods/{period}/toggle', [SettingController::class, 'toggleActivePeriod'])->name('settings.periods.toggle');
    Route::delete('/settings/periods/{period}', [SettingController::class, 'destroyPeriod'])->name('settings.periods.destroy');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
