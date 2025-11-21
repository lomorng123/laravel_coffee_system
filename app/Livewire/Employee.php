<?php

namespace App\Livewire;

use App\Models\Employee as ModelsEmployee;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class Employee extends Component
{
    use WithPagination;

    public $search = '';
    public $employee_id;
    public $first_name;
    public $last_name;
    public $gender;
    public $phone;
    public $email;

    protected $paginationTheme = 'tailwind';

    // ✅ Fixed: Use ModelsEmployee not Employee (avoid recursion)
    public function editEmployee($id)
    {
        $employee = ModelsEmployee::findOrFail($id);

        $this->resetValidation();

        $this->employee_id = $employee->id;
        $this->first_name = $employee->first_name;
        $this->last_name = $employee->last_name;
        $this->gender = $employee->gender;
        $this->phone = $employee->phone;
        $this->email = $employee->email;

        // Optionally redirect to edit page
        $this->redirect('/employee/add?edit=' . $id, navigate: true);
    }

    public function detailEmployee($id)
    {
        if ($this->employee_id === $id) {
            $this->cancelDetailEmployee();
            return;
        }

        $employee = ModelsEmployee::findOrFail($id);

        $this->employee_id = $employee->id;
        $this->first_name = $employee->first_name;
        $this->last_name = $employee->last_name;
        $this->gender = $employee->gender;
        $this->phone = $employee->phone;
        $this->email = $employee->email;
    }

    public function cancelDetailEmployee()
    {
        $this->reset(['employee_id', 'first_name', 'last_name', 'gender', 'phone', 'email']);
    }

    public function deleteEmployee($id)
    {
        $this->dispatch('confirm', id: $id);
    }

    #[On('delete')]
    public function delete($id)
    {
        $employee = ModelsEmployee::findOrFail($id);
        $employee->status = 0;
        $employee->save();

        $this->dispatch('success', message: 'លុបជោគជ័យ');
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $employees = ModelsEmployee::query()
            ->when($this->search, function ($query) {
                $query->where('first_name', 'like', '%' . $this->search . '%')
                    ->orWhere('last_name', 'like', '%' . $this->search . '%')
                    ->orWhere('phone', 'like', '%' . $this->search . '%')
                    ->orWhere('gender', 'like', '%' . $this->search . '%')
                    ->orWhere('email', 'like', '%' . $this->search . '%');
            })
            ->where('status', 1)
            ->latest()
            ->paginate(2);

        return view('livewire.employee', compact('employees'));
    }
}
