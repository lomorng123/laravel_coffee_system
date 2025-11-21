<div class="p-6 bg-gray-100 min-h-screen">

    <!-- Title -->
    <h1 class="text-3xl font-bold mb-6">Product List</h1>

    <!-- Product Table -->
    <div class="bg-white shadow-md rounded-xl overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Image</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Product</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Category</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Price</th>
                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($products as $index => $product)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap">{{ $index + 1 }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        @if($product->picture)
                        <img src="{{ asset('storage/' . $product->picture) }}" alt="{{ $product->pro_name }}" class="w-16 h-16 object-cover rounded-lg">
                        @else
                        <span class="text-gray-400">No Image</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">{{ $product->pro_name }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">{{ $product->category->cat_name ?? 'N/A' }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">${{ number_format($product->latestPrice->price ?? 0, 2) }}</td>

                    <td class="px-6 py-4 whitespace-nowrap">
                        <button wire:click="editProduct({{ $product->id }})" class="px-3 py-1 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition">Edit</button>
                        <button wire:click="deleteProduct({{ $product->id }})" class="px-3 py-1 bg-red-500 text-white rounded-lg hover:bg-red-600 transition">Delete</button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-4 text-center text-gray-500">No products found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Edit Modal -->
    @if($showEditModal)
    <div
        x-data="{ show: @entangle('showEditModal') }"
        x-show="show"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 -translate-y-10 scale-95"
        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 translate-y-0 scale-100"
        x-transition:leave-end="opacity-0 -translate-y-10 scale-95"
        class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-lg sm:max-w-md p-6 relative transform transition-all">

            <!-- Modal Header -->
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-2xl font-semibold text-gray-800">Edit Product</h2>
                <button @click="show=false; $wire.closeEditModal()" class="text-gray-400 hover:text-gray-600 text-2xl">&times;</button>
            </div>

            <!-- Modal Body -->
            <form wire:submit.prevent="updateProduct" class="space-y-5">

                <div class="space-y-4">

                    <!-- Product Name -->
                    <div class="relative">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Product Name</label>
                        <input type="text" wire:model.defer="pro_name"
                            placeholder="Enter product name"
                            class="mt-1 block w-full rounded-xl border border-gray-300 px-4 py-2 text-gray-900 shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all sm:text-sm">
                        @error('pro_name')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Category -->
                    <div class="relative">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Category</label>
                        <select wire:model.defer="cat_id"
                            class="mt-1 block w-full rounded-xl border border-gray-300 px-4 py-2 text-gray-900 shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all sm:text-sm">
                            <option value="">Select Category</option>
                            @foreach($categories as $category)
                            <option value="{{ $category->id }}" @selected($cat_id==$category->id)>{{ $category->cat_name }}</option>
                            @endforeach
                        </select>
                        @error('cat_id')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Price -->
                    <div class="relative">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Price</label>
                        <input type="number" wire:model.defer="price" step="0.01" placeholder="0.00"
                            class="mt-1 block w-full rounded-xl border border-gray-300 px-4 py-2 text-gray-900 shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all sm:text-sm">
                        @error('price')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                </div>


                <!-- Picture Upload -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Picture</label>

                    <!-- Custom file input -->
                    <div class="relative w-full">
                        <input type="file" wire:model="picture" accept="image/*"
                            class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" />

                        <div
                            class="flex items-center justify-between border border-gray-300 rounded-xl px-4 py-2 shadow-sm bg-white hover:border-blue-500 transition-all">
                            <span class="text-gray-500">Choose a file...</span>
                            <span class="px-3 py-1 bg-blue-500 text-white rounded-lg text-sm hover:bg-blue-600 transition">Browse</span>
                        </div>
                    </div>

                    <!-- Preview -->
                    <div class="mt-4 flex items-center gap-4">
                        @if($picture)
                        <img src="{{ $picture->temporaryUrl() }}" class="w-28 h-28 object-cover rounded-xl shadow-md border border-gray-200">
                        @elseif($oldImage)
                        <img src="{{ asset('storage/' . $oldImage) }}" class="w-28 h-28 object-cover rounded-xl shadow-md border border-gray-200">
                        @endif
                    </div>

                    <!-- Error -->
                    @error('picture')
                    <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span>
                    @enderror
                </div>


                <!-- Buttons -->
                <div class="flex justify-end gap-3 mt-4">
                    <button type="button" @click="show=false; $wire.closeEditModal()"
                        class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">Cancel</button>
                    <button type="submit"
                        class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">Update</button>
                </div>

            </form>
        </div>
    </div>
    @endif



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
            title: "តើអ្នកប្រាកដថាចង់លុបផលិតផលនេះមែនទេ?",
            text: "ទិន្នន័យនេះនឹងត្រូវលុបចោល។",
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