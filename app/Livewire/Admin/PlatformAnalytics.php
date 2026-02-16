<?php

namespace App\Livewire\Admin;

use App\Models\Business;
use App\Models\Sale;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.admin')]
class PlatformAnalytics extends Component
{
    public string $timeframe = 'month'; // 'month', 'year', 'all'

    public function setTimeframe(string $timeframe)
    {
        $this->timeframe = $timeframe;
    }

    protected function getBaseQuery()
    {
        $query = Sale::withoutGlobalScopes();

        return match ($this->timeframe) {
            'month' => $query->where('created_at', '>=', now()->startOfMonth()),
            'year' => $query->where('created_at', '>=', now()->startOfYear()),
            default => $query,
        };
    }

    public function getAnalyticsData()
    {
        $salesQuery = $this->getBaseQuery();
        
        $totalGTV = (float) $salesQuery->sum('total_amount');
        $transactionCount = $salesQuery->count();
        $atv = $transactionCount > 0 ? $totalGTV / $transactionCount : 0;

        // Top Merchants (Top 5% or Top 10 by revenue)
        $topMerchants = Business::select('businesses.id', 'businesses.name', 'businesses.slug', DB::raw('SUM(sales.total_amount) as total_revenue'))
            ->join('sales', 'businesses.id', '=', 'sales.business_id')
            ->when($this->timeframe !== 'all', function ($q) {
                return match ($this->timeframe) {
                    'month' => $q->where('sales.created_at', '>=', now()->startOfMonth()),
                    'year' => $q->where('sales.created_at', '>=', now()->startOfYear()),
                };
            })
            ->groupBy('businesses.id', 'businesses.name', 'businesses.slug')
            ->orderByDesc('total_revenue')
            ->take(10)
            ->get();

        // Revenue Concentration (Lorenz Curve style calculation)
        $totalPlatformRevenue = $this->getBaseQuery()->sum('total_amount');
        $top10Revenue = $topMerchants->sum('total_revenue');
        $concentrationRatio = $totalPlatformRevenue > 0 ? ($top10Revenue / $totalPlatformRevenue) * 100 : 0;

        // Growth Trends (Last 6 labels for chart)
        $chartData = [];
        $chartCategories = [];
        
        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $chartCategories[] = $date->format('M Y');
            $chartData[] = (float) Sale::withoutGlobalScopes()->whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->sum('total_amount');
        }

        return [
            'gtv' => $totalGTV,
            'atv' => $atv,
            'transactions' => $transactionCount,
            'top_merchants' => $topMerchants,
            'concentration' => round($concentrationRatio, 1),
            'chart_data' => $chartData,
            'chart_categories' => $chartCategories,
        ];
    }

    public function render()
    {
        return view('livewire.admin.platform-analytics', [
            'data' => $this->getAnalyticsData()
        ]);
    }
}
