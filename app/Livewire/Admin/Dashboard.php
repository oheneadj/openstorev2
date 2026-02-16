<?php

namespace App\Livewire\Admin;

use App\Models\Business;
use App\Models\Sale;
use App\Models\User;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.admin')]
class Dashboard extends Component
{
    public function render()
    {
        $now = now();
        $startOfMonth = $now->copy()->startOfMonth();
        $startOfLastMonth = $now->copy()->subMonth()->startOfMonth();
        $endOfLastMonth = $now->copy()->subMonth()->endOfMonth();

        // Revenue Growth
        $currentMonthRevenue = Sale::withoutGlobalScopes()->where('created_at', '>=', $startOfMonth)->sum('total_amount');
        $lastMonthRevenue = Sale::withoutGlobalScopes()->whereBetween('created_at', [$startOfLastMonth, $endOfLastMonth])->sum('total_amount');
        $revenueGrowth = $lastMonthRevenue > 0 ? (($currentMonthRevenue - $lastMonthRevenue) / $lastMonthRevenue) * 100 : 0;

        // Business Growth
        $currentMonthBusinesses = Business::where('created_at', '>=', $startOfMonth)->count();
        $lastMonthBusinesses = Business::whereBetween('created_at', [$startOfLastMonth, $endOfLastMonth])->count();
        $businessGrowth = $lastMonthBusinesses > 0 ? (($currentMonthBusinesses - $lastMonthBusinesses) / $lastMonthBusinesses) * 100 : 0;

        $stats = [
            'total_businesses' => Business::count(),
            'business_growth' => $businessGrowth,
            'new_businesses_month' => $currentMonthBusinesses,
            'pending_verifications' => Business::pendingVerification()->count(),
            'total_users' => User::count(),
            'global_sales' => Sale::withoutGlobalScopes()->sum('total_amount'),
            'month_revenue' => $currentMonthRevenue,
            'revenue_growth' => $revenueGrowth,
            'atv' => Sale::withoutGlobalScopes()->count() > 0 ? Sale::withoutGlobalScopes()->sum('total_amount') / Sale::withoutGlobalScopes()->count() : 0,
        ];

        // Prepare platform revenue chart data (last 9 months)
        $revenueChartData = [];
        $revenueChartCategories = [];
        $userAcquisitionData = [];
        
        for ($i = 8; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $revenueChartCategories[] = $date->format('M');
            
            $revenueChartData[] = Sale::withoutGlobalScopes()->whereYear('created_at', $date->year)
                                      ->whereMonth('created_at', $date->month)
                                      ->sum('total_amount');
                                      
            $userAcquisitionData[] = User::whereYear('created_at', $date->year)
                                         ->whereMonth('created_at', $date->month)
                                         ->count();
        }

        // Health Check
        $diskPercentage = (disk_total_space('/') - disk_free_space('/')) / disk_total_space('/') * 100;
        
        // Recent Security Events
        $recentSecurity = \Spatie\Activitylog\Models\Activity::whereIn('log_name', ['auth', 'impersonation'])
            ->latest()
            ->take(5)
            ->get();

        return view('livewire.admin.dashboard', [
            'stats' => $stats,
            'recent_businesses' => Business::with('owner')->latest()->take(5)->get(),
            'revenueChartData' => $revenueChartData,
            'customerChartData' => $userAcquisitionData, // Using customerChartData name to match app.js
            'revenueChartCategories' => $revenueChartCategories,
            'diskPercentage' => round($diskPercentage, 1),
            'recentSecurity' => $recentSecurity,
        ]);
    }
}
