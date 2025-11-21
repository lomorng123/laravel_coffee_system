<div class="bg-gray-100 bg-opacity-40 min-h-screen p-6 space-y-6 relative">

    <!-- Add Customer Button -->
    <button @click="$dispatch('open-customer-modal')"
        class="fixed bottom-6 right-6 bg-blue-600 hover:bg-blue-700 text-white font-medium px-6 py-3 rounded-full shadow-lg flex items-center gap-2 transition transform hover:scale-105 z-50">
        <i class="fa-solid fa-plus"></i> Add Customer
    </button>

    <!-- Customer Modal -->
    <div x-data="{ open: false }"
        x-show="open"
        x-on:open-customer-modal.window="open = true"
        x-on:close-customer-modal.window="open = false"
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 bg-opacity-50">

        <div x-show="open"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 scale-90"
            x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-90"
            class="bg-white w-full max-w-3xl rounded-2xl shadow-2xl overflow-hidden p-8 relative">

            <!-- Close Button -->
            <button @click="open = false"
                class="absolute top-3 right-3 text-gray-400 hover:text-gray-600 text-2xl font-bold">&times;</button>

            <!-- Form Header -->
            <h2 class="text-2xl font-semibold text-gray-800 mb-6 border-b pb-2 text-center">
                {{ $customer_id ? 'Edit Customer' : 'Add New Customer' }}
            </h2>

            <!-- Customer Form -->
            <form wire:submit.prevent="{{ $customer_id ? 'updateCustomer' : 'saveCustomer' }}" class="space-y-6">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Customer Name -->
                    <div class="flex flex-col">
                        <label class="mb-1 text-gray-700 font-medium">Customer Name</label>
                        <input type="text" wire:model="cus_name"
                            class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 transition duration-200">
                    </div>

                    <!-- Gender -->
                    <div class="flex flex-col">
                        <label class="mb-1 text-gray-700 font-medium">Gender</label>
                        <select wire:model="gender"
                            class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 transition duration-200">
                            <option value="">Select Gender</option>
                            <option value="Male">ប្រុស</option>
                            <option value="female">ស្រី</option>
                        </select>
                    </div>

                    <!-- Telephone -->
                    <div class="flex flex-col md:col-span-2">
                        <label class="mb-1 text-gray-700 font-medium">Phone Number</label>
                        <input type="text" wire:model="tel"
                            class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 transition duration-200">
                    </div>
                </div>

                <!-- Buttons -->
                <div class="flex flex-wrap gap-4 justify-end">
                    <button type="submit"
                        class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg shadow-md transition transform hover:scale-105">
                        {{ $customer_id ? 'Update Customer' : 'Add Customer' }}
                    </button>

                    @if($customer_id)
                    <button type="button" wire:click="cancelEdit" @click="open = false"
                        class="px-6 py-2 bg-gray-500 hover:bg-gray-600 text-white font-medium rounded-lg shadow-md transition transform hover:scale-105">
                        Cancel
                    </button>
                    @endif
                </div>

            </form>
        </div>
    </div>

    <!-- Customer List Table -->
    <div class="max-w-7xl mx-auto bg-white rounded-2xl shadow-lg overflow-hidden p-6 transition-all duration-300">
        <h2 class="text-2xl font-semibold text-gray-800 mb-4 border-b pb-2">Customer List</h2>

        <!-- Search -->
        <div class="mb-4 flex justify-center">
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Search customers..."
                class="w-full md:w-1/2 px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 transition duration-300">
        </div>


        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-100 sticky top-0">
                    <tr>
                        <th class="px-6 py-3 text-left font-semibold text-gray-600"></th>
                        <th class="px-6 py-3 text-left font-semibold text-gray-600">ID</th>
                        <th class="px-6 py-3 text-left font-semibold text-gray-600">Customer Name</th>
                        <th class="px-6 py-3 text-left font-semibold text-gray-600">Gender</th>
                        <th class="px-6 py-3 text-left font-semibold text-gray-600">Phone Number</th>
                        <th class="px-6 py-3 text-left font-semibold text-gray-600">Created At</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse ($customers as $customer)
                    <tr class="hover:bg-blue-50 transition-colors">
                        <td class="px-6 py-4 space-x-2">
                            <a href="#customer" wire:click="editCustomer({{ $customer->id }})"
                                @click="$dispatch('open-customer-modal')"
                                class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg shadow-sm transition transform hover:scale-105 focus:ring-2 focus:ring-blue-500">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </a>
                            <a wire:click="deleteCustomer({{ $customer->id }})"
                                class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white font-medium rounded-lg shadow-sm transition transform hover:scale-105 focus:ring-2 focus:ring-red-500">
                                <i class="fa-solid fa-trash"></i>
                            </a>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500">{{ $customer->id }}</td>
                        <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $customer->cus_name }}</td>
                        <td class="px-6 py-4 text-sm text-gray-500">{{ $customer->gender }}</td>
                        <td class="px-6 py-4 text-sm text-gray-500">{{ $customer->tel }}</td>
                        <td class="px-6 py-4 text-sm text-gray-500">{{ $customer->created_at->format('d-m-Y') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-gray-500 py-4">
                            Not found
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="mt-4">
                {{ $customers->links() }}
            </div>
        </div>
    </div>

</div>

@script
<script>
    window.addEventListener('success', event => {
        alertify.success(event.detail.message);
    });
    window.addEventListener('error', event => {
        alertify.error(event.detail.message);
    });

    $wire.on("confirm", (event) => {
        Swal.fire({
            title: "តើអ្នកប្រាកដថាចង់លុបអតិថិជននេះមែនទេ?",
            text: "ទិន្នន័យនេះនឹងត្រូវលុបចោលចេញចោល។",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "បាទ/ចាស, លុប!",
            cancelButtonText: 'បោះបង់'
        }).then((result) => {
            if (result.isConfirmed) {
                $wire.dispatch("delete", {
                    id: event.id
                })
            }
        });
    });
</script>
@endscript