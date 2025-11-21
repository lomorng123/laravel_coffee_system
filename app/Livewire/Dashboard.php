<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Sell;
use App\Models\Product;
use App\Models\ProductPrice;
use App\Models\Customer;
use App\Models\Invoice;

class Dashboard extends Component
{
    public $totalOrders = 0;
    public $totalRevenue = 0;
    public $totalProducts = 0;
    public $totalCustomers = 0;

    public function mount()
    {
        // Total number of orders (invoices)
        $this->totalOrders = Invoice::count();

        // Total revenue: sum of all sells * price
        $this->totalRevenue = Sell::join('product_prices', 'sells.pro_price_id', '=', 'product_prices.id')
            ->selectRaw('SUM(sells.qty * product_prices.price) as total')
            ->value('total') ?? 0;

        // Total products
        $this->totalProducts = Product::count();

        // Total customers
        $this->totalCustomers = Customer::count();
    }

    public function render()
    {
        return view('livewire.dashboard');
    }
}
