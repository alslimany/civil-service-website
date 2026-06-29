<?php

use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\ContactMessageController as AdminContactMessageController;
use App\Http\Controllers\Admin\ContactSettingController as AdminContactSettingController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GalleryController as AdminGalleryController;
use App\Http\Controllers\Admin\LawController as AdminLawController;
use App\Http\Controllers\Admin\MagazineController as AdminMagazineController;
use App\Http\Controllers\Admin\MobileAppController as AdminMobileAppController;
use App\Http\Controllers\Admin\PageContentController;
use App\Http\Controllers\Admin\PostController as AdminPostController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Auth\TwoFactorSetupController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Public\AboutController;
use App\Http\Controllers\Public\ContactController;
use App\Http\Controllers\Public\GalleryController;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\LawController;
use App\Http\Controllers\Public\MagazineController;
use App\Http\Controllers\Public\MobileAppController;
use App\Http\Controllers\Public\PostController;
use App\Http\Controllers\Public\ServiceController;
use App\Http\Controllers\SitemapController;
use App\Support\Permissions;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/ar');
Route::redirect('/apps', '/ar/apps');

Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');

Route::prefix('{locale}')
    ->whereIn('locale', config('government.locales'))
    ->group(function () {
        Route::get('/', HomeController::class)->name('home');
        Route::get('/about', AboutController::class)->name('about');
        Route::get('/laws', [LawController::class, 'index'])->name('laws.index');
        Route::get('/services', ServiceController::class)->name('services.index');
        Route::get('/apps', MobileAppController::class)->name('apps.index');
        Route::get('/contact', [ContactController::class, 'create'])->name('contact.create');
        Route::post('/contact', [ContactController::class, 'store'])
            ->middleware('throttle:3,1')
            ->name('contact.store');
        Route::get('/posts', [PostController::class, 'index'])->name('posts.index');
        Route::get('/posts/{postSlug}', [PostController::class, 'show'])->name('posts.show');
        Route::get('/gallery', GalleryController::class)->name('gallery.index');
        Route::get('/magazines', MagazineController::class)->name('magazines.index');
    });

Route::middleware('auth')->get('/dashboard', function () {
    $user = request()->user();

    if (! $user->hasEnabledTwoFactorAuthentication()) {
        return redirect()->route('two-factor.setup')->with('error', 'You must configure two-factor authentication before continuing.');
    }

    if ($user->can(Permissions::MANAGE_USERS)) {
        return redirect()->route('admin.users.index');
    }

    if ($user->can(Permissions::VIEW_ADMIN_DASHBOARD)) {
        return redirect()->route('admin.dashboard');
    }

    if ($user->can(Permissions::VIEW_MESSAGES)) {
        return redirect()->route('admin.messages.index');
    }

    return redirect()->route('profile.edit');
})->name('dashboard');

Route::middleware('auth')->get('/2fa', TwoFactorSetupController::class)->name('two-factor.setup');

Route::prefix('admin')
    ->middleware(['auth', 'two-factor.configured'])
    ->group(function () {
        Route::middleware(['permission:'.Permissions::VIEW_ADMIN_DASHBOARD])->group(function () {
            Route::get('/', DashboardController::class)->name('admin.dashboard');
        });

        Route::middleware(['permission:'.Permissions::MANAGE_POSTS])->group(function () {
            Route::post('posts/upload-image', [AdminPostController::class, 'uploadImage'])->name('admin.posts.upload-image');
            Route::resource('posts', AdminPostController::class)->except('show')->names('admin.posts');
        });

        Route::middleware(['permission:'.Permissions::MANAGE_WEBSITE])->group(function () {
            Route::resource('laws', AdminLawController::class)->except('show')->names('admin.laws');
            Route::resource('gallery', AdminGalleryController::class)->except('show')->parameters(['gallery' => 'galleryItem'])->names('admin.gallery');
            Route::resource('magazines', AdminMagazineController::class)->except('show')->names('admin.magazines');
            Route::resource('services', AdminServiceController::class)->except('show')->names('admin.services');
            Route::resource('apps', AdminMobileAppController::class)->except('show')->parameters(['apps' => 'mobileApp'])->names('admin.apps');
            Route::get('/pages/{page}', [PageContentController::class, 'edit'])->name('admin.pages.edit');
            Route::put('/pages/{page}', [PageContentController::class, 'update'])->name('admin.pages.update');
            Route::get('/settings/contact', [AdminContactSettingController::class, 'edit'])->name('admin.contact.edit');
            Route::put('/settings/contact', [AdminContactSettingController::class, 'update'])->name('admin.contact.update');
        });

        Route::middleware(['permission:'.Permissions::VIEW_MESSAGES])->group(function () {
            Route::get('/messages', [AdminContactMessageController::class, 'index'])->name('admin.messages.index');
            Route::get('/messages/{contactMessage}', [AdminContactMessageController::class, 'show'])->name('admin.messages.show');
            Route::get('/messages/{contactMessage}/print', [AdminContactMessageController::class, 'print'])->name('admin.messages.print');
        });

        Route::middleware(['permission:'.Permissions::VIEW_ACTIVITY_LOGS])->group(function () {
            Route::get('/activity-logs', [ActivityLogController::class, 'index'])->name('admin.activity.index');
        });

        Route::middleware(['permission:'.Permissions::MANAGE_USERS])->group(function () {
            Route::resource('users', AdminUserController::class)->except('show')->names('admin.users');
        });
    });

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
