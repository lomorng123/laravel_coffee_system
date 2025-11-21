<?php

namespace App\Livewire;

use App\Models\Sell;
use App\Models\Invoice;
use App\Models\Product;
use Livewire\Component;
use App\Models\Category;
use App\Models\Employee;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class Menu extends Component
{
    public $products = [];
    public $order = [];
    public $discount = 0;
    public $selectedCategory = null;
    public $search = '';
    public $categories = [];
    public $selectedCustomer = null; // selected customer id
    public $showReceipt = false;

    protected $listeners = [
        'closeReceiptAfterPrint' => 'closeReceipt',
    ];

    public function mount()
    {
        $this->loadCategories();
        $this->loadProducts();
    }

    /** Load active categories */
    public function loadCategories()
    {
        $this->categories = Category::where('status', 1)
            ->orderBy('cat_name')
            ->pluck('cat_name', 'id') // key=id, value=cat_name
            ->toArray();
    }

    /** Load products with filters */
    public function loadProducts()
    {
        $query = Product::with(['category', 'latestPrice'])
            ->where('status', 1);

        if ($this->selectedCategory) {
            $query->where('cat_id', $this->selectedCategory);
        }

        if ($this->search) {
            $query->where('pro_name', 'like', '%' . $this->search . '%');
        }

        $this->products = $query->get()->map(function ($product) {
            return [
                'id' => $product->id,
                'pro_name' => $product->pro_name,
                'picture' => $product->picture,
                'price' => $product->latestPrice->price ?? 0,
                'price_id' => $product->latestPrice->id ?? null, // important for Sell
                'qty' => 1,
            ];
        })->toArray();
    }

    /** Filter products by category */
    public function filterCategory($categoryId)
    {
        $this->selectedCategory = $categoryId;
        $this->loadProducts();
    }

    /** Live search */
    public function updatedSearch()
    {
        $this->loadProducts();
    }

    /** Add product to order */
    public function addToOrder($productId)
    {
        $product = collect($this->products)->firstWhere('id', $productId);
        if (!$product) return;

        $qty = $product['qty'] ?? 1;
        if ($qty < 1) $qty = 1;

        if (isset($this->order[$productId])) {
            $this->order[$productId]['qty'] += $qty;
        } else {
            $this->order[$productId] = [
                'name'     => $product['pro_name'],
                'price'    => $product['price'],
                'qty'      => $qty,
                'price_id' => $product['price_id'], // necessary for Sell
            ];
        }
    }

    /** Remove item from order */
    public function removeFromOrder($productId)
    {
        unset($this->order[$productId]);
    }

    /** Clear order */
    public function clearOrder()
    {
        $this->order = [];
        $this->showReceipt = false;
    }

    /** Total after discount */
    public function getTotalProperty()
    {
        $subtotal = collect($this->order)->sum(fn($item) => $item['price'] * $item['qty']);
        return $subtotal - ($subtotal * ($this->discount / 100));
    }

    /** Generate invoice and sell records */
    public function generateReceipt()
    {

        if (empty($this->order)) {
            $this->dispatch('alert', [
                'type' => 'error',
                'message' => 'No products in order!'
            ], ['to' => 'window']);
            return;
        }

        DB::beginTransaction();
        try {
            $employee = Employee::where('user_id', Auth::id())->first();
            if (!$employee) throw new \Exception("No employee found for this user.");

            $invoice = Invoice::create([
                'emp_id' => $employee->id,
                'cus_id' => $this->selectedCustomer ?? 1,
                'discount' => $this->discount ?? 0,
                'status' => 1,
                'datetimes' => now(),
            ]);

            foreach ($this->order as $item) {
                if (!$item['price_id']) {
                    throw new \Exception("Missing price ID for product: {$item['name']}");
                }

                Sell::create([
                    'invoice_id' => $invoice->id,
                    'pro_price_id' => $item['price_id'],
                    'qty' => $item['qty'],
                    'status' => 1,
                ]);
            }

            DB::commit();
            $this->showReceipt = true;

            $this->dispatch('alert', [
                'type' => 'success',
                'message' => 'Invoice created successfully!'
            ], ['to' => 'window']);
        } catch (\Exception $e) {
            DB::rollBack();
            $this->dispatch('alert', [
                'type' => 'error',
                'message' => 'Failed to create invoice: ' . $e->getMessage()
            ], ['to' => 'window']);
        }
    }

    /** Close receipt modal & reset */
    public function closeReceipt()
    {
        $this->showReceipt = false;
        $this->clearOrder();
    }

    public function render()
    {
        return view('livewire.menu', [
            'products' => $this->products,
            'categories' => $this->categories,
            'order' => $this->order,
            'total' => $this->total,
        ]);
    }
}
