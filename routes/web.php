<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\WorkerProfileController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\WorkerController;
use Illuminate\Support\Facades\Route;

// ─── Public ──────────────────────────────────────────────────────────────────
Route::get('/', function () {
    // Redirect authenticated users to their dashboard so they are never stuck
    // on the landing page while logged in (which would cause the guest middleware
    // on POST /login to redirect them back here in a loop).
    if (auth()->check()) {
        $user = auth()->user();
        return match ($user->role) {
            'admin'  => redirect()->route('admin.dashboard'),
            'worker' => $user->status === 'pending'
                ? redirect()->route('worker.pending')
                : redirect()->route('worker.dashboard'),
            default  => redirect()->route('client.home'),
        };
    }

    $approvedWorkerQuery = fn ($q) => $q
        ->where('status', 'active')
        ->whereHas('workerApproval', fn ($qa) => $qa->where('status', 'approved'));

    $categories = \App\Models\ServiceCategory::withCount([
        'services' => fn ($q) => $q->where('is_available', true)
            ->whereHas('worker', $approvedWorkerQuery),
    ])->get();

    $popularServices = \App\Models\Service::with(['worker.workerProfile', 'category'])
        ->withCount('bookings')
        ->where('is_available', true)
        ->where('status', 'approved')
        ->whereHas('worker', $approvedWorkerQuery)
        ->orderByDesc('bookings_count')
        ->take(9)
        ->get();

    $featuredWorkers = \App\Models\User::where('role', 'worker')
        ->where('status', 'active')
        ->whereHas('workerApproval', fn ($qa) => $qa->where('status', 'approved'))
        ->with(['workerProfile', 'services.category'])
        ->withCount(['bookingsAsWorker as completed_count' => fn ($q) => $q->where('status', 'completed')])
        ->orderByDesc('completed_count')
        ->take(6)
        ->get();

    $testimonials = \App\Models\Review::with(['client', 'booking.service.worker.workerProfile'])
        ->where('rating', '>=', 4)
        ->whereNotNull('comment')
        ->where('comment', '!=', '')
        ->latest()
        ->take(6)
        ->get();

    return view('landing-page', compact('categories', 'popularServices', 'featuredWorkers', 'testimonials'));
})->name('home');

