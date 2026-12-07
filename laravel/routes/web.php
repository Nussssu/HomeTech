<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\EnquiryController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Admin panel (/admin)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('login', [Admin\AuthController::class, 'showLogin'])->name('login');
        Route::post('login', [Admin\AuthController::class, 'login'])->middleware('throttle:6,1')->name('login.attempt');
    });

    Route::middleware(['auth', 'admin.active'])->group(function () {
        Route::post('logout', [Admin\AuthController::class, 'logout'])->name('logout');

        Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');
        Route::post('undo', Admin\UndoController::class)->name('undo');

        // Leads
        Route::get('leads', [Admin\LeadController::class, 'index'])->name('leads.index');
        Route::get('leads/export', [Admin\LeadController::class, 'export'])->name('leads.export');
        Route::post('leads/import', [Admin\LeadController::class, 'import'])->name('leads.import');
        Route::post('leads/bulk', [Admin\LeadController::class, 'bulk'])->name('leads.bulk');
        Route::get('leads/{lead}', [Admin\LeadController::class, 'show'])->name('leads.show');
        Route::patch('leads/{lead}', [Admin\LeadController::class, 'update'])->name('leads.update');
        Route::post('leads/{lead}/reply', [Admin\LeadController::class, 'reply'])->name('leads.reply');
        Route::delete('leads/{lead}', [Admin\LeadController::class, 'destroy'])->name('leads.destroy');

        // Pages & widgets
        Route::get('pages', [Admin\PageController::class, 'index'])->name('pages.index');
        Route::get('pages/create', [Admin\PageController::class, 'create'])->name('pages.create');
        Route::post('pages', [Admin\PageController::class, 'store'])->name('pages.store');
        Route::get('pages/shared/{group}', [Admin\SettingController::class, 'shared'])->name('pages.shared');
        Route::get('pages/{page}', [Admin\PageController::class, 'edit'])->name('pages.edit');
        Route::put('pages/{page}', [Admin\PageController::class, 'update'])->name('pages.update');
        Route::delete('pages/{page}', [Admin\PageController::class, 'destroy'])->name('pages.destroy');
        Route::post('pages/{page}/duplicate', [Admin\PageController::class, 'duplicate'])->name('pages.duplicate');
        Route::post('pages/{page}/toggle', [Admin\PageController::class, 'toggle'])->name('pages.toggle');
        Route::post('pages/{page}/sections', [Admin\SectionController::class, 'store'])->name('sections.store');
        Route::post('pages/{page}/sections/order', [Admin\SectionController::class, 'reorder'])->name('sections.reorder');
        Route::get('sections/{section}', [Admin\SectionController::class, 'edit'])->name('sections.edit');
        Route::put('sections/{section}', [Admin\SectionController::class, 'update'])->name('sections.update');
        Route::delete('sections/{section}', [Admin\SectionController::class, 'destroy'])->name('sections.destroy');
        Route::post('sections/{section}/duplicate', [Admin\SectionController::class, 'duplicate'])->name('sections.duplicate');
        Route::post('sections/{section}/toggle', [Admin\SectionController::class, 'toggle'])->name('sections.toggle');

        // Residences (projects) & neighbourhoods
        Route::post('residences/order', [Admin\ResidenceController::class, 'reorder'])->name('residences.reorder');
        Route::post('residences/{residence}/duplicate', [Admin\ResidenceController::class, 'duplicate'])->name('residences.duplicate');
        Route::post('residences/{residence}/toggle', [Admin\ResidenceController::class, 'toggle'])->name('residences.toggle');
        Route::post('residences/{residence}/feature', [Admin\ResidenceController::class, 'feature'])->name('residences.feature');
        Route::resource('residences', Admin\ResidenceController::class)->except('show');
        Route::post('neighbourhoods/order', [Admin\NeighbourhoodController::class, 'reorder'])->name('neighbourhoods.reorder');
        Route::post('neighbourhoods/{neighbourhood}/duplicate', [Admin\NeighbourhoodController::class, 'duplicate'])->name('neighbourhoods.duplicate');
        Route::post('neighbourhoods/{neighbourhood}/toggle', [Admin\NeighbourhoodController::class, 'toggle'])->name('neighbourhoods.toggle');
        Route::resource('neighbourhoods', Admin\NeighbourhoodController::class)->except('show');

        // Media library
        Route::get('media', [Admin\MediaController::class, 'index'])->name('media.index');
        Route::get('media/picker', [Admin\MediaController::class, 'picker'])->name('media.picker');
        Route::post('media', [Admin\MediaController::class, 'store'])->name('media.store');
        Route::patch('media/{media}', [Admin\MediaController::class, 'update'])->name('media.update');
        Route::delete('media/{media}', [Admin\MediaController::class, 'destroy'])->name('media.destroy');

        // Menus
        Route::get('menus/{tab?}', [Admin\MenuController::class, 'edit'])->whereIn('tab', ['header', 'footer'])->name('menus.edit');
        Route::put('menus/{tab}', [Admin\MenuController::class, 'update'])->whereIn('tab', ['header', 'footer'])->name('menus.update');

        // Settings
        Route::get('settings/{group?}', [Admin\SettingController::class, 'edit'])->name('settings.edit');
        Route::put('settings/{group}', [Admin\SettingController::class, 'update'])->name('settings.update');

        // My security
        Route::get('security', [Admin\SecurityController::class, 'edit'])->name('security.edit');
        Route::put('security', [Admin\SecurityController::class, 'update'])->name('security.update');

        // Super admin only
        Route::middleware('admin.super')->group(function () {
            Route::resource('users', Admin\UserController::class)->except('show');
            Route::get('email', [Admin\MailController::class, 'edit'])->name('mail.edit');
            Route::put('email', [Admin\MailController::class, 'update'])->name('mail.update');
            Route::post('email/test', [Admin\MailController::class, 'test'])->name('mail.test');
            Route::get('email/templates', [Admin\MailController::class, 'templates'])->name('mail.templates');
            Route::put('email/templates', [Admin\MailController::class, 'updateTemplates'])->name('mail.templates.update');
            Route::post('email/templates/preview', [Admin\MailController::class, 'preview'])->name('mail.templates.preview');
            Route::post('email/templates/send-preview', [Admin\MailController::class, 'sendPreview'])->name('mail.templates.send');
            Route::get('audit-logs', [Admin\AuditController::class, 'index'])->name('audit.index');
            Route::delete('audit-logs', [Admin\AuditController::class, 'clear'])->name('audit.clear');
            Route::get('email/logs', [Admin\MailController::class, 'logs'])->name('mail.logs');
            Route::delete('email/logs', [Admin\MailController::class, 'clearLogs'])->name('mail.logs.clear');
        });
    });
});

/*
|--------------------------------------------------------------------------
| Public site — content from the CMS
|--------------------------------------------------------------------------
*/
Route::controller(PageController::class)->group(function () {
    Route::get('/', 'home')->name('home');
    Route::get('/about', 'about')->name('about');
    Route::get('/residences', 'residences')->name('residences');
    Route::get('/residences/{slug}', 'residence')->name('residences.show');
    Route::get('/the-signature', 'signature')->name('signature');
    Route::get('/landowners', 'landowners')->name('landowners');
    Route::get('/buyers', 'buyers')->name('buyers');
    Route::get('/contact', 'contact')->name('contact');
});

Route::post('/enquiry', [EnquiryController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('enquiry.store');

// Custom pages created in the admin (keep last)
Route::get('/{slug}', [PageController::class, 'show'])
    ->where('slug', '^(?!admin|up|enquiry|storage|assets|uploads)[a-z0-9\-\/]+$')
    ->name('page.show');
