<?php

namespace App\Livewire\Users;

use App\Models\User;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.admin')]
class ShowUser extends Component
{
    public User $user;
    public ?\Spatie\Activitylog\Models\Activity $selectedActivity = null;
    public bool $showActivityModal = false;

    public function mount(User $user)
    {
        $this->user = $user;
    }

    public function viewActivity($activityId)
    {
        $this->selectedActivity = \Spatie\Activitylog\Models\Activity::findOrFail($activityId);
        $this->showActivityModal = true;
    }

    public function closeActivityModal()
    {
        $this->showActivityModal = false;
        $this->selectedActivity = null;
    }

    public function render()
    {
        /** @var \App\Models\User $user */
        $user = auth()->user();
        // Load counts and stats
        $this->user->loadCount([
            'products',
            'customers',
            'sales',
            'expenses',
            'payments',
            'categories',
            'businesses'
        ]);
        
        $totalRevenue = $this->user->sales()->withoutGlobalScope('tenant')->sum('total_amount') ?? 0;

        // --- 1. Top Products by Profit (Pie/Bar Chart) ---
        $topProductsProfit = \App\Models\SaleItem::withoutGlobalScope('tenant')->where('user_id', $this->user->id)
            ->selectRaw('product_id, SUM((unit_selling_price - unit_cost_price) * quantity) as total_profit')
            ->groupBy('product_id')
            ->orderByDesc('total_profit')
            ->with('product:id,name')
            ->take(5)
            ->get();

        $topProductsChartLabels = $topProductsProfit->map(fn($item) => $item->product->name ?? 'Unknown')->toArray();
        $topProductsChartData = $topProductsProfit->pluck('total_profit')->toArray();

        // --- 2. Revenue Overview (Area Chart) - Current Year vs Last Year ---
        $months = collect(range(1, 12));
        $categories = $months->map(fn($m) => \Carbon\Carbon::create()->month($m)->format('M'))->toArray();

        // Current Year Revenue
        $revenueData = $months->map(function ($month) {
            return $this->user->payments()
                ->withoutGlobalScope('tenant')
                ->whereYear('payment_date', now()->year)
                ->whereMonth('payment_date', $month)
                ->sum('amount');
        })->values()->toArray();

        // Last Year Revenue
        $revenueLastYearData = $months->map(function ($month) {
            return $this->user->payments()
                ->withoutGlobalScope('tenant')
                ->whereYear('payment_date', now()->subYear()->year)
                ->whereMonth('payment_date', $month)
                ->sum('amount');
        })->values()->toArray();

        $amountSpent = $this->user->expenses()->withoutGlobalScope('tenant')->sum('amount');

        // Fetch recent activities
        $activities = \Spatie\Activitylog\Models\Activity::where('causer_id', $this->user->id)
            ->latest()
            ->paginate(10);

        return view('livewire.users.show-user', [
            'activities' => $activities,
            'totalRevenue' => $totalRevenue,
            'amountSpent' => $amountSpent,
            'topProductsChartLabels' => $topProductsChartLabels,
            'topProductsChartData' => $topProductsChartData,
            'revenueData' => $revenueData,
            'revenueLastYearData' => $revenueLastYearData,
            'chartCategories' => $categories,
        ]);
    }

    public function impersonate($userId)
    {
        $user = User::findOrFail($userId);
        /** @var \App\Models\User $admin */
        $admin = auth()->user();
        $originalId = $admin->id;
        
        if ($admin->hasRole('super_admin') && !$user->hasRole('super_admin')) {
             $admin->impersonate($user);

            // Log the impersonation event
            activity()
                ->causedBy($originalId)
                ->performedOn($user)
                ->event('impersonate')
                ->log('Admin started impersonating User from Overview');

            $business = $user->currentBusiness ?? $user->businesses()->first();
            if ($business) {
                return redirect()->route('dashboard', ['tenant' => $business->slug]);
            }
            return redirect()->route('home');
        }
    }
}
