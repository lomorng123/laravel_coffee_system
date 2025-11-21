<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Employee;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Title;

class AddEmployee extends Component
{
    use WithFileUploads;

    public $employee_id;
    public $first_name, $last_name, $gender, $phone, $image;

    public function mount()
    {
        // Load data when editing
        if (request()->has('edit')) {
            $employee = Employee::find(request('edit'));

            if ($employee) {
                $this->employee_id = $employee->id;
                $this->first_name = $employee->first_name;
                $this->last_name = $employee->last_name;
                $this->gender = $employee->gender;
                $this->phone = $employee->phone;
                $this->image = $employee->image; // old image path
            }
        }
    }

    public function saveEmployee()
    {
        try {
            $this->validate([
                'first_name' => 'required|string',
                'last_name'  => 'required|string',
                'gender'     => 'required|string',
                'phone'      => 'required|numeric',
                'image'      => $this->employee_id
                                ? 'nullable|image|mimes:jpg,jpeg,png|max:2048'
                                : 'required|image|mimes:jpg,jpeg,png|max:2048',
            ]);

            // Upload new image if selected
            $imagePath = null;

            if ($this->image && is_object($this->image)) {
                $imagePath = $this->image->store('employees', 'public');
            }

            if ($this->employee_id) {
                // Update
                $employee = Employee::find($this->employee_id);

                $employee->update([
                    'user_id'    => Auth::id(),
                    'first_name' => $this->first_name,
                    'last_name'  => $this->last_name,
                    'gender'     => $this->gender,
                    'phone'      => $this->phone,
                    'image'      => $imagePath ?: $employee->image,
                ]);

                $this->dispatch('success', message: 'Employee updated successfully!');
            } else {
                // Create new
                Employee::create([
                    'user_id'    => Auth::id(),
                    'first_name' => $this->first_name,
                    'last_name'  => $this->last_name,
                    'gender'     => $this->gender,
                    'phone'      => $this->phone,
                    'image'      => $imagePath,
                ]);

                $this->dispatch('success', message: 'Employee added successfully!');
            }

            $this->reset();
            return $this->redirect('/employee', navigate: true);

        } catch (ValidationException $e) {
            foreach ($e->validator->errors()->all() as $error) {
                $this->dispatch('error', message: $error);
            }
        }
    }

    public function cancelEdit()
    {
        $this->reset();
        return $this->redirect('/employee/add', navigate: true);
    }

    #[Title('Add Employee')]
    public function render()
    {
        return view('livewire.add-employee');
    }
}
