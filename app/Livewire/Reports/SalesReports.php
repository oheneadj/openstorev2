<?php

namespace App\Livewire\Reports;

use App\Enums\PaymentStatus;
use App\Models\Sale;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

#[Layout('layouts.app')]
class SalesReports extends Component
{
    use WithPagination;

    public $startDate;
    public $endDate;
    public $paymentStatus = '';

    public function mount()
    {
        $this->startDate = Carbon::now()->startOfMonth()->format('Y-m-d');
        $this->endDate = Carbon::now()->endOfMonth()->format('Y-m-d');
    }

    public function updated($property)
    {
        if (in_array($property, ['startDate', 'endDate', 'paymentStatus'])) {
            $this->resetPage();
        }
    }

    public function render()
    {
        $query = Sale::query()
            ->when($this->startDate, fn($q) => $q->whereDate('sale_date', '>=', $this->startDate))
            ->when($this->endDate, fn($q) => $q->whereDate('sale_date', '<=', $this->endDate))
            ->when($this->paymentStatus, fn($q) => $q->where('payment_status', $this->paymentStatus));

        // Stats Calculation (Clone query to avoid modifying the main query for pagination)
        $statsQuery = clone $query;
        $totalEarnings = $statsQuery->sum('total_amount');
        $discountGiven = $statsQuery->sum('discount');
        $outstandingPayments = $statsQuery->sum(DB::raw('total_amount - amount_paid'));
        $salesCount = $statsQuery->count();

        // Chart Data: Sales Over Time
        $chartData = $statsQuery->selectRaw('DATE(sale_date) as date, SUM(total_amount) as total')
            ->groupBy('date')
            ->orderBy('date')
            ->get();
        
        $chartCategories = $chartData->pluck('date')->map(fn($d) => Carbon::parse($d)->format('M d'))->toArray();
        $chartSeries = $chartData->pluck('total')->toArray();

        // Paginated Data
        $sales = $query->latest('sale_date')->paginate(10);

        return view('livewire.reports.sales-reports', [
            'sales' => $sales,
            'totalEarnings' => $totalEarnings,
            'discountGiven' => $discountGiven,
            'outstandingPayments' => $outstandingPayments,
            'salesCount' => $salesCount,
            'chartCategories' => $chartCategories,
            'chartSeries' => $chartSeries,
            'paymentStatuses' => PaymentStatus::cases(),
        ]);
    }

    public function exportCsv()
    {
        $sales = Sale::query()
            ->when($this->startDate, fn($q) => $q->whereDate('sale_date', '>=', $this->startDate))
            ->when($this->endDate, fn($q) => $q->whereDate('sale_date', '<=', $this->endDate))
            ->when($this->paymentStatus, fn($q) => $q->where('payment_status', $this->paymentStatus))
            ->latest('sale_date')
            ->get();

        $callback = function() use($sales) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Date', 'Invoice', 'Customer', 'Status', 'Total', 'Paid', 'Balance']);

            foreach ($sales as $sale) {
                fputcsv($file, [
                    $sale->sale_date->format('Y-m-d H:i'),
                    'INV-' . str_pad($sale->id, 6, '0', STR_PAD_LEFT),
                    $sale->customer->name ?? 'Walk-in',
                    $sale->payment_status->label(),
                    $sale->total_amount,
                    $sale->amount_paid,
                    $sale->total_amount - $sale->amount_paid
                ]);
            }

            fclose($file);
        };

        return response()->streamDownload($callback, 'sales_report_' . now()->format('Y_m_d_His') . '.csv');
    }
}
