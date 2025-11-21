<div class="bg-gray-100 min-h-screen p-6">
    <div class="max-w-7xl mx-auto bg-white rounded-2xl shadow-lg overflow-hidden">

        <!-- Header -->
        <div class="flex justify-between items-center p-6 border-b border-gray-200">
            <h2 class="text-xl sm:text-2xl font-semibold text-gray-800">Employee Management</h2>

            <a href="{{ url('/employee/add') }}" wire:navigate
                class="inline-flex items-center bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-xl shadow transition">
                <i class="fas fa-user-plus mr-2"></i> Add Employee
            </a>
        </div>

        <!-- Content -->
        <div class="p-6 flex flex-col gap-6">

            <!-- Search -->
            <div class="flex flex-col sm:flex-row justify-between items-center gap-4">
                <label class="text-gray-700 font-medium">Search Employee:</label>

                <input type="text" wire:model.live.debounce.300ms="search"
                    placeholder="Enter name, phone, or email"
                    class="w-full sm:w-2/3 px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none shadow-sm transition">
            </div>

            <!-- Table -->
            <div class="overflow-x-auto">
                <table class="min-w-full bg-white border border-gray-200 rounded-xl shadow-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="py-3 px-4 border-b"></th>
                            <th class="py-3 px-4 border-b text-left text-gray-600 font-medium">Image</th>
                            <th class="py-3 px-4 border-b text-left text-gray-600 font-medium">First Name</th>
                            <th class="py-3 px-4 border-b text-left text-gray-600 font-medium">Last Name</th>
                            <th class="py-3 px-4 border-b text-left text-gray-600 font-medium">Phone</th>
                            <th class="py-3 px-4 border-b text-left text-gray-600 font-medium">Gender</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($employees as $employee)
                        <tr class="hover:bg-gray-50 transition">

                            <!-- Action Buttons -->
                            <td class="py-3 px-4 border-b">
                                <div class="flex items-center gap-2">

                                    <!-- Edit -->
                                    <button wire:click="editEmployee({{ $employee->id }})"
                                        class="p-2 bg-blue-500 hover:bg-blue-600 text-white rounded-lg shadow transition"
                                        title="Edit">
                                        <i class="fas fa-edit text-sm"></i>
                                    </button>

                                    <!-- Detail -->
                                    <button wire:click="detailEmployee({{ $employee->id }})"
                                        @click="$dispatch('open-employee-modal')"
                                        class="p-2 bg-yellow-500 hover:bg-yellow-600 text-white rounded-lg shadow transition"
                                        title="Details">
                                        <i class="fas fa-info-circle text-sm"></i>
                                    </button>

                                    <!-- Delete -->
                                    <button wire:click="deleteEmployee({{ $employee->id }})"
                                        class="p-2 bg-red-500 hover:bg-red-600 text-white rounded-lg shadow transition"
                                        title="Delete">
                                        <i class="fas fa-trash-alt text-sm"></i>
                                    </button>
                                </div>
                            </td>

                            <!-- Table Data -->
                            <td class="py-3 px-4 border-b text-gray-800"><img src="{{ $employee->image }}" alt=""></td>
                            <td class="py-3 px-4 border-b text-gray-800">{{ $employee->first_name }}</td>
                            <td class="py-3 px-4 border-b text-gray-800">{{ $employee->last_name }}</td>
                            <td class="py-3 px-4 border-b text-gray-700">{{ $employee->phone }}</td>
                            <td class="py-3 px-4 border-b text-gray-700">{{ $employee->gender }}</td>
                        </tr>

                        @empty
                        <tr>
                            <td colspan="6" class="py-5 text-center text-gray-500">
                                No employees found for "<strong>{{ $search }}</strong>"
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>

                <div class="mt-4">
                    {{ $employees->links() }}
                </div>
            </div>
        </div>
    </div>


    <!-- EMPLOYEE DETAIL MODAL -->
    <div x-data="{ open: @entangle('modalOpen') }"
        x-on:open-employee-modal.window="open = true">

        <div x-show="open"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="fixed inset-0 bg-black/40 backdrop-blur-sm z-50 flex items-center justify-center p-4">

            <div x-show="open"
                x-transition:enter="transition ease-out duration-300 transform"
                x-transition:enter-start="opacity-0 scale-75 translate-y-5"
                x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                x-transition:leave="transition ease-in duration-200 transform"
                x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                x-transition:leave-end="opacity-0 scale-75 translate-y-5"
                class="bg-white w-full max-w-md rounded-xl shadow-xl p-6 relative">

                <!-- Close Button -->
                <button @click="open = false" wire:click="cancelDetailEmployee"
                    class="absolute top-3 right-3 text-gray-500 hover:text-gray-700 text-xl">&times;</button>

                <!-- Body -->
                <div class="flex flex-col items-center text-center">
                    <img src="{{ asset('assets/employee/IMG_1513.png') }}"
                        class="w-36 h-44 object-cover rounded-xl shadow-md border mb-4">

                    <div class="grid grid-cols-1 gap-2 text-left w-full mb-4">
                        <p><span class="font-semibold text-gray-800">Name:</span> {{ $first_name }} {{ $last_name }}</p>
                        <p><span class="font-semibold text-gray-800">Phone:</span> {{ $phone }}</p>
                        <p><span class="font-semibold text-gray-800">Email:</span> {{ $email }}</p>
                        <p><span class="font-semibold text-gray-800">Gender:</span> {{ $gender }}</p>
                    </div>

                    <button wire:click="cancelDetailEmployee"
                        @click="open = false"
                        class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg shadow transition">
                        <i class="fas fa-arrow-left mr-2"></i> Back
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- ADD EMPLOYEE MODAL -->
    <div x-data="{ open: @entangle('addModal') }">

        <div x-show="open"
            x-transition.opacity.duration.300ms
            class="fixed inset-0 bg-black/50 flex items-center justify-center z-50">

            <div x-show="open"
                x-transition.duration.300ms
                class="bg-white w-full max-w-lg p-6 rounded-xl shadow-xl">

                <h2 class="text-xl font-semibold mb-4">Add Employee</h2>

                <div class="grid gap-3">
                    <input type="text" wire:model="first_name" class="input" placeholder="First Name">
                    <input type="text" wire:model="last_name" class="input" placeholder="Last Name">
                    <input type="text" wire:model="phone" class="input" placeholder="Phone Number">
                    <input type="text" wire:model="email" class="input" placeholder="Email">

                    <select wire:model="gender" class="input">
                        <option value="">Choose Gender</option>
                        <option>Male</option>
                        <option>Female</option>
                    </select>
                </div>

                <div class="flex justify-end gap-2 mt-5">
                    <button class="btn-gray" @click="open=false">Cancel</button>
                    <button class="btn-primary" wire:click="saveEmployee">Save</button>
                </div>
            </div>
        </div>
    </div>

</div>
<!-- SCRIPTS -->
@script
<script>
    window.addEventListener("success", (event) => {
        alertify.success(event.detail.message);
    });

    $wire.on("confirm", (event) => {
        Swal.fire({
            title: "តើអ្នកប្រាកដថាចង់លុបបុគ្គលិកនេះមែនទេ?",
            text: "ទិន្នន័យនេះនឹងត្រូវលុបចោលចេញពីប្រព័ន្ធ។",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "បាទ/ចាស, លុប!",
            cancelButtonText: "បោះបង់"
        }).then(result => {
            if (result.isConfirmed) {
                $wire.dispatch("delete", {
                    id: event.id
                });
            }
        });
    });
</script>
@endscript