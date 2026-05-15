<?php

use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\BrandSettingController;
use App\Http\Controllers\Admin\PermissionController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\CampaignController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MailController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SmtpSettingController;
use App\Http\Controllers\TicketController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Clients
    Route::get('/clients/import', [ClientController::class, 'importForm'])->name('clients.import');
    Route::post('/clients/import', [ClientController::class, 'import'])->name('clients.import.store');
    Route::post('/clients/mass-destroy', [ClientController::class, 'massDestroy'])->name('clients.mass-destroy');
    Route::resource('clients', ClientController::class);

    // Mails
    Route::post('/mails/mass-destroy', [MailController::class, 'massDestroy'])->name('mails.mass-destroy');
    Route::resource('mails', MailController::class);
    Route::get('/mails/{mail}/preview', [MailController::class, 'preview'])->name('mails.preview');
    Route::get('/mails/{mail}/raw', [MailController::class, 'raw'])->name('mails.raw');

    // SMTP Settings
    Route::post('/smtp-settings/mass-destroy', [SmtpSettingController::class, 'massDestroy'])->name('smtp-settings.mass-destroy');
    Route::resource('smtp-settings', SmtpSettingController::class);

    // Campaigns
    Route::post('/campaigns/mass-destroy', [CampaignController::class, 'massDestroy'])->name('campaigns.mass-destroy');
    Route::resource('campaigns', CampaignController::class);
    Route::post('/campaigns/{campaign}/send', [CampaignController::class, 'send'])->name('campaigns.send');
    Route::post('/campaigns/{campaign}/send-batch', [CampaignController::class, 'sendBatch'])->name('campaigns.send-batch');

    // Tickets
    Route::post('/tickets/mass-destroy', [TicketController::class, 'massDestroy'])->name('tickets.mass-destroy');
    Route::resource('tickets', TicketController::class);
    Route::post('/tickets/{ticket}/reply', [TicketController::class, 'reply'])->name('tickets.reply');
    Route::post('/tickets/{ticket}/assign', [TicketController::class, 'assign'])->name('tickets.assign');
    Route::patch('/tickets/{ticket}/status', [TicketController::class, 'status'])->name('tickets.status');

    Route::post('/admin/users/stop-impersonating', [UserController::class, 'stopImpersonating'])->name('admin.users.stop-impersonating');

    // Admin routes
    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {

        Route::post('/users/mass-destroy', [UserController::class, 'massDestroy'])->name('users.mass-destroy');
        Route::resource('users', UserController::class);
        Route::post('/users/{user}/impersonate', [UserController::class, 'impersonate'])->name('users.impersonate');

        Route::post('/permissions/mass-destroy', [PermissionController::class, 'massDestroy'])->name('permissions.mass-destroy');
        Route::resource('permissions', PermissionController::class);

        Route::get('/activity-logs', [ActivityLogController::class, 'index'])->name('activity-logs.index');
        Route::get('/activity-logs/{activityLog}', [ActivityLogController::class, 'show'])->name('activity-logs.show');
        Route::get('/activity-logs/user/{user}', [ActivityLogController::class, 'userLogs'])->name('activity-logs.user');

        Route::get('/brand-settings', [BrandSettingController::class, 'index'])->name('brand-settings.index');
        Route::post('/brand-settings', [BrandSettingController::class, 'update'])->name('brand-settings.update');
        Route::post('/brand-settings/reset', [BrandSettingController::class, 'reset'])->name('brand-settings.reset');
    });
});

require __DIR__.'/auth.php';
