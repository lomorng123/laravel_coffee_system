<?php

namespace App\Livewire\Category;

use Livewire\Component;
use App\Models\Category;
use Livewire\Attributes\On;
use Illuminate\Validation\ValidationException;

class ListCategory extends Component
{

    public $isEditModalOpen = false;
    public $categoryId;
    public $cat_name;
    public $description;
    public function deleteCategory($id)
    {
        $this->dispatch('confirm', id: $id);
    }

    #[On('delete')]
    public function delete($id)
    {
        $category = Category::find($id);
        if ($category) {
            $category->status = 0;
            $category->save();
            $this->dispatch('success', message: 'Category deleted successfully');
        } else {
            $this->dispatch('error', message: 'Category not found');
        }
    }



    public function openEditModal($id)
    {
        $category = Category::findOrFail($id);
        $this->categoryId = $category->id;
        $this->cat_name = $category->cat_name;
        $this->description = $category->description;
        $this->isEditModalOpen = true;
    }

    public function updateCategory()
    {
        try {
            $this->validate([
                'cat_name' => 'required|string|unique:categories,cat_name,' . $this->categoryId,
                'description' => 'nullable|string',
            ]);

            $category = Category::findOrFail($this->categoryId);

            // If empty string, convert to null
            $category->update([
                'cat_name' => $this->cat_name,
                'description' => $this->description ?: null,
            ]);

            // Close modal and reset form
            $this->isEditModalOpen = false;
            $this->reset(['categoryId', 'cat_name', 'description']);

            // Use browser event for JS
            $this->dispatch('success', message: 'Category updated successfully!');
        } catch (ValidationException $e) {
            foreach ($e->validator->errors()->all() as $error) {
                $this->dispatch('error', message: $error);
            }
        }
    }



    public function render()
    {
        return view('livewire.category.list-category', [
            'categories' => Category::latest()->where('status', 1)->get()
        ]);
    }
}
