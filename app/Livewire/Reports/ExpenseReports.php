<?php

namespace App\Livewire\Reports;

use App\Models\Expense;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

#[Layout('layouts.app')]
class ExpenseReports extends Component
{
    use WithPagination;

    public $startDate;
    public $endDate;

    public function mount()
    {
        $this->startDate = Carbon::now()->startOfMonth()->format('Y-m-d');
        $this->endDate = Carbon::now()->endOfMonth()->format('Y-m-d');
    }

    public function updated($property)
    {
        if (in_array($property, ['startDate', 'endDate'])) {
            $this->resetPage();
        }
    }

    public function render()
    {
        $query = Expense::query()
            ->when($this->startDate, fn($q) => $q->whereDate('expense_date', '>=', $this->startDate))
            ->when($this->endDate, fn($q) => $q->whereDate('expense_date', '<=', $this->endDate));

        // Stats Calculation
        $statsQuery = clone $query;
        $totalExpenses = $statsQuery->sum('amount');
        
        $daysDiff = Carbon::parse($this->startDate)->diffInDays(Carbon::parse($this->endDate)) + 1;
        $averageDailyExpense = $daysDiff > 0 ? $totalExpenses / $daysDiff : 0;

        // Chart Data: Expenses by Category
        $chartData = $statsQuery->selectRaw('category, SUM(amount) as total')
            ->groupBy('category')
            ->orderByDesc('total')
            ->get();
        
        $chartLabels = $chartData->pluck('category')->map(fn($c) => ucfirst($c->value ?? $c))->toArray(); // Handle Enum or String
        $chartSeries = $chartData->pluck('total')->toArray();

        // Paginated Data
        $expenses = $query->latest('expense_date')->paginate(10);

        return view('livewire.reports.expense-reports', [
            'expenses' => $expenses,
            'totalExpenses' => $totalExpenses,
            'averageDailyExpense' => $averageDailyExpense,
            'chartLabels' => $chartLabels,
            'chartSeries' => $chartSeries,
        ]);
    }

    public function exportCsv()
    {
        $expenses = Expense::query()
            ->when($this->startDate, fn($q) => $q->whereDate('expense_date', '>=', $this->startDate))
            ->when($this->endDate, fn($q) => $q->whereDate('expense_date', '<=', $this->endDate))
            ->latest('expense_date')
            ->get();

        $callback = function() use($expenses) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Date', 'Category', 'Description', 'Amount', 'Reference']);

            foreach ($expenses as $expense) {
                fputcsv($file, [
                    $expense->expense_date->format('Y-m-d'),
                    $expense->category->label() ?? ucfirst($expense->category->value ?? $expense->category),
                    $expense->description,
                    $expense->amount,
                    $expense->reference_number
                ]);
            }

            fclose($file);
        };

        return response()->streamDownload($callback, 'expense_report_' . now()->format('Y_m_d_His') . '.csv');
    }
}
