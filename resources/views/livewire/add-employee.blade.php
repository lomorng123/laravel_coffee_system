<div class="bg-gray-100 overflow-y-auto p-6">
    <form wire:submit.prevent="saveEmployee"
        class="bg-gray-50 flex justify-center items-center py-10">
        <div class="flex flex-col lg:flex-row gap-6 w-full max-w-full px-6">
            <div class="bg-white rounded-2xl shadow-lg p-8 flex-1">
                <h2 class="text-2xl font-semibold text-gray-800 mb-6 border-b pb-2">
                    {{ $employee_id ? 'Edit Employee' : 'Add New Employee' }}
                </h2>

                <!-- First Name -->
                <div class="flex flex-col mb-4">
                    <label class="mb-1">First Name</label>
                    <input type="text" wire:model="first_name"
                        class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 transition duration-200 capitalize">
                </div>

                <!-- Last Name -->
                <div class="flex flex-col mb-4">
                    <label class="mb-1">Last Name</label>
                    <input type="text" wire:model="last_name"
                        class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 transition duration-200 capitalize">
                </div>

                <!-- Gender -->
                <div class="flex flex-col mb-4">
                    <label class="mb-1">Gender</label>
                    <select wire:model="gender"
                        class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 transition duration-200">
                        <option value="">Select Gender</option>
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                        <option value="other">Other</option>
                    </select>
                </div>

                <!-- Phone -->
                <div class="flex flex-col mb-4">
                    <label class="mb-1">Phone Number</label>
                    <input type="text" wire:model="phone" pattern="[0-9]{8,15}"
                        class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 transition duration-200">
                </div>

                <!-- Image -->
                <div class="flex flex-col mb-4">
                    <label class="mb-1">Image</label>
                    <input type="file" wire:model="image"
                        class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 transition duration-200">
                </div>
                <!-- Preview Image -->
                @if ($image instanceof \Livewire\Features\SupportFileUploads\TemporaryUploadedFile)
                <!-- New uploaded image preview -->
                <div class="mt-2 flex justify-center">
                    <img src="{{ $image->temporaryUrl() }}"
                        alt="Preview"
                        class="rounded-xl shadow-md w-24 h-24 object-cover">
                </div>
                @elseif ($image && is_string($image))
                <!-- Old image preview (Edit Mode) -->
                <div class="mt-2 flex justify-center">
                    <img src="{{ asset('storage/' . $image) }}"
                        alt="Preview"
                        class="rounded-xl shadow-md w-24 h-24 object-cover">
                </div>
                @endif

                <!-- Buttons -->
                <div class="flex gap-4">
                    <button type="submit"
                        class="px-6 py-2 cursor-pointer bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                        {{ $employee_id ? 'Update Employee' : 'Add Employee' }}
                    </button>

                    @if($employee_id)
                    <button type="button" wire:click="cancelEdit"
                        class="px-6 py-2 bg-gray-500 cursor-pointer text-white rounded-lg hover:bg-gray-600 transition">
                        Cancel
                    </button>
                    @endif
                </div>
            </div>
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