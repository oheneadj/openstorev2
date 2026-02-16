<?php

namespace App\Livewire;

use App\Enums\PaymentStatus;
use App\Models\Expense;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Sale;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Dashboard extends Component
{
    // Stats
    public $todaySales;
    public $monthSales;
    public $monthOrders;
    public $salesGrowth;

    public $todayRevenue;
    public $monthRevenue;
    public $revenueGrowth;

    public $monthExpenses;
    public $expenseGrowth;

    public $netProfit;

    public $totalCustomers;
    public $customerGrowth;

    // Charts
    public $revenueChartData = [];
    public $customerChartData = [];
    public $revenueChartCategories = [];

    // Widgets
    public $lowStockProducts;
    public $recentSales;
    public $recentPayments;
    public $topProducts;
    public $topCustomers;
    
    // New Chart Data
    public $weeklySalesData = [];
    public $weeklySalesLabels = [];
    public $revenueLastYearData = [];
    public $orderByCategoryData = [];
    public $orderByCategoryLabels = [];

    // Filters
    public $dateRange = 'this_month';
    public $customStartDate;
    public $customEndDate;

    public function mount()
    {
        $this->loadStats();
    }

    public function updatedDateRange()
    {
        $this->loadStats();
    }

    public function loadStats()
    {
        $constraints = $this->getDateConstraints();
        $start = $constraints['start'];
        $end = $constraints['end'];
        $prevStart = $constraints['prev_start'];
        $prevEnd = $constraints['prev_end'];

        // 1. Sales Stats & Growth
        $this->todaySales = Sale::whereDate('sale_date', now())->sum('total_amount'); // Keep today sales as is for quick view? Or filter? Let's keep specific stats but update main ones.
        
        // Actually, let's update the main "Month" variables to be "Period" variables.
        // For backward compatibility with view, we'll keep variable names but populate with period data.
        
        $this->monthSales = Sale::whereBetween('sale_date', [$start, $end])->sum('total_amount');
        $this->monthOrders = Sale::whereBetween('sale_date', [$start, $end])->count();

        $lastPeriodSales = Sale::whereBetween('sale_date', [$prevStart, $prevEnd])->sum('total_amount');
        $this->salesGrowth = $this->calculateGrowth($lastPeriodSales, $this->monthSales);

        // 2. Revenue Stats & Growth
        $this->todayRevenue = Payment::whereDate('payment_date', now())->sum('amount');
        
        $this->monthRevenue = Payment::whereBetween('payment_date', [$start, $end])->sum('amount');
        $lastPeriodRevenue = Payment::whereBetween('payment_date', [$prevStart, $prevEnd])->sum('amount');
        $this->revenueGrowth = $this->calculateGrowth($lastPeriodRevenue, $this->monthRevenue);

        // 3. Expenses Stats & Growth
        $this->monthExpenses = Expense::whereBetween('expense_date', [$start, $end])->sum('amount');
        $lastPeriodExpenses = Expense::whereBetween('expense_date', [$prevStart, $prevEnd])->sum('amount');
        $this->expenseGrowth = $this->calculateGrowth($lastPeriodExpenses, $this->monthExpenses);

        // 4. Customer Stats
        $this->totalCustomers = \App\Models\Customer::count(); // Total is total.
        $newCustomers = \App\Models\Customer::whereBetween('created_at', [$start, $end])->count();
        $lastPeriodCustomers = \App\Models\Customer::whereBetween('created_at', [$prevStart, $prevEnd])->count();
        $this->customerGrowth = $this->calculateGrowth($lastPeriodCustomers, $newCustomers);

        // 5. Net Profit (Cash Flow)
        $this->netProfit = $this->monthRevenue - $this->monthExpenses;

        // 6. Chart Data (Revenue Overview)
        // Adjust headers based on range? 
        // For simplicity, if range < 2 months, show daily. If > 2 months, show monthly.
        $diffInDays = $start->diffInDays($end);
        
        if ($diffInDays <= 60) {
           // Daily breakdown
           $period = \Carbon\CarbonPeriod::create($start, $end);
           $this->revenueChartCategories = [];
           $this->revenueChartData = [];
           $this->revenueLastYearData = []; // Compare to previous period instead of last year? 

           foreach ($period as $date) {
               $this->revenueChartCategories[] = $date->format('M d');
               $this->revenueChartData[] = Payment::whereDate('payment_date', $date)->sum('amount');
               // Compare with same day previous period?
               // For now, let's just show current period data for daily view to keep it simple or 0.
               $this->revenueLastYearData[] = 0; 
           }
        } else {
            // Monthly breakdown (default behavior adjusted for range)
            // If range is a year, show months.
            $months = collect(range(1, 12));
            $this->revenueChartCategories = $months->map(fn($m) => \Carbon\Carbon::create()->month($m)->format('M'))->toArray();
             $now = now(); // Fallback for yearly view
             $this->revenueChartData = $months->map(function ($month) use ($now) {
                return Payment::whereYear('payment_date', $now->year)
                              ->whereMonth('payment_date', $month)
                              ->sum('amount');
            })->toArray();
            $this->revenueLastYearData = $months->map(function ($month) use ($now) {
                return Payment::whereYear('payment_date', $now->copy()->subYear()->year)
                              ->whereMonth('payment_date', $month)
                              ->sum('amount');
            })->toArray();
        }

        // 7. Recent Sales
        $this->recentSales = Sale::with('customer')
                                 ->latest('sale_date')
                                 ->take(5)
                                 ->get();

        // 8. Low Stock
        $this->lowStockProducts = Product::where('quantity_in_stock', '<=', 5)
                                         ->orderBy('quantity_in_stock', 'asc')
                                         ->take(5)
                                         ->get();

        // 9. Top Products
        $this->topProducts = Product::withCount(['saleItems as sold_count' => function($query) use ($start, $end) {
                                            $query->select(DB::raw('sum(quantity)'))
                                                  ->whereBetween('created_at', [$start, $end]);
                                        }])
                                        ->orderByDesc('sold_count')
                                        ->take(3)
                                        ->get();

        // 10. Weekly Earning Report (Last 7 Days) - Keep as is? Or adjust?
        // Let's keep specific widgets as is for now unless requested.
        $now = now();
        $last7Days = collect(range(6, 0))->map(fn($days) => $now->copy()->subDays($days));
        $this->weeklySalesLabels = $last7Days->map(fn($d) => $d->format('D'))->toArray();
        $this->weeklySalesData = $last7Days->map(function($date) {
            return Sale::whereDate('sale_date', $date)->sum('total_amount');
        })->toArray();


        // 12. Recent Payments
        $this->recentPayments = Payment::with('customer')
                                       ->latest('payment_date')
                                       ->take(4)
                                       ->get();

        // 13. Order Statistics (Period-based, Eloquent scoped)
        $stats = \App\Models\SaleItem::query()
                   ->join('products', 'sale_items.product_id', '=', 'products.id')
                   ->whereBetween('sale_items.created_at', [$start, $end])
                   ->select('products.type', DB::raw('sum(sale_items.quantity) as total_qty'))
                   ->groupBy('products.type')
                   ->get();
        
        $this->orderByCategoryLabels = $stats->pluck('type')->toArray();
        $this->orderByCategoryData = $stats->pluck('total_qty')->toArray();

        // 14. Top Customers
        $this->topCustomers = \App\Models\Customer::withSum(['sales as total_spent' => function($q) use ($start, $end) {
                $q->whereBetween('sale_date', [$start, $end]);
            }], 'total_amount')
            ->orderByDesc('total_spent')
            ->take(5)
            ->get();
    }

    private function getDateConstraints()
    {
        $now = now();
        
        return match($this->dateRange) {
            'today' => [
                'start' => $now->copy()->startOfDay(),
                'end' => $now->copy()->endOfDay(),
                'prev_start' => $now->copy()->subDay()->startOfDay(),
                'prev_end' => $now->copy()->subDay()->endOfDay(),
            ],
            'this_week' => [
                'start' => $now->copy()->startOfWeek(),
                'end' => $now->copy()->endOfWeek(),
                'prev_start' => $now->copy()->subWeek()->startOfWeek(),
                'prev_end' => $now->copy()->subWeek()->endOfWeek(),
            ],
            'this_month' => [
                'start' => $now->copy()->startOfMonth(),
                'end' => $now->copy()->endOfMonth(),
                'prev_start' => $now->copy()->subMonth()->startOfMonth(),
                'prev_end' => $now->copy()->subMonth()->endOfMonth(),
            ],
            'this_year' => [
                'start' => $now->copy()->startOfYear(),
                'end' => $now->copy()->endOfYear(),
                'prev_start' => $now->copy()->subYear()->startOfYear(),
                'prev_end' => $now->copy()->subYear()->endOfYear(),
            ],
            default => [
                'start' => $now->copy()->startOfMonth(),
                'end' => $now->copy()->endOfMonth(),
                'prev_start' => $now->copy()->subMonth()->startOfMonth(),
                'prev_end' => $now->copy()->subMonth()->endOfMonth(),
            ]
        };
    }


    private function calculateGrowth($previous, $current)
    {
        if ($previous == 0) {
            return $current > 0 ? 100 : 0;
        }
        return (($current - $previous) / $previous) * 100;
    }

    public function render()
    {
        return view('livewire.dashboard');
    }
}
