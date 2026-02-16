<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/suspended', \App\Livewire\Suspended::class)->name('suspended');

use App\Livewire\Products\ListProducts;
use App\Livewire\Products\CreateProduct;
use App\Livewire\Products\EditProduct;
use App\Livewire\Customers\ListCustomers;
use App\Livewire\Customers\CreateCustomer;
use App\Livewire\Customers\EditCustomer;
use App\Livewire\Customers\ShowCustomer;

Route::middleware(['auth', 'verified', 'role:super_admin'])->prefix('admin')->group(function () {
    Route::get('dashboard', \App\Livewire\Admin\Dashboard::class)->name('admin.dashboard');
    Route::get('users', \App\Livewire\Users\ListUsers::class)->name('admin.users.index');
    Route::get('users/{user}', \App\Livewire\Users\ShowUser::class)->name('admin.users.show');
    Route::get('activities', \App\Livewire\System\ListActivities::class)->name('admin.activities');
    Route::get('analytics', \App\Livewire\Admin\PlatformAnalytics::class)->name('admin.analytics');
    Route::get('health', \App\Livewire\Admin\SystemHealth::class)->name('admin.health');
    Route::get('settings', \App\Livewire\Admin\SystemSettings::class)->name('admin.settings');
    Route::get('broadcasts', \App\Livewire\Admin\GlobalBroadcast::class)->name('admin.broadcasts');
    Route::get('businesses', \App\Livewire\Admin\ManageBusinesses::class)->name('admin.businesses.index');
    Route::get('businesses/{business}', \App\Livewire\Admin\ShowBusiness::class)->name('admin.businesses.show');
    
    Route::get('switch-view', function (Request $request) {
        $viewAsAdmin = session('view_as_admin', true);
        session(['view_as_admin' => !$viewAsAdmin]);
        return redirect('/dashboard');
    })->name('admin.switch-view');
});

Route::get('/impersonate/leave', function () {
    Auth::user()->leaveImpersonation();
    return redirect()->route('dashboard', ['tenant' => Auth::user()->tenant_id]);
})->name('impersonate.leave')->middleware(['auth']);

Route::get('businesses/switch/{business}', function (\App\Models\Business $business, Request $request) { // Added Request $request
    /** @var \App\Models\User $user */
    $user = Auth::user();
    // Verify access
    if (!$user->hasBusiness($business->id) && !$user->hasRole('super_admin')) {
        abort(403);
    }
    // Update context
    $user->current_business_id = $business->id;
    $user->save();
    
    // If switching business, we probably want to view as tenant
    session(['view_as_admin' => false]);
    
    return redirect()->route('dashboard', ['tenant' => $business->slug]);
})->name('businesses.switch')->middleware(['auth']);

Route::get('businesses/create', \App\Livewire\Businesses\CreateBusiness::class)->name('businesses.create')->middleware(['auth']);
Route::get('businesses/verify-phone', \App\Livewire\Businesses\VerifyPhone::class)->name('businesses.verify-phone')->middleware(['auth']);
Route::get('/notifications', \App\Livewire\Notifications\NotificationsIndex::class)->name('notifications.global')->middleware(['auth', 'verified']);

Route::get('/dashboard', function () {
    /** @var \App\Models\User $user */
    $user = Auth::user();
    
    // Super Admin Redirection
    if ($user->hasRole('super_admin') && session('view_as_admin', true)) {
        return redirect()->route('admin.dashboard');
    }

    if ($user->businesses()->exists()) {
        $business = $user->businesses()->first();
        if ($user->current_business_id && $user->businesses()->where('businesses.id', $user->current_business_id)->exists()) {
            $business = \App\Models\Business::find($user->current_business_id);
        }
        return redirect()->route('dashboard', ['tenant' => $business->slug]);
    }
    // Check for pending invitations
    if (\App\Models\BusinessInvitation::where('email', $user->email)->where('status', 'pending')->exists()) {
        return redirect()->route('notifications.global');
    }
    
    return redirect()->route('businesses.create');
})->middleware(['auth', 'verified']);

Route::middleware(['auth', 'verified', \App\Http\Middleware\CheckTenant::class])
    ->prefix('{tenant}')
    ->group(function () {

        Route::get('/dashboard', \App\Livewire\Dashboard::class)->name('dashboard');
        Route::get('/notifications', \App\Livewire\Notifications\NotificationsIndex::class)->name('notifications.index');

        require __DIR__.'/settings.php';

        // Business Management
        Route::get('businesses/{business}/edit', \App\Livewire\Businesses\EditBusiness::class)->name('businesses.edit');

        Route::get('products', ListProducts::class)->name('products.index');
        Route::get('categories', \App\Livewire\Categories\ListCategories::class)->name('categories.index');
        
        // Store Team management for owners/admins
        Route::get('users', \App\Livewire\Admin\ManageUsers::class)->name('users.index');

        Route::get('products/create', CreateProduct::class)->name('products.create');
        Route::get('products/{product}/edit', EditProduct::class)->name('products.edit');

        Route::get('customers', ListCustomers::class)->name('customers.index');
        Route::get('customers/create', CreateCustomer::class)->name('customers.create');
        Route::get('customers/{customer}/edit', EditCustomer::class)->name('customers.edit');
        Route::get('customers/{customer}', ShowCustomer::class)->name('customers.show');

        Route::get('sales', \App\Livewire\Sales\ListSales::class)->name('sales.index');
        Route::get('sales/create', \App\Livewire\Sales\CreateSale::class)->name('sales.create');
        Route::get('sales/{sale}', \App\Livewire\Sales\ShowSale::class)->name('sales.show');

        Route::get('payments', \App\Livewire\Payments\ListPayments::class)->name('payments.index');
        Route::get('payments/create', \App\Livewire\Payments\CreatePayment::class)->name('payments.create');
        Route::get('payments/{payment}', \App\Livewire\Payments\ShowPayment::class)->name('payments.show');
        Route::get('payments/{payment}/edit', \App\Livewire\Payments\EditPayment::class)->name('payments.edit');

        Route::get('expenses', \App\Livewire\Expenses\ListExpenses::class)->name('expenses.index');
        Route::get('expenses/create', \App\Livewire\Expenses\CreateExpense::class)->name('expenses.create');

        // Reports
        Route::get('reports/sales', \App\Livewire\Reports\SalesReports::class)->name('reports.sales');
        Route::get('reports/expenses', \App\Livewire\Reports\ExpenseReports::class)->name('reports.expenses');

        // POS Receipt Printing
        Route::get('admin/sales/receipt/{sale}', function (\App\Models\Sale $sale) {
            return view('filament.resources.sales.pages.receipt', ['sale' => $sale]);
        })->name('sales.receipt');
    });
