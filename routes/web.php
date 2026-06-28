<?php

use App\Http\Controllers\Admin\VenueController as AdminVenueController;
use App\Http\Controllers\Admin\EventController as AdminEventController;
use App\Http\Controllers\Admin\TiketController as AdminTiketController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\CheckinController as AdminCheckinController;
use App\Http\Controllers\Admin\VoucherController as AdminVoucherController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\HeroController as AdminHeroController;
use App\Http\Controllers\User\EventController as UserEventController;
use App\Http\Controllers\User\CartController;
use App\Http\Controllers\User\VoucherController as UserVoucherController;
use App\Http\Controllers\AttendeeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\OrderDetailController;
use App\Http\Controllers\TiketController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VenueController;
use App\Http\Controllers\VoucherController;
use Illuminate\Support\Facades\Route;

use App\Models\Event;
use App\Models\HeroSection;
use Illuminate\Support\Str;
Route::get('/', function () {
    $events = Event::with('venue')
        ->where('tanggal', '>=', now()->toDateString())
        ->orderBy('tanggal', 'asc')
        ->take(4)
        ->get();
    $activeHero = HeroSection::active()->first();
    return view('welcome', compact('events', 'activeHero'));
});

// Auth Routes
Route::prefix('222/auth')->group(function () {
    Route::get('/', function() {
        return redirect()->route('auth.showLogin');
    });
    Route::get('/login', [AuthController::class, 'showLogin'])->name('auth.showLogin')->middleware('guest');
    Route::post('/login', [AuthController::class, 'login'])->name('auth.login')->middleware('guest');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('auth.showRegister')->middleware('guest');
    Route::post('/register', [AuthController::class, 'register'])->name('auth.register')->middleware('guest');
    Route::post('/logout', [AuthController::class, 'logout'])->name('auth.logout')->middleware('auth.session');
});

Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard')->middleware('auth.session');

// Protected Routes
Route::middleware('auth.session')->group(function () {
    // Admin Routes
    Route::middleware('role:admin')->group(function () {
        Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');

        // Admin Hero Section CRUD
        Route::resource('admin/heros', AdminHeroController::class, ['names' => 'admin.heros']);

        // Admin Venue CRUD
        Route::resource('admin/venues', AdminVenueController::class, ['names' => 'admin.venues']);

        // Admin Event CRUD
        Route::resource('admin/events', AdminEventController::class, ['names' => 'admin.events']);

        // Admin Tiket CRUD
        Route::resource('admin/tikets', AdminTiketController::class, ['names' => 'admin.tikets']);

        // Admin Order Management
        Route::get('/admin/orders', [AdminOrderController::class, 'index'])->name('admin.orders.index');
        Route::get('/admin/orders/{orderId}', [AdminOrderController::class, 'show'])->name('admin.orders.show');
        Route::post('/admin/orders/{orderId}/status', [AdminOrderController::class, 'updateStatus'])->name('admin.orders.updateStatus');
        Route::get('/admin/orders/{orderId}/export', [AdminOrderController::class, 'export'])->name('admin.orders.export');
        Route::get('/admin/orders/stats/overview', [AdminOrderController::class, 'statistics'])->name('admin.orders.statistics');

        // Admin Check-in Management
        Route::get('/admin/checkin', [AdminCheckinController::class, 'index'])->name('admin.checkin.index');
        Route::post('/admin/checkin/validate', [AdminCheckinController::class, 'validate'])->name('admin.checkin.validate');
        Route::get('/admin/checkin/stats', [AdminCheckinController::class, 'statistics'])->name('admin.checkin.statistics');

        // Admin Voucher CRUD
        Route::resource('admin/vouchers', AdminVoucherController::class, ['names' => 'admin.vouchers']);

        // Admin Reports
        Route::get('/admin/reports', [AdminReportController::class, 'index'])->name('admin.reports.index');
        Route::get('/admin/reports/export/excel', [AdminReportController::class, 'exportExcel'])->name('admin.reports.export.excel');
        Route::get('/admin/reports/export/pdf', [AdminReportController::class, 'exportPdf'])->name('admin.reports.export.pdf');
    });

    // User Routes
    Route::middleware('role:user')->group(function () {
        Route::get('/user/dashboard', function () {
            return view('222.user.dashboard');
        })->name('user.dashboard');

        // User Event Routes
    Route::get('/user/events', [UserEventController::class, 'index'])->name('user.events.index');
    Route::get('/user/events/{id}', [UserEventController::class, 'show'])->name('user.events.show');

    // Route download tiket user
    Route::get('/user/tickets/{id}/download', [\App\Http\Controllers\User\TicketController::class, 'download'])
        ->middleware(['auth.session', 'role:user'])
        ->name('user.tickets.download');

        // User Order Routes
        Route::get('/user/events/{eventId}/checkout', [CartController::class, 'checkout'])->name('user.events.checkout');
        Route::post('/user/events/{eventId}/orders', [CartController::class, 'store'])->name('user.orders.store');
        Route::post('/user/orders/{orderId}/pay', [CartController::class, 'pay'])->name('user.orders.pay');
        Route::get('/user/orders/{orderId}/success', [CartController::class, 'success'])->name('user.orders.success');
        Route::get('/user/orders', [CartController::class, 'index'])->name('user.orders.index');
        Route::get('/user/orders/{orderId}', [CartController::class, 'show'])->name('user.orders.show');
        Route::delete('/user/orders/{orderId}', [CartController::class, 'destroy'])->name('user.orders.destroy');
        Route::get('/user/tickets', [CartController::class, 'tickets'])->name('user.tickets.index');

        // Voucher Routes
        Route::get('/user/vouchers', [UserVoucherController::class, 'index'])->name('user.vouchers.index');
        Route::post('/user/voucher/validate', [UserVoucherController::class, 'validate'])->name('user.voucher.validate');
    });
    // Petugas Routes
    Route::middleware('role:petugas')->group(function () {
        Route::get('/petugas/dashboard', [App\Http\Controllers\Petugas\CheckinController::class, 'dashboard'])->name('petugas.dashboard');
        Route::get('/petugas/scan', [App\Http\Controllers\Petugas\CheckinController::class, 'scan'])->name('petugas.scan');
        Route::get('/petugas/scan/stats', [App\Http\Controllers\Petugas\CheckinController::class, 'statistics'])->name('petugas.scan.stats');
        Route::post('/petugas/scan/validate', [App\Http\Controllers\Petugas\CheckinController::class, 'validateScan'])->name('petugas.scan.validate');
        Route::get('/petugas/checkin', [App\Http\Controllers\Petugas\CheckinController::class, 'index'])->name('petugas.checkin.index');
        Route::post('/petugas/checkin/{id}/process', [App\Http\Controllers\Petugas\CheckinController::class, 'processCheckin'])->name('petugas.checkin.process');
        Route::get('/petugas/attendance', [App\Http\Controllers\Petugas\CheckinController::class, 'attendance'])->name('petugas.attendance');
    });
});

Route::apiResources([
    'users' => UserController::class,
    'venue' => VenueController::class,
    'event' => EventController::class,
    'tiket' => TiketController::class,
    'voucher' => VoucherController::class,
    'orders' => OrderController::class,
    'order-detail' => OrderDetailController::class,
    'attendee' => AttendeeController::class,
]);
