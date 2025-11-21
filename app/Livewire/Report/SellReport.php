<?php

namespace App\Livewire\Report;

use Carbon\Carbon;
use App\Models\Sell;
use Livewire\Component;
use Illuminate\Support\Facades\DB;

class SellReport extends Component
{
    public $report_type = 'daily'; // daily, monthly, yearly
    public $date;
    public $month;
    public $year;

    public function mount()
    {
        $this->date = now()->format('Y-m-d');
        $this->month = now()->format('m');
        $this->year = now()->format('Y');
    }

    public function render()
    {
        $sells = $this->loadReport();

        return view('livewire.report.sell-report', ['sells' => $sells]);
    }

    private function loadReport()
    {
        return match ($this->report_type) {
            'daily' => $this->dailyReport(),
            'monthly' => $this->monthlyReport(),
            'yearly' => $this->yearlyReport(),
        };
    }

    private function dailyReport()
    {
        return Sell::select(
            DB::raw('DATE(sells.created_at) as date'),
            DB::raw('SUM(sells.qty) as total_qty'),
            DB::raw('SUM(sells.qty * product_prices.price) as total_amount')
        )
        ->join('product_prices', 'product_prices.id', '=', 'sells.pro_price_id')
        ->whereDate('sells.created_at', $this->date)
        ->groupBy('date')
        ->get();
    }

    private function monthlyReport()
    {
        return Sell::select(
            DB::raw('MONTH(sells.created_at) as month'),
            DB::raw('SUM(sells.qty) as total_qty'),
            DB::raw('SUM(sells.qty * product_prices.price) as total_amount')
        )
        ->join('product_prices', 'product_prices.id', '=', 'sells.pro_price_id')
        ->whereYear('sells.created_at', $this->year)
        ->whereMonth('sells.created_at', $this->month)
        ->groupBy('month')
        ->get();
    }

    private function yearlyReport()
    {
        return Sell::select(
            DB::raw('YEAR(sells.created_at) as year'),
            DB::raw('SUM(sells.qty) as total_qty'),
            DB::raw('SUM(sells.qty * product_prices.price) as total_amount')
        )
        ->join('product_prices', 'product_prices.id', '=', 'sells.pro_price_id')
        ->whereYear('sells.created_at', $this->year)
        ->groupBy('year')
        ->get();
    }
}
