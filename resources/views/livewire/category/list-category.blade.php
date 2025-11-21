<div>
    <div class="max-w-7xl mx-auto p-6 bg-white rounded-2xl shadow-lg mt-6">
        <!-- Table Header -->
        <h2 class="text-2xl font-semibold text-gray-800 mb-4 border-b pb-2">List of Categories</h2>

        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-100 sticky top-0">
                    <tr>
                        <th class="px-6 py-3 text-left font-semibold text-gray-600">ID</th>
                        <th class="px-6 py-3 text-left font-semibold text-gray-600">Category Name</th>
                        <th class="px-6 py-3 text-left font-semibold text-gray-600">Description</th>
                        <th class="px-6 py-3 text-left font-semibold text-gray-600">Created At</th>
                        <th class="px-6 py-3 text-left font-semibold text-gray-600">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($categories as $category)
                    <tr class="hover:bg-blue-50 transition-colors">
                        <td class="px-6 py-4 text-gray-500">{{ $category->id }}</td>
                        <td class="px-6 py-4 font-medium text-gray-900">{{ $category->cat_name }}</td>
                        <td class="px-6 py-4 text-gray-500">{{ $category->description ?: 'Drink' }}</td>
                        <td class="px-6 py-4 text-gray-500">{{ $category->created_at }}</td>
                        <td class="px-6 py-4 space-x-2">
                            <button wire:click="openEditModal({{ $category->id }})"
                                class="px-4 py-2 cursor-pointer bg-blue-600 hover:bg-blue-700 text-white rounded-lg shadow-sm transition transform hover:scale-105">
                                <i class="fa-solid fa-pen-to-square"></i> Edit
                            </button>
                            <button wire:click="deleteCategory({{ $category->id }})"
                                class="px-4 py-2 cursor-pointer bg-red-600 hover:bg-red-700 text-white rounded-lg shadow-sm transition transform hover:scale-105">
                                <i class="fa-solid fa-trash"></i> Delete
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-4 text-center text-gray-500">
                            No categories found.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Edit Category Modal -->
    <div
        x-data="{ open: @entangle('isEditModalOpen') }"
        x-show="open"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 scale-90"
        x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-90"
        class="fixed inset-0 flex items-center justify-center z-50">

        <!-- Overlay -->
        <div
            class="fixed inset-0"
            @click="open = false"></div>

        <!-- Modal Card -->
        <div
            class="bg-white rounded-2xl shadow-xl max-w-lg w-full mx-4 p-6 z-50 relative">

            <!-- Modal Header -->
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-xl font-semibold text-gray-800">Edit Category</h3>
                <button
                    @click="open = false; $wire.resetEditForm()"
                    class="text-gray-400 hover:text-gray-600 transition">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <!-- Modal Form -->
            <form wire:submit.prevent="updateCategory" class="space-y-4">

                <div>
                    <label class="block text-gray-700 font-medium mb-2">Category Name</label>
                    <input
                        type="text"
                        wire:model.defer="cat_name"
                        placeholder="Enter category name"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 transition"
                        >
                   
                </div>

                <div>
                    <label class="block text-gray-700 font-medium mb-2">Description</label>
                    <textarea
                        wire:model.defer="description"
                        placeholder="Enter description (optional)"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 transition"></textarea>
                   
                </div>

                <!-- Modal Actions -->
                <div class="flex justify-end gap-3 mt-4">
                    <button
                        type="button"
                        @click="open = false; $wire.resetEditForm()"
                        class="px-4 py-2 bg-gray-200 hover:bg-gray-300 rounded-lg font-medium transition">
                        Cancel
                    </button>
                    <button
                        type="submit"
                        class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium shadow-md transition">
                        Update
                    </button>
                </div>

            </form>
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
            title: "តើអ្នកប្រាកដថាចង់លុបបុគ្គលិកនេះមែនទេ?",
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