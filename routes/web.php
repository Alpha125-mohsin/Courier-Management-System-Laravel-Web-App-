<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\AgentController;
use App\Http\Controllers\Admin\CourierController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Agent\AgentDashboardController;
use App\Http\Controllers\Agent\AgentCourierController;
use App\Http\Controllers\User\UserController;
use App\Http\Controllers\User\TrackingController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Public Routes
Route::get('/', function () {
    return view('welcome');
});

Route::get('/track', [TrackingController::class, 'track'])->name('track');
Route::post('/track', [TrackingController::class, 'trackCourier'])->name('track.courier');
Route::post('/quick-track', [TrackingController::class, 'quickTrack'])->name('quick.track');

// Auth Routes
Auth::routes(['register' => true]);

// Admin Routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // Profile
    Route::get('/profile', [AdminController::class, 'profile'])->name('profile');
    Route::put('/profile', [AdminController::class, 'updateProfile'])->name('profile.update');
    Route::put('/password', [AdminController::class, 'changePassword'])->name('password.update');

    // Agents Management
    Route::resource('agents', AgentController::class);

    // Couriers Management
    Route::resource('couriers', CourierController::class);
    Route::post('/couriers/{id}/status', [CourierController::class, 'updateStatus'])->name('couriers.status.update');

    // Customers Management
    Route::resource('customers', CustomerController::class);

    // Reports
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::post('/reports/generate', [ReportController::class, 'generate'])->name('reports.generate');
    Route::get('/reports/daily-summary', [ReportController::class, 'dailySummary'])->name('reports.daily');
    Route::get('/reports/branch-performance', [ReportController::class, 'branchPerformance'])->name('reports.branch.performance');
});

// Agent Routes
Route::middleware(['auth', 'agent'])->prefix('agent')->name('agent.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [AgentDashboardController::class, 'dashboard'])->name('dashboard');
   Route::put('/profile/password', [AgentDashboardController::class, 'updatePassword'])->name('password.update');
    // Profile
    Route::get('/profile', [AgentDashboardController::class, 'profile'])->name('profile');
    Route::put('/profile', [AgentDashboardController::class, 'updateProfile'])->name('profile.update');

    // Couriers
    Route::get('/couriers', [AgentCourierController::class, 'index'])->name('couriers.index');
    Route::get('/couriers/create', [AgentCourierController::class, 'create'])->name('couriers.create');
    Route::post('/couriers', [AgentCourierController::class, 'store'])->name('couriers.store');
    Route::get('/couriers/{id}', [AgentCourierController::class, 'show'])->name('couriers.show');
    Route::post('/couriers/{id}/status', [AgentCourierController::class, 'updateStatus'])->name('couriers.status.update');

    // Branch Report
    Route::get('/branch-report', [AgentCourierController::class, 'branchReport'])->name('branch.report');

    // Branch Couriers
    Route::get('/branch-couriers', [AgentDashboardController::class, 'branchCouriers'])->name('branch.couriers');
});

// User Routes
Route::middleware(['auth', 'user'])->prefix('user')->name('user.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [UserController::class, 'dashboard'])->name('dashboard');
Route::get('/my-couriers', [UserController::class, 'myCouriers'])->name('my-couriers');
  Route::get('/courier/{id}/details', [UserController::class, 'courierDetails'])->name('courier.details');
    Route::get('/courier/{id}/print', [UserController::class, 'printDetails'])->name('print-details');
    // Profile
    Route::get('/profile', [UserController::class, 'profile'])->name('profile');
    Route::put('/profile', [UserController::class, 'updateProfile'])->name('profile.update');
 Route::post('/change-password', [UserController::class, 'changePassword'])
        ->name('password.change');
    // My Couriers
    Route::get('/my-couriers', [UserController::class, 'myCouriers'])->name('couriers');

    // Print
    Route::get('/print/{tracking_no}', [TrackingController::class, 'printDetails'])->name('print');
});

// Home Route (Redirect based on role)
Route::get('/home', function () {
    $user = auth()->user();

    if (!$user) {
        return redirect('/login');
    }

    switch ($user->role) {
        case 'admin':
            return redirect()->route('admin.dashboard');
        case 'agent':
            return redirect()->route('agent.dashboard');
        case 'user':
            return redirect()->route('user.dashboard');
        default:
            return redirect('/login');
    }
})->name('home');
