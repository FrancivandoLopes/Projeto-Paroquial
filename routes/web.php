<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Site;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Portal público (visitantes não precisam de conta)
|--------------------------------------------------------------------------
*/
Route::get('/', [Site\HomeController::class, 'index'])->name('home');
Route::get('/a-paroquia', [Site\ParishController::class, 'show'])->name('parish');

Route::get('/comunidades', [Site\CommunityController::class, 'index'])->name('communities.index');
Route::get('/comunidades/{community:slug}', [Site\CommunityController::class, 'show'])->name('communities.show');

Route::get('/grupos', [Site\MinistryController::class, 'index'])->defaults('type', 'grupo')->name('groups.index');
Route::get('/grupos/{slug}', [Site\MinistryController::class, 'show'])->defaults('type', 'grupo')->name('groups.show');
Route::get('/pastorais-e-movimentos', [Site\MinistryController::class, 'index'])->defaults('type', 'pastoral')->name('pastorals.index');
Route::get('/pastorais-e-movimentos/{slug}', [Site\MinistryController::class, 'show'])->defaults('type', 'pastoral')->name('pastorals.show');

Route::get('/noticias', [Site\PostController::class, 'index'])->name('posts.index');
Route::get('/noticias/{slug}', [Site\PostController::class, 'show'])->name('posts.show');

Route::get('/agenda', [Site\EventController::class, 'index'])->name('events.index');
Route::get('/agenda/{slug}', [Site\EventController::class, 'show'])->name('events.show');

Route::get('/horarios', [Site\ScheduleController::class, 'index'])->name('schedules.index');

Route::get('/galeria', [Site\GalleryController::class, 'index'])->name('galleries.index');
Route::get('/galeria/{slug}', [Site\GalleryController::class, 'show'])->name('galleries.show');

Route::get('/contato', [Site\ContactController::class, 'show'])->name('contact');
Route::post('/contato', [Site\ContactController::class, 'send'])->middleware('throttle:5,1')->name('contact.send');

Route::get('/sitemap.xml', Site\SitemapController::class)->name('sitemap');

/*
|--------------------------------------------------------------------------
| Painel administrativo (CMS) — autenticação + RBAC por função e comunidade
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->group(function () {

    Route::middleware('guest')->group(function () {
        Route::get('login', [Admin\AuthController::class, 'create'])->name('login');
        Route::post('login', [Admin\AuthController::class, 'store'])->middleware('throttle:6,1')->name('login.submit');
    });

    Route::middleware(['auth', 'admin'])->group(function () {
        Route::post('logout', [Admin\AuthController::class, 'destroy'])->name('logout');
        Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');

        // Nível 1 e 2: as permissões finas ficam nas Policies (por comunidade).
        Route::resource('posts', Admin\PostController::class)->except('show');
        Route::resource('events', Admin\EventController::class)->except('show');
        Route::resource('schedules', Admin\ScheduleController::class)->except('show');
        Route::resource('galleries', Admin\GalleryController::class)->except('show');
        Route::post('galleries/{gallery}/images', [Admin\GalleryController::class, 'storeImages'])->name('galleries.images.store');
        Route::delete('galleries/{gallery}/images/{image}', [Admin\GalleryController::class, 'destroyImage'])->name('galleries.images.destroy');
        Route::resource('ministries', Admin\MinistryController::class)->except('show');

        // Nível 1 apenas.
        Route::middleware('admin.geral')->group(function () {
            Route::resource('communities', Admin\CommunityController::class)->except('show');
            Route::resource('users', Admin\UserController::class)->except('show');
            Route::get('configuracoes', [Admin\SettingController::class, 'edit'])->name('settings.edit');
            Route::put('configuracoes', [Admin\SettingController::class, 'update'])->name('settings.update');
            Route::resource('messages', Admin\MessageController::class)->only(['index', 'update', 'destroy']);
        });
    });
});
