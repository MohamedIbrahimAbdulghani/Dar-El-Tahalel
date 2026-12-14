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
use App\Http\Controllers\NotificationController;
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
    Route::get('/pulse', [DashboardController::class, 'pulse'])
        ->middleware('throttle:30,1')
        ->name('dashboard.pulse');
    Route::get('/owner-overview', [DashboardController::class, 'ownerOverview'])
        ->middleware('role:owner')
        ->name('dashboard.owner-overview');

    // Notifications Center (per-user, policy-enforced)
    Route::get('notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::get('notifications/feed', [NotificationController::class, 'feed'])->name('notifications.feed');
    Route::patch('notifications/mark-all-read', [NotificationController::class, 'markAllRead'])->name('notifications.mark-all-read');
    Route::delete('notifications/delete-read', [NotificationController::class, 'deleteRead'])->name('notifications.delete-read');
    Route::get('notifications/{notification}', [NotificationController::class, 'show'])->name('notifications.show');
    Route::patch('notifications/{notification}/read', [NotificationController::class, 'markAsRead'])->name('notifications.mark-read');
    Route::patch('notifications/{notification}/unread', [NotificationController::class, 'markAsUnread'])->name('notifications.mark-unread');
    Route::delete('notifications/{notification}', [NotificationController::class, 'destroy'])->name('notifications.destroy');

    // Owner only
    Route::resource('users', UserController::class)
        ->only(['index'])
        ->middleware('permission:users.view');
    Route::resource('users', UserController::class)
        ->only(['create', 'store'])
        ->middleware('permission:users.create');
    Route::resource('users', UserController::class)
        ->only(['show'])
        ->middleware('permission:users.view');
    Route::resource('users', UserController::class)
        ->only(['edit', 'update'])
        ->middleware('permission:users.edit');
    Route::patch('users/{user}/toggle-active', [UserController::class, 'toggleActive'])
        ->name('users.toggle-active')
        ->middleware('permission:users.edit');
    Route::patch('users/{user}/reset-password', [UserController::class, 'resetPassword'])
        ->name('users.reset-password')
        ->middleware('permission:users.edit');
    Route::resource('users', UserController::class)
        ->only(['destroy'])
        ->middleware('permission:users.delete');

    Route::resource('settings', SettingController::class)
        ->only(['index'])
        ->middleware('permission:settings.view');
    Route::resource('settings', SettingController::class)
        ->only(['create', 'store'])
        ->middleware('permission:settings.create');
    Route::resource('settings', SettingController::class)
        ->only(['show'])
        ->middleware('permission:settings.view');
    Route::resource('settings', SettingController::class)
        ->only(['edit', 'update'])
        ->middleware('permission:settings.edit');
    Route::resource('settings', SettingController::class)
        ->only(['destroy'])
        ->middleware('permission:settings.delete');

    Route::resource('contact-messages', ContactMessageController::class)
        ->only(['index', 'show'])
        ->middleware('permission:contact-messages.view');
    Route::resource('contact-messages', ContactMessageController::class)
        ->only(['update'])
        ->middleware('permission:contact-messages.edit');
    Route::resource('contact-messages', ContactMessageController::class)
        ->only(['destroy'])
        ->middleware('permission:contact-messages.delete');

    // Finance & Suppliers (Owner & Accountant)
    Route::resource('suppliers', SupplierController::class)
        ->only(['index'])
        ->middleware('permission:suppliers.view');
    Route::resource('suppliers', SupplierController::class)
        ->only(['create', 'store'])
        ->middleware('permission:suppliers.create');
    Route::resource('suppliers', SupplierController::class)
        ->only(['show'])
        ->middleware('permission:suppliers.view');
    Route::resource('suppliers', SupplierController::class)
        ->only(['edit', 'update'])
        ->middleware('permission:suppliers.edit');
    Route::resource('suppliers', SupplierController::class)
        ->only(['destroy'])
        ->middleware('permission:suppliers.delete');

    Route::resource('supplier-purchases', SupplierPurchaseController::class)
        ->only(['index'])
        ->middleware('permission:supplier-purchases.view');
    Route::resource('supplier-purchases', SupplierPurchaseController::class)
        ->only(['create', 'store'])
        ->middleware('permission:supplier-purchases.create');
    Route::resource('supplier-purchases', SupplierPurchaseController::class)
        ->only(['show'])
        ->middleware('permission:supplier-purchases.view');
    Route::resource('supplier-purchases', SupplierPurchaseController::class)
        ->only(['edit', 'update'])
        ->middleware('permission:supplier-purchases.edit');
    Route::resource('supplier-purchases', SupplierPurchaseController::class)
        ->only(['destroy'])
        ->middleware('permission:supplier-purchases.delete');

    Route::resource('transactions', TransactionController::class)
        ->only(['index'])
        ->middleware('permission:transactions.view');
    Route::resource('transactions', TransactionController::class)
        ->only(['create', 'store'])
        ->middleware('permission:transactions.create');
    Route::resource('transactions', TransactionController::class)
        ->only(['show'])
        ->middleware('permission:transactions.view');
    Route::resource('transactions', TransactionController::class)
        ->only(['edit', 'update'])
        ->middleware('permission:transactions.edit');
    Route::resource('transactions', TransactionController::class)
        ->only(['destroy'])
        ->middleware('permission:transactions.delete');

    // Operations (Permission-controlled)
    Route::resource('customers', CustomerController::class)
        ->only(['index'])
        ->middleware('permission:customers.view');
    Route::resource('customers', CustomerController::class)
        ->only(['create', 'store'])
        ->middleware('permission:customers.create');
    Route::resource('customers', CustomerController::class)
        ->only(['show'])
        ->middleware('permission:customers.view');
    Route::resource('customers', CustomerController::class)
        ->only(['edit', 'update'])
        ->middleware('permission:customers.edit');
    Route::resource('customers', CustomerController::class)
        ->only(['destroy'])
        ->middleware('permission:customers.delete');

    Route::resource('services', ServiceController::class)
        ->only(['index'])
        ->middleware('permission:services.view');
    Route::resource('services', ServiceController::class)
        ->only(['create', 'store'])
        ->middleware('permission:services.create');
    Route::resource('services', ServiceController::class)
        ->only(['show'])
        ->middleware('permission:services.view');
    Route::resource('services', ServiceController::class)
        ->only(['edit', 'update'])
        ->middleware('permission:services.edit');
    Route::resource('services', ServiceController::class)
        ->only(['destroy'])
        ->middleware('permission:services.delete');

    Route::resource('home-visits', HomeVisitController::class)
        ->only(['index'])
        ->middleware('permission:home-visits.view');
    Route::resource('home-visits', HomeVisitController::class)
        ->only(['create', 'store'])
        ->middleware('permission:home-visits.create');
    Route::resource('home-visits', HomeVisitController::class)
        ->only(['show'])
        ->middleware('permission:home-visits.view');
    Route::resource('home-visits', HomeVisitController::class)
        ->only(['edit', 'update'])
        ->middleware('permission:home-visits.edit');
    Route::patch('home-visits/{home_visit}/status', [HomeVisitController::class, 'updateStatus'])
        ->name('home-visits.update-status')
        ->middleware('permission:home-visits.edit');
    Route::patch('home-visits/{home_visit}/assign-staff', [HomeVisitController::class, 'assignStaff'])
        ->name('home-visits.assign-staff')
        ->middleware('permission:home-visits.edit');
    Route::resource('home-visits', HomeVisitController::class)
        ->only(['destroy'])
        ->middleware('permission:home-visits.delete');

    Route::resource('inventory-items', InventoryItemController::class)
        ->only(['index'])
        ->middleware('permission:inventory.view');
    Route::resource('inventory-items', InventoryItemController::class)
        ->only(['create', 'store'])
        ->middleware('permission:inventory.create');
    Route::resource('inventory-items', InventoryItemController::class)
        ->only(['show'])
        ->middleware('permission:inventory.view');
    Route::resource('inventory-items', InventoryItemController::class)
        ->only(['edit', 'update'])
        ->middleware('permission:inventory.edit');
    Route::resource('inventory-items', InventoryItemController::class)
        ->only(['destroy'])
        ->middleware('permission:inventory.delete');

    Route::resource('stock-movements', StockMovementController::class)
        ->only(['index'])
        ->middleware('permission:inventory.view');
    Route::resource('stock-movements', StockMovementController::class)
        ->only(['create', 'store'])
        ->middleware('permission:inventory.create');
    Route::resource('stock-movements', StockMovementController::class)
        ->only(['show'])
        ->middleware('permission:inventory.view');
    Route::resource('stock-movements', StockMovementController::class)
        ->only(['edit', 'update'])
        ->middleware('permission:inventory.edit');
    Route::resource('stock-movements', StockMovementController::class)
        ->only(['destroy'])
        ->middleware('permission:inventory.delete');

    Route::resource('campaigns', CampaignController::class)
        ->only(['index'])
        ->middleware('permission:campaigns.view');
    Route::resource('campaigns', CampaignController::class)
        ->only(['create', 'store'])
        ->middleware('permission:campaigns.create');
    Route::resource('campaigns', CampaignController::class)
        ->only(['show'])
        ->middleware('permission:campaigns.view');
    Route::resource('campaigns', CampaignController::class)
        ->only(['edit', 'update'])
        ->middleware('permission:campaigns.edit');
    Route::resource('campaigns', CampaignController::class)
        ->only(['destroy'])
        ->middleware('permission:campaigns.delete');
});
