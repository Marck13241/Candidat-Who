<?php

use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AuditTrailController;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\RunningSkController;
use App\Http\Controllers\CurrentSKController;
use App\Http\Controllers\ReportsController;

use Illuminate\Support\Facades\Route;

Route::middleware(['auth:admin', 'is_admin'])->group(function () {
    // Reports route
    Route::get('/reports', [ReportsController::class, 'index'])->name('admin.reports.index');

    // Audit Trail routes
    Route::get('/audit-trail', [AuditTrailController::class, 'index'])->name('admin.audit-trail.index');
    Route::get('/audit-trail/{log}', [AuditTrailController::class, 'show'])->name('admin.audit-trail.show');
});



