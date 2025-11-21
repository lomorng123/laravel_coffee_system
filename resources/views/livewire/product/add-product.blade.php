<div class="w-full min-h-screen overflow-scroll bg-gray-100 p-6">
    <div class="max-w-4xl mx-auto p-8 bg-white rounded-2xl shadow-xl">
        <h2 class="text-3xl font-semibold text-gray-800 mb-6 border-b pb-3">Add Product</h2>

        <form wire:submit.prevent="saveProduct" class="space-y-6" enctype="multipart/form-data">

            <!-- Product Name -->
            <div class="flex items-center gap-4">
                <label class="w-1/4 text-gray-700 font-medium">Product Name</label>
                <input type="text" placeholder="Enter product name" wire:model.defer="pro_name"
                    class="w-3/4 px-5 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                
            </div>

            <!-- Category -->
            <div class="flex items-center gap-4">
                <label class="w-1/4 text-gray-700 font-medium">Category</label>
                <select wire:model.defer="cat_id"
                    class="w-3/4 px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                    <option value="">Select a category</option>
                    @foreach($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->cat_name }}</option>
                    @endforeach
                </select>
                
            </div>

            <!-- Price -->
            <div class="flex items-center gap-4">
                <label class="w-1/4 text-gray-700 font-medium">Price</label>
                <input type="text" placeholder="Enter price" wire:model.defer="price"
                    class="w-3/4 px-5 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                
            </div>

            <!-- Product Image -->
            <div class="flex flex-col gap-2">
                <div class="flex items-center gap-4">
                    <label class="w-1/4 text-gray-700 font-medium">Product Image</label>
                    <input type="file" wire:model="picture"
                        class="w-3/4 text-gray-700 border border-gray-300 rounded-xl px-3 py-2 cursor-pointer focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                   
                </div>

                <!-- Preview Image -->
                @if ($picture)
                <div class="mt-2 flex justify-center">
                    <img src="{{ $picture->temporaryUrl() }}" alt="Preview" class="rounded-xl shadow-md w-24 h-24 object-cover">
                </div>
                @endif
            </div>


            <!-- Submit Button -->
            <div class="flex justify-center mt-4">
                <button type="submit"
                    class="px-8 py-3 cursor-pointer bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-semibold shadow-lg transition transform hover:scale-105">
                    Add Product
                </button>
            </div>

        </form>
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
</script>
@endscript