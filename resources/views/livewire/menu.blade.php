<div class="flex flex-1 overflow-hidden bg-gray-50">
    <!-- Main content -->
    <main class="flex-1 flex flex-col overflow-hidden">
        <!-- Header -->
        <header class="bg-white shadow-sm border-b p-6">
            <h1 class="text-2xl sm:text-3xl text-center font-semibold text-gray-800 mb-6">Menu</h1>

            <!-- Search + Categories -->
            <div class="flex flex-col sm:flex-row justify-between items-center gap-4">
                <div class="flex flex-wrap gap-2 justify-center">
                    <button wire:click="filterCategory(null)"
                        class="px-4 py-2 text-sm font-medium rounded-full transition
                        {{ is_null($selectedCategory) ? 'bg-teal-600 text-white shadow-md' : 'bg-gray-200 text-gray-600 hover:bg-gray-300' }}">
                        All
                    </button>

                    @foreach($categories as $id => $name)
                    <button wire:click="filterCategory({{ $id }})"
                        class="px-4 py-2 text-sm font-medium rounded-full transition
                        {{ $selectedCategory == $id ? 'bg-teal-600 text-white shadow-md' : 'bg-gray-200 text-gray-600 hover:bg-gray-300' }}">
                        {{ ucfirst($name) }}
                    </button>
                    @endforeach
                </div>

                <div class="relative w-full sm:w-64 mt-2 sm:mt-0">
                    <input type="text" wire:model.live="search" placeholder="Search products..."
                        class="w-full border border-gray-300 rounded-full py-2 pl-10 pr-4 focus:ring-2 focus:ring-teal-500 focus:outline-none shadow-sm transition duration-300 placeholder-gray-400">
                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="absolute left-3 top-1/2 transform -translate-y-1/2 h-5 w-5 text-gray-400"
                        fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 1010.5 18.5a7.5 7.5 0 006.15-3.85z" />
                    </svg>
                </div>
            </div>
        </header>

        <!-- Product list -->
        <section class="flex-1 p-6 grid grid-cols-1 sm:grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6 overflow-y-auto">
            @forelse($products as $index => $product)
            <div class="bg-white rounded-2xl shadow-md hover:shadow-xl transition-all duration-300 p-5 flex flex-col items-center text-center border border-transparent hover:border-teal-500/20">
                <img src="{{ $product['picture'] ? asset('storage/' . $product['picture']) : asset('placeholder.png') }}"
                    alt="{{ $product['pro_name'] }}"
                    class="w-28 h-36 object-cover rounded-lg hover:scale-105 transition-transform duration-300">
                <div class="w-full mt-3">
                    <h3 class="font-semibold text-lg sm:text-xl text-gray-800 truncate">{{ $product['pro_name'] }}</h3>
                    <p class="text-gray-500 text-sm mt-1">
                        Price: <span class="font-semibold text-gray-800">${{ number_format($product['price'], 2) }}</span>
                    </p>

                    <div class="flex justify-center mt-3 items-center gap-2">
                        <label class="text-gray-600 font-medium text-sm">Qty:</label>
                        <input type="number" min="1" wire:model.defer="products.{{ $index }}.qty"
                            class="w-16 text-center border border-gray-300 rounded-lg text-gray-700 py-1 focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-none transition">
                    </div>

                    <button wire:click="addToOrder({{ $product['id'] }})"
                        class="mt-4 w-full bg-gradient-to-r from-blue-600 to-teal-500 hover:from-blue-700 hover:to-teal-600 text-white font-semibold py-2.5 rounded-xl shadow-md hover:shadow-lg transition-all duration-300">
                        Order
                    </button>
                </div>
            </div>
            @empty
            <div class="col-span-full text-center text-gray-500 py-10 text-lg">
                No products available.
            </div>
            @endforelse
        </section>
    </main>

    <!-- Order summary -->
    @if(count($order) > 0)
    <aside class="w-80 bg-white border-l shadow-lg p-6 flex flex-col flex-shrink-0">
        <h3 class="text-lg font-semibold mb-4 border-b pb-2">Order Summary</h3>
        <div class="flex-1 overflow-y-auto">
            <table class="w-full text-sm">
                <thead class="border-b">
                    <tr class="text-gray-600">
                        <th class="text-left pb-2">Product</th>
                        <th class="text-center pb-2">Qty</th>
                        <th class="text-right pb-2">Price</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($order as $id => $item)
                    <tr class="border-b hover:bg-gray-50 transition">
                        <td class="py-2">{{ $item['name'] }}</td>
                        <td class="text-center">{{ $item['qty'] }}</td>
                        <td class="text-right">${{ number_format($item['price'] * $item['qty'], 2) }}</td>
                        <td class="text-center">
                            <button wire:click="removeFromOrder({{ $id }})"
                                class="text-red-600 hover:text-red-800 font-bold cursor-pointer transition">×</button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4 space-y-2">
            <div class="flex justify-between items-center text-sm">
                <label>Discount (%)</label>
                <select wire:model="discount"
                    class="border rounded px-2 py-1 w-20 text-right focus:ring-1 focus:ring-teal-500 focus:outline-none">
                    <option value="0">0</option>
                    <option value="5">5</option>
                    <option value="10">10</option>
                </select>
            </div>

            <div class="flex justify-between text-lg font-semibold border-t pt-2">
                <span>Total:</span>
                <span>${{ number_format($total, 2) }}</span>
            </div>
        </div>

        <div class="flex mt-6 space-x-3">
            <button wire:click="generateReceipt"
                class="flex-1 bg-green-600 hover:bg-green-700 text-white font-medium py-2 rounded-lg transition">
                Receipt
            </button>
            <button wire:click="clearOrder"
                class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-700 font-medium py-2 rounded-lg transition">
                Clear
            </button>
        </div>
    </aside>
    @endif

    <!-- Receipt modal -->
    @if($showReceipt)
    <div class="fixed inset-0 bg-black/50 flex justify-center items-center z-50">
        <div class="bg-white w-72 p-4 rounded-xl shadow-xl flex flex-col font-mono text-sm print:w-full print:h-full print:p-2 print:shadow-none">
            <div class="text-center mb-2">
                <h2 class="text-lg font-bold">Coffee Shop</h2>
                <p class="text-xs text-gray-500">123 Main Street, City</p>
                <p class="text-xs text-gray-500">{{ now()->format('d M Y H:i') }}</p>
            </div>

            <hr class="border-t border-gray-300 mb-2">

            <div class="flex flex-col space-y-1">
                @foreach($order as $item)
                <div class="flex justify-between">
                    <span>{{ $item['name'] }} x{{ $item['qty'] }}</span>
                    <span>${{ number_format($item['price'] * $item['qty'], 2) }}</span>
                </div>
                @endforeach
            </div>

            <hr class="border-t border-gray-300 my-2">

            @if($discount > 0)
            <div class="flex justify-between">
                <span>Discount ({{ $discount }}%)</span>
                <span>- ${{ number_format($total * ($discount / 100), 2) }}</span>
            </div>
            @endif

            <div class="flex justify-between font-semibold mt-2">
                <span>Total:</span>
                <span>${{ number_format($total - ($total * ($discount / 100)), 2) }}</span>
            </div>

            <p class="text-center text-xs text-gray-500 mt-2">Thank you for your purchase! ☕</p>

            <button onclick="window.print(); Livewire.emit('closeReceiptAfterPrint');"
                class="mt-2 w-full bg-gray-200 hover:bg-gray-300 text-gray-700 py-1 rounded-lg transition print:hidden">
                Print
            </button>
            <button wire:click="closeReceipt"
                class="mt-1 w-full bg-teal-600 hover:bg-teal-700 text-white py-1 rounded-lg transition print:hidden">
                Close
            </button>
        </div>
    </div>
    @endif
</div>

@script
<script>
    window.addEventListener('alert', event => {
        const { type, message } = event.detail;
        switch (type) {
            case 'success':
                alertify.success(message);
                break;
            case 'error':
                alertify.error(message);
                break;
            default:
                alertify.message(message);
        }
    });
</script>
@endscript
