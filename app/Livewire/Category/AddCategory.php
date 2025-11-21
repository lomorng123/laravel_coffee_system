<?php

namespace App\Livewire\Category;

use App\Models\Category;
use Illuminate\Validation\ValidationException;
use Livewire\Component;

class AddCategory extends Component
{
    public $cat_name, $description;
    public function addCategory()
    {
        try {
            $this->validate([
                'cat_name' => 'required|string|unique:categories,cat_name',
                'description' => 'nullable'
            ]);

            Category::create([
                'cat_name' => $this->cat_name,
                'description' => $this->description
            ]);

            $this->reset(['cat_name', 'description']);
            $this->dispatch('success', message: 'Category create successfully');
 
        } catch (ValidationException $e) {
            foreach ($e->validator->errors()->all() as $error) {
                $this->dispatch('error', message: $error);
            }
        }
    }
    public function render()
    {
        return view('livewire.category.add-category');
    }
}
