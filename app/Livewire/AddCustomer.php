<?php

namespace App\Livewire;

use App\Models\Customer;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class AddCustomer extends Component
{
    use WithPagination;
    public $cus_name, $gender, $tel, $customer_id;
    public $search = '';

    protected $paginationTheme = 'tailwind';
    public function updatingSearch()
    {
        $this->resetPage();
    }
    public function saveCustomer()
    {
        try {
            $this->validate(
                [
                    'cus_name' => 'required|string',
                    'gender' => 'required',
                    'tel' => 'required|numeric'
                ],
                [
                    'cus_name.required' => 'សូមបញ្ជូលឈ្មោះ',
                    'cus_name.string' => 'Customer name must be a valid string.',
                    'gender.required' => 'សូមជ្រើសរើសភេទ',
                    'tel.required' => 'សូមបញ្ជូលលេខទូរសព្ទ',
                    'tel.numeric' => 'Telephone number must contain only digits.',
                ]
            );

            Customer::create([
                'cus_name' => $this->cus_name,
                'gender' => $this->gender,
                'tel' => $this->tel
            ]);

            $this->reset(['cus_name', 'gender', 'tel']); // Reset form
            $this->dispatch('close-customer-modal'); // <- closes modal
            // ✅ Success alert
            $this->dispatch('success', message: 'Customer added successfully!');
        } catch (\Illuminate\Validation\ValidationException $e) {
            // ✅ Loop through all validation messages and send each via Alertify
            foreach ($e->validator->errors()->all() as $error) {
                $this->dispatch('error', message: $error);
            }
        }
    }


    public function editCustomer($id)
    {
        $customer = Customer::findOrFail($id);

        $this->resetValidation(); // ✅ Clear old validation errors

        $this->customer_id = $customer->id;
        $this->cus_name = $customer->cus_name;
        $this->gender = $customer->gender;
        $this->tel = $customer->tel;
    }

    public function updateCustomer()
    {
        try {
            $this->validate(
                [
                    'cus_name' => 'required|string',
                    'gender' => 'required',
                    'tel' => 'required|numeric'
                ],
                [
                    'cus_name.required' => 'សូមបញ្ជូលឈ្មោះ',
                    'cus_name.string' => 'Customer name must be a valid string.',
                    'gender.required' => 'សូមជ្រើសរើសភេទ',
                    'tel.required' => 'សូមបញ្ជូលលេខទូរសព្ទ',
                    'tel.numeric' => 'Telephone number must contain only digits.',
                ]
            );

            if ($this->customer_id) {

                $customer = Customer::findOrFail($this->customer_id);
                $customer->update([
                    'cus_name' => $this->cus_name,
                    'gender' => $this->gender,
                    'tel' => $this->tel
                ]);

                $this->reset(['cus_name', 'gender', 'tel', 'customer_id']); // Reset form
                $this->dispatch('close-customer-modal'); // <- closes modal
                $this->dispatch('success', message: 'Customer updated successfully!');
            }
            
        } catch (\Illuminate\Validation\ValidationException $e) {
            // ✅ Loop through all validation messages and send each via Alertify
            foreach ($e->validator->errors()->all() as $error) {
                $this->dispatch('error', message: $error);
            }
        }
    }
    public function cancelEdit()
    {
        $this->reset(['cus_name', 'gender', 'tel', 'customer_id']);
        $this->resetValidation(); // ✅ Clear old validation errors
    }

    // public function deleteCustomer($id)
    // {
    //     $customer = Customer::findOrFail($id);
    //     $customer->status = 0;
    //     $customer->save();

    //     $this->dispatch('success', message: 'Customer deleted successfully!');
    // }

    public function deleteCustomer($id)
    {
        $this->dispatch("confirm", id: $id);
    }

    #[On('delete')]
    public function delete($id)
    {
        $customer = Customer::findOrFail($id);
        $customer->status = 0;
        $customer->save();
        $this->dispatch('success', message: 'លុបជោគជ័យ');
    }
    public function render()
    {
        $customers = Customer::query()
            ->when($this->search, function ($query) {
                $query->where('cus_name', 'like', '%' . $this->search . '%')
                    ->orWhere('tel', 'like', '%' . $this->search . '%')
                    ->orWhere('gender', 'like', '%' . $this->search . '%');
            })
            ->latest()
            ->where('status', 1)->paginate(5);

        return view('livewire.add-customer', compact('customers'));
    }
}
