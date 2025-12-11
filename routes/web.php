<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\User\AuthController;
use App\Http\Controllers\Auth\AuthController as MainAuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ObjectivesController;
use App\Http\Controllers\BrgyOfficialController;
use App\Http\Controllers\RunningOfficialController;
use App\Http\Controllers\CurrentSkController;
use App\Http\Controllers\RunningSkController;
use App\Http\Controllers\AddOfficialController;
use App\Http\Controllers\CandidateController;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\RoleTestController;
use App\Http\Controllers\VerificationController;
use App\Http\Controllers\CredentialProofController;
use App\Http\Controllers\NotificationController;

// -----------------------------------
// Public Routes
// -----------------------------------

// Landing & Objectives
Route::get('/', [MainAuthController::class, 'landing'])->name('landing');
Route::get('/landing', [MainAuthController::class, 'landing'])->name('landing.page');
Route::get('/auth/status', [MainAuthController::class, 'checkAuthStatus'])->name('auth.status');
Route::post('/auth/logout', [MainAuthController::class, 'logout'])->name('auth.logout');
Route::get('/objectives', [ObjectivesController::class, 'show'])->name('objectives.show');

// Public Officials
Route::get('/brgyofficials', [BrgyOfficialController::class, 'index'])->name('brgyofficials.index');
Route::get('/brgyofficials/{id}', [BrgyOfficialController::class, 'show'])->whereNumber('id')->name('brgyofficials.show');
Route::get('/runningofficials', [RunningOfficialController::class, 'index'])->name('runningofficials.index');
Route::get('/runningofficials/{runningofficial}', [RunningOfficialController::class, 'show'])->whereNumber('runningofficial')->name('runningofficials.show');
Route::get('/currentsk', [CurrentSkController::class, 'index'])->name('currentsk.index');
Route::get('/currentsk/{currentsk}', [CurrentSkController::class, 'show'])->name('currentsk.show');
Route::get('/runningsk', [RunningSkController::class, 'index'])->name('runningsk.index');
Route::get('/runningsk/{runningsk}', [RunningSkController::class, 'show'])->name('runningsk.show');

// Public Search
Route::get('/search', [CandidateController::class, 'index'])->name('search');
Route::get('/candidates/compare', [CandidateController::class, 'compare'])->name('candidates.compare');
Route::post('/candidates/compare', [CandidateController::class, 'compare'])->name('candidates.compare.post');

// Public Feedback
Route::get('/feedback', [FeedbackController::class, 'index'])->name('feedback.index');
Route::get('/feedback/create', [FeedbackController::class, 'create'])->name('feedback.create');
Route::post('/feedback', [FeedbackController::class, 'store'])->name('feedback.store');
Route::post('/poll/vote', [FeedbackController::class, 'votePoll'])->name('poll.vote');
Route::get('/polls', [FeedbackController::class, 'polls'])->name('polls');
Route::get('/feedback/browse', [FeedbackController::class, 'index'])->name('feedback.browse');
Route::get('/feedback/general', [FeedbackController::class, 'index'])->name('feedback.general');
Route::get('/api/feedback/{type}/{id}', [FeedbackController::class, 'getFeedback'])->name('api.feedback.get');
Route::get('/api/feedback/{type}/{id}/stats', [FeedbackController::class, 'getStats'])->name('api.feedback.stats');

// Legal Pages
Route::get('/terms', function () { return view('legal.terms'); })->name('legal.terms');
Route::get('/privacy', function () { return view('legal.privacy'); })->name('legal.privacy');

