<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Frontend\HomeController;

// Frontend home page
Route::get('/home', [HomeController::class, 'index'])->name('home');

// Frontend event detail
Route::get('/events/{id}', [\App\Http\Controllers\Frontend\EventController::class, 'show'])
    ->name('events.show');

// Frontend checkout routes
Route::middleware('auth')->group(function () {
    Route::get('/checkout/{eventId}/{ticketTypeId}', [\App\Http\Controllers\Frontend\CheckoutController::class, 'show'])
        ->name('checkout.show');
    Route::post('/checkout', [\App\Http\Controllers\Frontend\CheckoutController::class, 'store'])
        ->name('checkout.store');
    Route::get('/checkout/success/{orderId}', [\App\Http\Controllers\Frontend\CheckoutController::class, 'success'])
        ->name('checkout.success');
    Route::get('/orders/history', [\App\Http\Controllers\Frontend\CheckoutController::class, 'history'])
        ->name('orders.history');
});

// Temporary route for testing
Route::get('/test-success/{orderId}', function($orderId) {
    $order = \App\Models\Order::with(['event', 'ticketType'])->findOrFail($orderId);
    return view('frontend.checkout.success', compact('order'));
})->name('test.success');

// hanya bisa diakses tamu (belum login)
Route::middleware('guest')->group(function () {
    // Form login
    Route::get('/login', [LoginController::class, 'showLoginForm'])
         ->name('login');

    // Proses login
    Route::post('/login', [LoginController::class, 'login'])
         ->middleware('log.sensitive')
         ->name('login.submit');

    // Form register
    Route::get('/register', [LoginController::class, 'showRegisterForm'])
         ->name('register');

    // Proses register
    Route::post('/register', [LoginController::class, 'register'])
         ->middleware('log.sensitive')
         ->name('register.submit');
    
    // User Login Routes
    Route::get('/user/login', [\App\Http\Controllers\Frontend\UserAuthController::class, 'showLoginForm'])
         ->name('user.login');
    Route::post('/user/login', [\App\Http\Controllers\Frontend\UserAuthController::class, 'login'])
         ->middleware('log.sensitive')
         ->name('user.login.submit');
    
    // User Register Routes
    Route::get('/user/register', [\App\Http\Controllers\Frontend\UserAuthController::class, 'showRegisterForm'])
         ->name('user.register');
    Route::post('/user/register', [\App\Http\Controllers\Frontend\UserAuthController::class, 'register'])
         ->middleware('log.sensitive')
         ->name('user.register.submit');
    
    // Forgot Password Routes with OTP
    Route::get('/forgot-password', [\App\Http\Controllers\Auth\ForgotPasswordController::class, 'showLinkRequestForm'])
         ->name('password.request');
    
    Route::post('/forgot-password/send-otp', [\App\Http\Controllers\Auth\ForgotPasswordController::class, 'sendOTP'])
         ->name('password.sendOTP');
    
    Route::post('/forgot-password/verify-otp', [\App\Http\Controllers\Auth\ForgotPasswordController::class, 'verifyOTP'])
         ->name('password.verifyOTP');
    
    // Reset Password Routes (after OTP verification)
    Route::get('/reset-password/{token}', [\App\Http\Controllers\Auth\ResetPasswordController::class, 'showResetForm'])
         ->name('password.reset');
    
    Route::post('/reset-password', [\App\Http\Controllers\Auth\ResetPasswordController::class, 'reset'])
         ->name('password.update');
});

// Logout (method POST demi keamanan; pakai @csrf di form logout)
Route::post('/logout', [LoginController::class, 'logout'])
     ->middleware(['auth', 'log.sensitive'])
     ->name('logout');

// User Logout
Route::post('/user/logout', [\App\Http\Controllers\Frontend\UserAuthController::class, 'logout'])
     ->middleware(['auth', 'log.sensitive'])
     ->name('user.logout');



