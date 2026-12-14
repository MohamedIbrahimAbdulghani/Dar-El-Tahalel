<?php

declare(strict_types=1);

use App\Enums\HomeVisitStatus;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CampaignController;
use App\Http\Controllers\ContactMessageController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeVisitController;
use App\Http\Controllers\InventoryItemController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\StockMovementController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\SupplierPurchaseController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\UserController;
use App\Models\Customer;
use App\Repositories\HomeVisitRepository;
use App\Repositories\ServiceRepository;
use App\Repositories\SettingRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/lang/{locale}', function (string $locale) {
    if (in_array($locale, ['ar', 'en'], true)) {
        session(['locale' => $locale]);
    }

    return back();
})->name('lang.switch');

Route::view('/components', 'components')->name('components');

/*
|--------------------------------------------------------------------------
| Public Website Routes
|--------------------------------------------------------------------------
*/
Route::get('/', function (SettingRepository $settings, ServiceRepository $services) {
    return view('welcome', [
        'settings' => $settings->getAllAsMap(),
        'services' => $services->getActive(),
    ]);
})->name('home');

Route::get('/services', function (SettingRepository $settings, ServiceRepository $services) {
    return view('public.services', [
        'settings' => $settings->getAllAsMap(),
        'services' => $services->getActive(),
    ]);
})->name('public.services');

Route::get('/about', function (SettingRepository $settings) {
    return view('public.about', [
        'settings' => $settings->getAllAsMap(),
    ]);
})->name('public.about');

Route::get('/home-visit-booking', function (SettingRepository $settings, ServiceRepository $services) {
    return view('public.home-visit', [
        'settings' => $settings->getAllAsMap(),
        'services' => $services->getActive(),
    ]);
})->name('public.home-visit');

Route::post('/home-visit-booking', function (Request $request, HomeVisitRepository $homeVisits) {
    $validated = $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'phone' => ['required', 'string', 'max:30'],
        'email' => ['nullable', 'email', 'max:255'],
        'address' => ['required', 'string'],
        'scheduled_at' => ['required', 'date'],
        'notes' => ['nullable', 'string'],
        'service_ids' => ['required', 'array', 'min:1'],
        'service_ids.*' => ['uuid', 'exists:services,id'],
    ]);

    $customer = Customer::query()->firstOrCreate(
        ['phone' => $validated['phone']],
        [
            'name' => $validated['name'],
            'email' => $validated['email'] ?? null,
            'address' => $validated['address'],
        ]
    );

    $homeVisits->create([
        'customer_id' => $customer->id,
        'address' => $validated['address'],
        'scheduled_at' => $validated['scheduled_at'],
        'status' => HomeVisitStatus::Pending,
        'notes' => $validated['notes'] ?? null,
    ], $validated['service_ids']);

    return back()->with('success', __('ui.public.booking_success'));
})->name('public.home-visit.store');

Route::get('/contact', function (SettingRepository $settings) {
    return view('public.contact', [
        'settings' => $settings->getAllAsMap(),
    ]);
})->name('public.contact');

Route::post('/contact-messages', [ContactMessageController::class, 'store'])
    ->name('contact-messages.store');

/*
|--------------------------------------------------------------------------
| Session Authentication Routes
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

/*
|--------------------------------------------------------------------------
| Authenticated Dashboard Routes
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->prefix('dashboard')->group(function (): void {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Owner only
    Route::middleware('role:owner')->group(function (): void {
        Route::resource('users', UserController::class);
        Route::resource('settings', SettingController::class);
        Route::resource('contact-messages', ContactMessageController::class)
            ->only(['index', 'show', 'update', 'destroy']);
    });

    // Finance & Suppliers (Owner & Accountant)
    Route::middleware('role:owner|accountant')->group(function (): void {
        Route::resource('suppliers', SupplierController::class);
        Route::resource('supplier-purchases', SupplierPurchaseController::class);
        Route::resource('transactions', TransactionController::class);
    });

    // Operations (Owner, Accountant & Staff)
    Route::resource('customers', CustomerController::class);
    Route::resource('services', ServiceController::class);
    Route::resource('home-visits', HomeVisitController::class);
    Route::resource('inventory-items', InventoryItemController::class);
    Route::resource('stock-movements', StockMovementController::class);
    Route::resource('campaigns', CampaignController::class);
});