// -----------------------------------
// Admin Authentication
// -----------------------------------
Route::get('/admin/login', [AdminAuthController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login.submit');
Route::get('/admin/register', [AdminAuthController::class, 'showRegisterForm'])->name('admin.register');
Route::post('/admin/register', [AdminAuthController::class, 'register'])->name('admin.register.submit');
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

// -----------------------------------
// Admin Routes (Protected)
// -----------------------------------
Route::prefix('admin')
    ->middleware(['auth:admin', 'is_admin'])
    ->as('admin.')
    ->group(function () {

        // Dashboard
        Route::get('/home', [AdminController::class, 'index'])->name('home');

        // Profile
        Route::get('/profile', [AdminController::class, 'profile'])->name('profile');
        Route::get('/profile/edit', [AdminController::class, 'edit'])->name('profile.edit');
        Route::put('/profile/update', [AdminController::class, 'updateProfile'])->name('profile.update');

        // Barangay Officials
        Route::resource('brgyofficials', BrgyOfficialController::class);
        Route::get('/brgyofficials/{brgyofficial}', [BrgyOfficialController::class, 'show'])->name('brgyofficials.show');
        Route::get('brgyofficials-print', [BrgyOfficialController::class, 'printList'])->name('brgyofficials.print');

        // Running Officials
        Route::resource('runningofficials', RunningOfficialController::class);
        Route::post('runningofficials/{runningofficial}/mark-winner', [RunningOfficialController::class, 'markAsWinner'])->name('runningofficials.mark-winner');
        Route::get('runningofficials-print', [RunningOfficialController::class, 'printList'])->name('runningofficials.print');

        // Current SK Officials
        Route::resource('currentsk', CurrentSkController::class);
        Route::post('currentsk/{currentsk}/mark-winner', [CurrentSkController::class, 'markAsWinner'])->name('currentsk.mark-winner');
        Route::get('currentsk-print', [CurrentSkController::class, 'printList'])->name('currentsk.print');

        // Running SK Officials
        Route::resource('runningsk', RunningSkController::class);
        Route::get('runningsk-print', [RunningSkController::class, 'printList'])->name('runningsk.print');
        Route::post('runningsk/{runningsk}/mark-winner', [RunningSkController::class, 'markAsWinner'])->name('runningsk.mark-winner');

        // Add Officials
        Route::resource('addofficials', AddOfficialController::class);

        // Candidates
        Route::get('/candidates', [CandidateController::class, 'index'])->name('candidates.index');
        Route::get('/candidates/compare', [CandidateController::class, 'compare'])->name('candidates.compare');
        Route::post('/candidates/compare', [CandidateController::class, 'compare'])->name('candidates.compare.post');

        // Feedback (Admin)
Route::resource('feedback', FeedbackController::class)->names('feedback');
Route::post('feedback/{id}/verify', [FeedbackController::class, 'verify'])->name('feedback.verify');


        // General Feedback
        Route::get('general-feedback', [FeedbackController::class, 'generalIndex'])->name('general-feedback.index');
        Route::get('general-feedback/{id}', [FeedbackController::class, 'showGeneral'])->name('general-feedback.show');
        Route::post('general-feedback/{id}/verify', [FeedbackController::class, 'generalVerify'])->name('general-feedback.verify');
        Route::delete('general-feedback/{id}', [FeedbackController::class, 'destroy'])->name('general-feedback.destroy');

        // Projects
        Route::resource('projects', \App\Http\Controllers\ProjectController::class);

        // Polls
        Route::resource('polls', \App\Http\Controllers\PollController::class);

        // Audit Trail
        Route::get('/audit-trail', [\App\Http\Controllers\AuditTrailController::class, 'index'])->name('audit-trail.index');
        Route::get('/audit-trail/{log}', [\App\Http\Controllers\AuditTrailController::class, 'show'])->name('audit-trail.show');
        Route::prefix('verifications')->as('verifications.')->group(function () {
            // Users
            Route::get('/users', [VerificationController::class, 'userVerifications'])->name('users');
            Route::get('/users/{user}', [VerificationController::class, 'showUserVerification'])->name('user.show');
            Route::patch('/users/{user}/approve', [VerificationController::class, 'approveUser'])->name('user.approve');
            Route::patch('/users/{user}/reject', [VerificationController::class, 'rejectUser'])->name('user.reject');

            // Admins
            Route::get('/admins', [VerificationController::class, 'adminVerifications'])->name('admins');
            Route::get('/admins/{admin}', [VerificationController::class, 'showAdminVerification'])->name('admin.show');
            Route::patch('/admins/{admin}/approve', [VerificationController::class, 'approveAdmin'])->name('admin.approve');
            Route::patch('/admins/{admin}/reject', [VerificationController::class, 'rejectAdmin'])->name('admin.reject');

            // View & Download ID Documents
            Route::get('/view/{type}/{id}', [VerificationController::class, 'viewIdDocument'])->name('view');
            Route::get('/download/{type}/{id}', [VerificationController::class, 'downloadIdDocument'])->name('download');
        });

        // Credential Proofs (Superadmin)
        Route::prefix('credential-proofs')->as('credential-proofs.')->group(function () {
            Route::get('/', [CredentialProofController::class, 'index'])->name('index');
            Route::post('/', [CredentialProofController::class, 'store'])->name('store');
            Route::get('/{id}', [CredentialProofController::class, 'show'])->name('show');
            Route::get('/{id}/edit', [CredentialProofController::class, 'edit'])->name('edit');

            // ✅ Approve & Reject
            Route::put('/{id}/approve', [CredentialProofController::class, 'approve'])->name('approve');
            Route::put('/{id}/reject', [CredentialProofController::class, 'reject'])->name('reject');

            // Approve latest proof
            Route::post('/approve-latest', [CredentialProofController::class, 'approveLatest'])->name('approve-latest');

            // Generic update route
            Route::put('/{id}', [CredentialProofController::class, 'update'])->name('update');

            // ✅ Archive and Restore routes
            Route::put('/{id}/archive', [CredentialProofController::class, 'archive'])->name('archive');
            Route::put('/{id}/restore', [CredentialProofController::class, 'restore'])->name('restore');

            // Delete route
            Route::delete('/{id}', [CredentialProofController::class, 'destroy'])->name('destroy');

            // Download document
            Route::get('/{id}/download', [CredentialProofController::class, 'download'])->name('download');

            // ✅ Bulk actions
            Route::post('bulk-archive', [CredentialProofController::class, 'bulkArchive'])
                ->name('bulk-archive');

            Route::post('bulk-delete', [CredentialProofController::class, 'bulkDelete'])
                ->name('bulk-delete');
        });

        // Admin "set remember" (optional)
        Route::get('/set-remember', [AdminAuthController::class, 'setRemember'])->name('set-remember');
    });

// -----------------------------------
// User Authentication
// -----------------------------------
Route::get('/user/login', [AuthController::class, 'showLoginForm'])->name('user.login');
Route::post('/user/login', [AuthController::class, 'login'])->name('user.login.submit');
Route::get('/user/register', [AuthController::class, 'showRegisterForm'])->name('user.register');
Route::post('/user/register', [AuthController::class, 'register'])->name('user.register.submit');
Route::match(['get', 'post'], '/user/logout', [AuthController::class, 'logout'])->name('user.logout');

// User Routes (protected)
Route::prefix('user')->middleware(['auth:web', 'is_user'])->group(function () {
    Route::get('/home', [UserController::class, 'index'])->name('user.home');
    Route::get('/profile/edit', [UserController::class, 'editProfile'])->name('user.profile.edit');
    Route::put('/profile/update', [UserController::class, 'updateProfile'])->name('user.profile.update');
    Route::get('/set-remember', [AuthController::class, 'setRemember'])->name('user.set-remember');

    // Projects
    Route::get('/projects', [\App\Http\Controllers\ProjectController::class, 'index'])->name('user.projects.index');
    Route::get('/projects/{project}', [\App\Http\Controllers\ProjectController::class, 'show'])->name('user.projects.show');
});

// -----------------------------------
// Role Testing (Dev)
// -----------------------------------
Route::prefix('test-roles')->group(function () {
    Route::get('/api', [RoleTestController::class, 'testRoles'])->name('test.roles.api');
    Route::get('/info', [RoleTestController::class, 'showRoleInfo'])->name('test.roles.info');
    Route::get('/admin-only', [RoleTestController::class, 'adminOnly'])->name('test.roles.admin');
    Route::get('/user-only', [RoleTestController::class, 'userOnly'])->name('test.roles.user');
});

// -----------------------------------
// Notification Routes (API)
// -----------------------------------
Route::middleware(['auth:admin'])->group(function () {
    Route::get('/api/notifications', [NotificationController::class, 'index'])->name('api.notifications.index');
    Route::get('/api/notifications/unread-count', [NotificationController::class, 'getUnreadCount'])->name('api.notifications.unread-count');
    Route::get('/api/notifications/recent', [NotificationController::class, 'getRecent'])->name('api.notifications.recent');
    Route::patch('/api/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('api.notifications.mark-read');
    Route::patch('/api/notifications/mark-all-read', [NotificationController::class, 'markAllAsRead'])->name('api.notifications.mark-all-read');
});

Route::middleware(['auth:web'])->group(function () {
    Route::get('/api/user/notifications', [NotificationController::class, 'index'])->name('api.user.notifications.index');
    Route::get('/api/user/notifications/unread-count', [NotificationController::class, 'getUnreadCount'])->name('api.user.notifications.unread-count');
    Route::get('/api/user/notifications/recent', [NotificationController::class, 'getRecent'])->name('api.user.notifications.recent');
    Route::patch('/api/user/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('api.user.notifications.mark-read');
    Route::patch('/api/user/notifications/mark-all-read', [NotificationController::class, 'markAllAsRead'])->name('api.user.notifications.mark-all-read');
});
