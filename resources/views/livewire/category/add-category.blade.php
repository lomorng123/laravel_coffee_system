<div class="mx-auto mt-10 p-6 bg-white rounded-lg w-full">
    <h2 class="text-2xl font-bold mb-6 text-gray-800">Add New Category</h2>

    @if (session()->has('message'))
        <div class="bg-green-100 text-green-800 p-3 rounded mb-4">
            {{ session('message') }}
        </div>
    @endif

    <form wire:submit.prevent="addCategory" class="space-y-6">

        <!-- Category Name -->
        <div>
            <label for="cat_name" class="block text-gray-700 font-medium mb-2">Category Name</label>
            <input type="text" id="cat_name" wire:model="cat_name"
                   class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                   placeholder="Enter category name">
            @error('cat_name')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Description -->
        <div>
            <label for="descrption" class="block text-gray-700 font-medium mb-2">Description</label>
            <textarea id="descrption" rows="4" wire:model="description"
                      class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                      placeholder="Enter category description (optional)"></textarea>
            @error('descrption')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Submit Button -->
        <div>
            <button type="submit"
                    class="bg-blue-600 cursor-pointer text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition duration-300">
                Save Category
            </button>
        </div>
    </form>
</div>
@script
<script>
    window.addEventListener('error', event => {
        alertify.error(event.detail.message);
    });
</script>
@endscript