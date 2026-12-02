<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\User;
use App\Http\Middleware\RoleAccess;
use App\Http\Middleware\TrackVisitor;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| User-Facing Routes
|--------------------------------------------------------------------------
*/
Route::middleware([TrackVisitor::class])->group(function () {
    Route::get('/', [User\HomeController::class, 'index'])->name('home');
    Route::get('/koleksi', [User\CollectionController::class, 'index'])->name('collections.index');
    Route::get('/koleksi/{id}', [User\CollectionController::class, 'show'])->whereNumber('id')->name('collections.show');
    Route::get('/kegiatan', [User\ActivityController::class, 'index'])->name('activities.index');
    Route::get('/berita', [User\NewsController::class, 'index'])->name('news.index');
    Route::get('/berita/{slug}', [User\NewsController::class, 'show'])->name('news.show');
    Route::get('/profil', [User\ProfileController::class, 'index'])->name('profile');
});

// Share API — rate limited to prevent abuse
Route::post('/api/berita/{slug}/share', [User\ShareController::class, 'increment'])
    ->middleware('throttle:10,1')
    ->block(10, 3)
    ->name('news.share');

/*
|--------------------------------------------------------------------------
| Admin Authentication
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->group(function () {
    Route::get('/login', [Admin\AuthController::class, 'showLogin'])->name('admin.login');
    Route::post('/login', [Admin\AuthController::class, 'login'])->name('admin.login.submit');
    Route::post('/logout', [Admin\AuthController::class, 'logout'])->name('admin.logout');
});

/*
|--------------------------------------------------------------------------
| Admin Panel Routes (Protected)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->middleware('auth')->group(function () {

    // Dashboard
    Route::get('/', [Admin\DashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/api/visitors-today', [Admin\DashboardController::class, 'visitorsToday'])->name('admin.visitors.today');

    // Collections
    Route::get('/koleksi', [Admin\CollectionController::class, 'index'])->name('admin.collections.index');
    Route::get('/koleksi/create', [Admin\CollectionController::class, 'create'])->name('admin.collections.create');
    Route::post('/koleksi', [Admin\CollectionController::class, 'store'])->name('admin.collections.store');
    Route::get('/koleksi/{collection}/edit', [Admin\CollectionController::class, 'edit'])->name('admin.collections.edit');
    Route::put('/koleksi/{collection}', [Admin\CollectionController::class, 'update'])->name('admin.collections.update');
    Route::delete('/koleksi/{collection}', [Admin\CollectionController::class, 'destroy'])->name('admin.collections.destroy');

    // News
    Route::get('/berita', [Admin\NewsController::class, 'index'])->name('admin.news.index');
    Route::get('/berita/create', [Admin\NewsController::class, 'create'])->name('admin.news.create');
    Route::post('/berita', [Admin\NewsController::class, 'store'])->name('admin.news.store');
    Route::get('/berita/{news}/edit', [Admin\NewsController::class, 'edit'])->name('admin.news.edit');
    Route::put('/berita/{news}', [Admin\NewsController::class, 'update'])->name('admin.news.update');
    Route::delete('/berita/{news}', [Admin\NewsController::class, 'destroy'])->name('admin.news.destroy');

    // Activities
    Route::get('/kegiatan', [Admin\ActivityController::class, 'index'])->name('admin.activities.index');
    Route::get('/kegiatan/create', [Admin\ActivityController::class, 'create'])->name('admin.activities.create');
    Route::post('/kegiatan', [Admin\ActivityController::class, 'store'])->name('admin.activities.store');
    Route::get('/kegiatan/{activity}/edit', [Admin\ActivityController::class, 'edit'])->name('admin.activities.edit');
    Route::put('/kegiatan/{activity}', [Admin\ActivityController::class, 'update'])->name('admin.activities.update');
    Route::delete('/kegiatan/{activity}', [Admin\ActivityController::class, 'destroy'])->name('admin.activities.destroy');

    // Profile (index page)
    Route::get('/profil', [Admin\ProfileController::class, 'index'])->name('admin.profile.index');

    // Profile sub-resources — delegated to focused controllers
    Route::post('/profil/history', [Admin\Profile\HistoryController::class, 'store'])->name('admin.profile.history.store');
    Route::put('/profil/history/{history}', [Admin\Profile\HistoryController::class, 'update'])->name('admin.profile.history.update');
    Route::delete('/profil/history/{history}', [Admin\Profile\HistoryController::class, 'destroy'])->name('admin.profile.history.destroy');
    Route::post('/profil/history-image', [Admin\Profile\HistoryController::class, 'storeImage'])->name('admin.profile.history-image.store');
    Route::put('/profil/history-image/{historyImage}', [Admin\Profile\HistoryController::class, 'updateImage'])->name('admin.profile.history-image.update');
    Route::delete('/profil/history-image/{historyImage}', [Admin\Profile\HistoryController::class, 'destroyImage'])->name('admin.profile.history-image.destroy');

    Route::put('/profil/vision', [Admin\Profile\VisionController::class, 'update'])->name('admin.profile.vision.update');

    Route::post('/profil/org-member', [Admin\Profile\OrgMemberController::class, 'store'])->name('admin.profile.org.store');
    Route::put('/profil/org-member/{orgMember}', [Admin\Profile\OrgMemberController::class, 'update'])->name('admin.profile.org.update');
    Route::delete('/profil/org-member/{orgMember}', [Admin\Profile\OrgMemberController::class, 'destroy'])->name('admin.profile.org.destroy');

    Route::post('/profil/location', [Admin\Profile\LocationController::class, 'store'])->name('admin.profile.location.store');
    Route::put('/profil/location/{location}', [Admin\Profile\LocationController::class, 'update'])->name('admin.profile.location.update');
    Route::delete('/profil/location/{location}', [Admin\Profile\LocationController::class, 'destroy'])->name('admin.profile.location.destroy');

    Route::post('/profil/achievement', [Admin\Profile\AchievementController::class, 'store'])->name('admin.profile.achievement.store');
    Route::put('/profil/achievement/{achievement}', [Admin\Profile\AchievementController::class, 'update'])->name('admin.profile.achievement.update');
    Route::delete('/profil/achievement/{achievement}', [Admin\Profile\AchievementController::class, 'destroy'])->name('admin.profile.achievement.destroy');

    Route::post('/profil/partner', [Admin\Profile\PartnerController::class, 'store'])->name('admin.profile.partner.store');
    Route::put('/profil/partner/{partner}', [Admin\Profile\PartnerController::class, 'update'])->name('admin.profile.partner.update');
    Route::delete('/profil/partner/{partner}', [Admin\Profile\PartnerController::class, 'destroy'])->name('admin.profile.partner.destroy');

    // Carousel
    Route::get('/carousel', [Admin\CarouselController::class, 'index'])->name('admin.carousels.index');
    Route::post('/carousel', [Admin\CarouselController::class, 'store'])->name('admin.carousels.store');
    Route::match(['put', 'patch'], '/carousel/{carousel}', [Admin\CarouselController::class, 'update'])->name('admin.carousels.update');
    Route::delete('/carousel/{carousel}', [Admin\CarouselController::class, 'destroy'])->name('admin.carousels.destroy');
    Route::patch('/carousel/{carousel}/toggle', [Admin\CarouselController::class, 'toggle'])->name('admin.carousels.toggle');

    // Accounts (Owner & Admin only)
    Route::middleware([RoleAccess::class . ':owner,admin'])->group(function () {
        Route::get('/akun', [Admin\AccountController::class, 'index'])->name('admin.accounts.index');
        Route::get('/akun/create', [Admin\AccountController::class, 'create'])->name('admin.accounts.create');
        Route::post('/akun', [Admin\AccountController::class, 'store'])->name('admin.accounts.store');
        Route::get('/akun/{account}/edit', [Admin\AccountController::class, 'edit'])->name('admin.accounts.edit');
        Route::put('/akun/{account}', [Admin\AccountController::class, 'update'])->name('admin.accounts.update');
        Route::delete('/akun/{account}', [Admin\AccountController::class, 'destroy'])->name('admin.accounts.destroy');
    });

    // Audit Log
    Route::get('/histori', [Admin\AuditLogController::class, 'index'])->name('admin.audit.index');
});
