<?php

namespace App\Livewire\Product;

use App\Models\Product;
use App\Models\Category;
use App\Models\ProductPrice;
use App\Models\Employee;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AddProduct extends Component
{
    use WithFileUploads;

    public $pro_name;
    public $cat_id;
    public $price;
    public $picture;

    public function render()
    {
        $categories = Category::all(); // fetch all categories
        return view('livewire.product.add-product', compact('categories'));
    }

    protected $rules = [
        'pro_name' => 'required|string|max:255',
        'cat_id'   => 'required|exists:categories,id',
        'price'    => 'required|numeric|min:0',
        'picture'  => 'required|image|max:2048', // 2MB max
    ];

    public function saveProduct()
    {
        try {
            $this->validate();

            // Upload image
            $imagePath = $this->picture->store('products', 'public');

            // Create product
            $product = Product::create([
                'pro_name' => $this->pro_name,
                'cat_id'   => $this->cat_id,
                'picture'  => $imagePath,
                'status'   => 1,
            ]);

            // Get authenticated employee
            $employee = Employee::where('user_id', Auth::id())->first();

            if (!$employee) {
                throw new \Exception('Authenticated user is not an employee.');
            }

            // Save initial price
            ProductPrice::create([
                'pro_id' => $product->id,
                'emp_id' => $employee->id,
                'price'  => $this->price,
                'status' => 1,
            ]);

            // Reset form
            $this->reset(['pro_name', 'cat_id', 'price', 'picture']);

            // Notify user
            $this->dispatch('success', message: 'Product added successfully!');
        } catch (ValidationException $e) {
            foreach ($e->validator->errors()->all() as $error) {
                $this->dispatch('error', message: $error);
            }
        } catch (\Exception $e) {
            $this->dispatch('error', message: $e->getMessage());
        }
    }
}