// Authenticated routes - Permission based access control
Route::middleware(['auth', 'log.sensitive'])->group(function () {
    // Profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->middleware('permission:edit profile')
        ->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])
        ->middleware('permission:edit profile')
        ->name('profile.update');
    
    // Additional profile routes
    Route::get('/profile/security', function() {
        return view('profile.security');
    })->name('profile.security');
    
    Route::get('/profile/settings', function() {
        return view('profile.settings');
    })->name('profile.settings');
    
    Route::get('/help', function() {
        return view('help.center');
    })->name('help.center');
    
    // Dashboard routes
    Route::get('/dashboard', [DashboardController::class, 'dashboard'])
        ->name('dashboard');
    
    // User management routes
    Route::get('/users', [UserController::class, 'index'])
        ->middleware('permission:view users')
        ->name('users.index');
    Route::get('/users/create', [UserController::class, 'create'])
        ->middleware('permission:create users')
        ->name('users.create');
    Route::post('/users', [UserController::class, 'store'])
        ->middleware('permission:create users')
        ->name('users.store');
    Route::get('/users/{user}', [UserController::class, 'show'])
        ->middleware('permission:view users')
        ->name('users.show');
    Route::get('/users/{user}/edit', [UserController::class, 'edit'])
        ->middleware('permission:edit users')
        ->name('users.edit');
    Route::put('/users/{user}', [UserController::class, 'update'])
        ->middleware('permission:edit users')
        ->name('users.update');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])
        ->middleware('permission:delete users')
        ->name('users.destroy');
    
    // Audit Log routes
    Route::get('/audit', [AuditLogController::class, 'index'])
        ->middleware('permission:view audit logs')
        ->name('audit.index');
    Route::get('/audit/{auditLog}', [AuditLogController::class, 'show'])
        ->middleware('permission:view audit logs')
        ->name('audit.show');
    Route::post('/audit/export', [AuditLogController::class, 'export'])
        ->middleware('permission:export audit logs')
        ->name('audit.export');
    
    // Role management routes
    Route::resource('roles', App\Http\Controllers\RoleController::class)
        ->middleware('permission:view roles');
    Route::get('/roles/{role}/edit', [App\Http\Controllers\RoleController::class, 'edit'])
        ->middleware('permission:edit roles')
        ->name('roles.edit');
    Route::put('/roles/{role}', [App\Http\Controllers\RoleController::class, 'update'])
        ->middleware('permission:edit roles')
        ->name('roles.update');
    Route::delete('/roles/{role}', [App\Http\Controllers\RoleController::class, 'destroy'])
        ->middleware('permission:delete roles')
        ->name('roles.destroy');
    
    // Permission management routes
    Route::resource('permissions', App\Http\Controllers\PermissionController::class)
        ->middleware('permission:view permissions');
    Route::get('/permissions/{permission}/edit', [App\Http\Controllers\PermissionController::class, 'edit'])
        ->middleware('permission:edit permissions')
        ->name('permissions.edit');
    Route::put('/permissions/{permission}', [App\Http\Controllers\PermissionController::class, 'update'])
        ->middleware('permission:edit permissions')
        ->name('permissions.update');
    Route::delete('/permissions/{permission}', [App\Http\Controllers\PermissionController::class, 'destroy'])
        ->middleware('permission:delete permissions')
        ->name('permissions.destroy');
    
    // Category management routes
    Route::get('/categories', [App\Http\Controllers\Event\KategoriController::class, 'index'])
        ->middleware('permission:view categories')
        ->name('categories.index');
    Route::get('/categories/create', [App\Http\Controllers\Event\KategoriController::class, 'create'])
        ->middleware('permission:create categories')
        ->name('categories.create');
    Route::post('/categories', [App\Http\Controllers\Event\KategoriController::class, 'store'])
        ->middleware('permission:create categories')
        ->name('categories.store');
    Route::get('/categories/{category}', [App\Http\Controllers\Event\KategoriController::class, 'show'])
        ->middleware('permission:view categories')
        ->name('categories.show');
    Route::get('/categories/{category}/edit', [App\Http\Controllers\Event\KategoriController::class, 'edit'])
        ->middleware('permission:edit categories')
        ->name('categories.edit');
    Route::put('/categories/{category}', [App\Http\Controllers\Event\KategoriController::class, 'update'])
        ->middleware('permission:edit categories')
        ->name('categories.update');
    Route::delete('/categories/{category}', [App\Http\Controllers\Event\KategoriController::class, 'destroy'])
        ->middleware('permission:delete categories')
        ->name('categories.destroy');
    
    // Event management routes
    Route::get('/events', [App\Http\Controllers\Event\DaftarEventController::class, 'index'])
        ->middleware('permission:view events')
        ->name('events.index');
    Route::get('/events/create', [App\Http\Controllers\Event\DaftarEventController::class, 'create'])
        ->middleware('permission:create events')
        ->name('events.create');
    Route::post('/events', [App\Http\Controllers\Event\DaftarEventController::class, 'store'])
        ->middleware('permission:create events')
        ->name('events.store');
    Route::get('/events/{event}/edit', [App\Http\Controllers\Event\DaftarEventController::class, 'edit'])
        ->middleware('permission:edit events')
        ->name('events.edit');
    Route::put('/events/{event}', [App\Http\Controllers\Event\DaftarEventController::class, 'update'])
        ->middleware('permission:edit events')
        ->name('events.update');
    Route::delete('/events/{event}', [App\Http\Controllers\Event\DaftarEventController::class, 'destroy'])
        ->middleware('permission:delete events')
        ->name('events.destroy');
});

// Public event show route (must be after specific routes to avoid conflicts)
Route::get('/events/{event}', [App\Http\Controllers\Event\DaftarEventController::class, 'show'])
    ->name('events.show');

// Frontend event routes
Route::get('/event/{event}', [App\Http\Controllers\Frontend\EventController::class, 'show'])
    ->name('event.show');

Route::redirect('/', '/home');