// ─── Auth ────────────────────────────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    // GET /login so auth-middleware redirects open the modal instead of 405
    Route::get('/login', fn () => redirect('/')->with('auth_modal', 'login'))->name('login');

    Route::post('/login',                    [AuthController::class, 'login'])->name('login.submit');
    Route::post('/register',                 [AuthController::class, 'register'])->name('register');
    Route::post('/forgot-password',          [AuthController::class, 'sendResetLink'])->name('password.email');
    Route::get('/reset-password/{token}',    [AuthController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password',           [AuthController::class, 'resetPassword'])->name('password.update');
    Route::get('/password-reset-sent', fn () => view('auth.password-reset-sent'))->name('auth.password.sent');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// ─── Worker ──────────────────────────────────────────────────────────────────
Route::middleware(['auth', 'role:worker'])->prefix('worker')->name('worker.')->group(function () {
    Route::get('/pending', fn () => view('auth.worker-pending'))->name('pending');
    Route::get('/complete-profile',  [WorkerProfileController::class, 'showCompleteProfile'])->name('complete-profile');
    Route::post('/complete-profile', [WorkerProfileController::class, 'storeCompleteProfile'])->name('complete-profile.store');

    Route::get('/dashboard', [WorkerController::class, 'dashboard'])->name('dashboard');
    Route::get('/bookings',  [WorkerController::class, 'bookings'])->name('bookings');
    Route::get('/messages',  [WorkerController::class, 'messages'])->name('messages');
    Route::get('/clients',   [WorkerController::class, 'clients'])->name('clients');
    Route::get('/calendar',  [WorkerController::class, 'calendar'])->name('calendar');
    Route::get('/profile',   [WorkerController::class, 'profile'])->name('profile');

    // Booking management
    Route::post('/bookings/{booking}/accept',   [BookingController::class, 'accept'])->name('bookings.accept');
    Route::post('/bookings/{booking}/reject',   [BookingController::class, 'reject'])->name('bookings.reject');
    Route::post('/bookings/{booking}/complete', [BookingController::class, 'complete'])->name('bookings.complete');

    // Service CRUD
    Route::post('/services',             [ServiceController::class, 'store'])->name('services.store');
    Route::put('/services/{service}',    [ServiceController::class, 'update'])->name('services.update');
    Route::delete('/services/{service}', [ServiceController::class, 'destroy'])->name('services.destroy');

    // Messaging
    Route::post('/messages/send', [MessageController::class, 'store'])->name('messages.send');

    // Profile
    Route::post('/profile/update',          [ProfileController::class, 'updateWorker'])->name('profile.update');
    Route::post('/profile/change-password', [ProfileController::class, 'changePassword'])->name('profile.password');

    // Calendar tasks
    Route::post('/calendar/tasks', [WorkerController::class, 'storeTask'])->name('calendar.tasks.store');

    // Reports
    Route::post('/reports', [ReportController::class, 'store'])->name('reports.store');
});

// ─── Client ──────────────────────────────────────────────────────────────────
Route::middleware(['auth', 'role:client'])->prefix('client')->name('client.')->group(function () {
    Route::get('/home',     [ClientController::class, 'home'])->name('home');
    Route::get('/profile',  [ClientController::class, 'profile'])->name('profile');
    Route::get('/bookings', [ClientController::class, 'bookings'])->name('bookings');
    Route::get('/services', [ClientController::class, 'services'])->name('services');
    Route::get('/messages', [ClientController::class, 'messages'])->name('messages');

    // Booking actions
    Route::post('/bookings',                    [BookingController::class, 'store'])->name('bookings.store');
    Route::post('/bookings/{booking}/cancel',   [BookingController::class, 'cancel'])->name('bookings.cancel');
    Route::post('/bookings/{booking}/review',   [ReviewController::class, 'store'])->name('bookings.review');

    // Messaging
    Route::post('/messages/send', [MessageController::class, 'store'])->name('messages.send');

    // Profile
    Route::post('/profile/update',          [ProfileController::class, 'updateClient'])->name('profile.update');
    Route::post('/profile/change-password', [ProfileController::class, 'changePassword'])->name('profile.password');

    // Reports
    Route::post('/reports', [ReportController::class, 'store'])->name('reports.store');

    // Worker profile API (for service-card modal)
    Route::get('/workers/{worker}/profile', [ClientController::class, 'workerProfile'])->name('workers.profile');
});

// ─── Admin ───────────────────────────────────────────────────────────────────
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/approval',  [AdminController::class, 'approval'])->name('approval');
    Route::get('/users',     [AdminController::class, 'users'])->name('users');
    Route::get('/reports',   [AdminController::class, 'reports'])->name('reports');

    // Worker approval
    Route::post('/workers/{user}/approve', [AdminController::class, 'approveWorker'])->name('workers.approve');
    Route::post('/workers/{user}/reject',  [AdminController::class, 'rejectWorker'])->name('workers.reject');

    // Service listing moderation
    Route::get('/listings',                              [AdminController::class, 'listings'])->name('listings');
    Route::post('/listings/{service}/approve',           [AdminController::class, 'approveListing'])->name('listings.approve');
    Route::post('/listings/{service}/reject',            [AdminController::class, 'rejectListing'])->name('listings.reject');

    // User management
    Route::post('/users/{user}/warn',              [AdminController::class, 'warnUser'])->name('users.warn');
    Route::post('/users/{user}/suspend',           [AdminController::class, 'suspendUser'])->name('users.suspend');
    Route::post('/users/{user}/unsuspend',         [AdminController::class, 'unsuspendUser'])->name('users.unsuspend');
    Route::delete('/users/{user}',                 [AdminController::class, 'deleteUser'])->name('users.delete');

    // Listing moderation — takedown
    Route::post('/listings/{service}/takedown', [AdminController::class, 'takedownListing'])->name('listings.takedown');

    // Reports
    Route::post('/reports/{report}/resolve', [AdminController::class, 'resolveReport'])->name('reports.resolve');

    // Admin profile
    Route::get('/profile',                    [AdminController::class, 'adminProfile'])->name('profile');
    Route::post('/profile/update',            [AdminController::class, 'adminProfileUpdate'])->name('profile.update');
    Route::post('/profile/change-password',   [AdminController::class, 'adminPasswordChange'])->name('profile.password');
});
