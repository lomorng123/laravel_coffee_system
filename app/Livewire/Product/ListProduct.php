<?php

namespace App\Livewire\Product;

use App\Models\Product;
use Livewire\Component;
use Livewire\Attributes\On;
use App\Models\ProductPrice;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class ListProduct extends Component
{
    use WithFileUploads;

    // Modal state
    public $showEditModal = false;

    // Fields
    public $edit_id;
    public $pro_name;
    public $cat_id;
    public $price;
    public $picture;
    public $oldImage;

    protected $rules = [
        'pro_name' => 'required|string|max:255',
        'cat_id'   => 'required|exists:categories,id',
        'price'    => 'required|numeric|min:0',
        'picture'  => 'nullable|image|max:2048', // picture optional on edit
    ];

    // -----------------------------------
    // OPEN EDIT MODAL
    // -----------------------------------
    public function editProduct($id)
    {
        $product = Product::findOrFail($id);

        $this->edit_id  = $id;
        $this->pro_name = $product->pro_name;
        $this->cat_id   = $product->cat_id;
        $this->oldImage = $product->picture;
        $this->price    = $product->latestPrice->price ?? 0;

        $this->showEditModal = true;
    }

    // -----------------------------------
    // UPDATE PRODUCT
    // -----------------------------------
    public function updateProduct()
    {
        try {
            $this->validate();

            $product = Product::findOrFail($this->edit_id);

            $product->pro_name = $this->pro_name;
            $product->cat_id = $this->cat_id;

            // Update image only if new image selected
            if ($this->picture) {
                $imagePath = $this->picture->store('products', 'public');
                $product->picture = $imagePath;
            }

            $product->save();

            // Save new price record
            $employee = Auth::user();

            ProductPrice::create([
                'pro_id' => $product->id,
                'emp_id' => $employee->id,
                'price'  => $this->price,
                'status' => 1,
            ]);

            $this->dispatch('success', message: 'Product updated successfully!');
            $this->closeEditModal();

        } catch (ValidationException $e) {
            foreach ($e->validator->errors()->all() as $error) {
                $this->dispatch('error', message: $error);
            }
        }
    }

    // -----------------------------------
    // CLOSE MODAL
    // -----------------------------------
    public function closeEditModal()
    {
        $this->reset(['showEditModal', 'edit_id', 'pro_name', 'cat_id', 'price', 'picture', 'oldImage']);
    }

    // -----------------------------------
    // DELETE PRODUCT
    // -----------------------------------
    public function deleteProduct($id)
    {
        $this->dispatch('confirm', id: $id);
    }

    #[On('delete')]
    public function delete($id)
    {
        $product = Product::find($id);

        if ($product) {
            $product->status = 0;
            $product->save();

            $this->dispatch('success', message: 'Product deleted successfully!');
        } else {
            $this->dispatch('error', message: 'Product not found.');
        }
    }

    // -----------------------------------
    // DATA RENDER
    // -----------------------------------
    public function render()
    {
        return view('livewire.product.list-product', [
            'products'   => Product::where('status', 1)->latest()->get(),
            'categories' => \App\Models\Category::where('status', 1)->get(),
        ]);
    }
}
