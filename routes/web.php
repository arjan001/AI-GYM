<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WhatsAppController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\SessionController;
use App\Http\Controllers\Admin\MediaController;
use App\Http\Controllers\Admin\ExerciseController;

Route::get('/', function () {
    return view('welcome');
});

// WhatsApp webhook endpoints (no CSRF)
Route::post('/whatsapp/incoming', [WhatsAppController::class, 'incoming'])->withoutMiddleware(['csrf']);
Route::get('/whatsapp/verify', [WhatsAppController::class, 'handleWebhookVerification'])->withoutMiddleware(['csrf']);

// Simple test route (no CSRF)
Route::post('/whatsapp/test-simple', function() {
    return response()->json(['status' => 'ok', 'message' => 'Webhook received']);
})->withoutMiddleware(['csrf']);

// WhatsApp test routes (remove in production)
Route::get('/whatsapp/test', [WhatsAppController::class, 'test']);
Route::get('/whatsapp/test-api', [WhatsAppController::class, 'testApi']);

// Admin routes
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
    Route::resource('users', App\Http\Controllers\Admin\UserController::class);
    Route::post('/users/{user}/toggle-status', [App\Http\Controllers\Admin\UserController::class, 'toggleStatus'])->name('users.toggle-status');
    Route::get('/users/export', [App\Http\Controllers\Admin\UserController::class, 'export'])->name('users.export');
    
    Route::resource('exercises', App\Http\Controllers\Admin\ExerciseController::class);
    Route::post('/exercises/{exercise}/duplicate', [App\Http\Controllers\Admin\ExerciseController::class, 'duplicate'])->name('exercises.duplicate');
    Route::get('/exercises/export', [App\Http\Controllers\Admin\ExerciseController::class, 'export'])->name('exercises.export');
    
    Route::resource('sessions', App\Http\Controllers\Admin\SessionController::class);
    Route::resource('media', App\Http\Controllers\Admin\MediaController::class);
    Route::get('/media/upload', [App\Http\Controllers\Admin\MediaController::class, 'upload'])->name('media.upload');
    Route::delete('/media/selfie/{selfie}', [App\Http\Controllers\Admin\MediaController::class, 'destroySelfie'])->name('media.selfie.destroy');
    
    Route::get('/reports', [App\Http\Controllers\Admin\ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/generate', [App\Http\Controllers\Admin\ReportController::class, 'generate'])->name('reports.generate');
    
    Route::get('/analytics', [App\Http\Controllers\Admin\AnalyticsController::class, 'index'])->name('analytics.index');
    
    Route::get('/settings', [App\Http\Controllers\Admin\SettingController::class, 'index'])->name('settings.index');
    Route::post('/settings/update', [App\Http\Controllers\Admin\SettingController::class, 'update'])->name('settings.update');
    
    Route::get('/logs', [App\Http\Controllers\Admin\LogController::class, 'index'])->name('logs.index');
    Route::post('/logs/clear', [App\Http\Controllers\Admin\LogController::class, 'clear'])->name('logs.clear');
    Route::get('/logs/download', [App\Http\Controllers\Admin\LogController::class, 'download'])->name('logs.download');
    
    Route::get('/integrations', [App\Http\Controllers\Admin\IntegrationController::class, 'index'])->name('integrations.index');
    Route::post('/integrations/test-whatsapp', [App\Http\Controllers\Admin\IntegrationController::class, 'testWhatsApp'])->name('integrations.test-whatsapp');
    Route::post('/integrations/test-baileys', [App\Http\Controllers\Admin\IntegrationController::class, 'testBaileys'])->name('integrations.test-baileys');
    Route::post('/integrations/test-storage', [App\Http\Controllers\Admin\IntegrationController::class, 'testStorage'])->name('integrations.test-storage');
    Route::post('/integrations/test-database', [App\Http\Controllers\Admin\IntegrationController::class, 'testDatabase'])->name('integrations.test-database');
    
    Route::get('/feedback', [App\Http\Controllers\Admin\FeedbackController::class, 'index'])->name('feedback.index');
    Route::get('/feedback/{feedback}', [App\Http\Controllers\Admin\FeedbackController::class, 'show'])->name('feedback.show');
    Route::post('/feedback/{feedback}/respond', [App\Http\Controllers\Admin\FeedbackController::class, 'respond'])->name('feedback.respond');
    Route::get('/feedback/export', [App\Http\Controllers\Admin\FeedbackController::class, 'export'])->name('feedback.export');
    
    // Notifications
    Route::resource('notifications', App\Http\Controllers\Admin\NotificationController::class);
    Route::post('/notifications/{notification}/mark-read', [App\Http\Controllers\Admin\NotificationController::class, 'markAsRead'])->name('notifications.mark-read');
    Route::post('/notifications/mark-all-read', [App\Http\Controllers\Admin\NotificationController::class, 'markAllAsRead'])->name('notifications.mark-all-read');
    Route::post('/notifications/{notification}/retry', [App\Http\Controllers\Admin\NotificationController::class, 'retry'])->name('notifications.retry');
    Route::post('/notifications/bulk-action', [App\Http\Controllers\Admin\NotificationController::class, 'bulkAction'])->name('notifications.bulk-action');
    Route::get('/notifications/export', [App\Http\Controllers\Admin\NotificationController::class, 'export'])->name('notifications.export');
});

// User Portal routes
Route::prefix('me')->name('portal.')->group(function () {
    Route::get('/', [App\Http\Controllers\Portal\UserPortalController::class, 'dashboard'])->name('dashboard');
    Route::get('/profile', [App\Http\Controllers\Portal\UserPortalController::class, 'profile'])->name('profile');
    Route::post('/profile', [App\Http\Controllers\Portal\UserPortalController::class, 'updateProfile'])->name('profile.update');
    Route::get('/progress', [App\Http\Controllers\Portal\UserPortalController::class, 'progress'])->name('progress');
});
