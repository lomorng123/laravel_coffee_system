<div class="p-6 bg-gray-50 min-h-screen">
    <h1 class="text-2xl font-bold mb-4 text-gray-800">Sales Report</h1>

    <!-- Filter Section -->
    <div class="flex items-center gap-4 mb-6">
        <div>
            <label class="text-gray-700 text-sm">From</label>
            <input type="date" wire:model="from"
                   class="border rounded-lg p-2 text-sm focus:ring focus:ring-indigo-300">
        </div>
        <div>
            <label class="text-gray-700 text-sm">To</label>
            <input type="date" wire:model="to"
                   class="border rounded-lg p-2 text-sm focus:ring focus:ring-indigo-300">
        </div>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-xl shadow overflow-hidden">
        <table class="min-w-full text-sm">
            <thead class="bg-gray-100 text-gray-700">
                <tr>
                    <th class="py-2 px-4 text-left">Date</th>
                    <th class="py-2 px-4 text-left">Invoice ID</th>
                    <th class="py-2 px-4 text-left">Product</th>
                    <th class="py-2 px-4 text-left">Category</th>
                    <th class="py-2 px-4 text-left">Price</th>
                    <th class="py-2 px-4 text-left">Qty</th>
                    <th class="py-2 px-4 text-left">Subtotal</th>
                    <th class="py-2 px-4 text-left">Employee</th>
                </tr>
            </thead>

            <tbody>
                @forelse($sells as $sell)
                    <tr class="border-t">

                        <!-- Date -->
                        <td class="py-2 px-4">
                            {{ optional($sell->created_at)->format('Y-m-d') }}
                        </td>

                        <!-- Invoice -->
                        <td class="py-2 px-4">#{{ $sell->invoice_id }}</td>

                        <!-- Product -->
                        <td class="py-2 px-4">
                            {{ $sell->productPrice?->product?->pro_name ?? 'N/A' }}
                        </td>

                        <!-- Category -->
                        <td class="py-2 px-4">
                            {{ $sell->productPrice?->product?->category?->cat_name ?? 'N/A' }}
                        </td>

                        <!-- Price -->
                        <td class="py-2 px-4">
                            ${{ number_format($sell->productPrice?->price ?? 0, 2) }}
                        </td>

                        <!-- Quantity -->
                        <td class="py-2 px-4">{{ $sell->qty }}</td>

                        <!-- Subtotal -->
                        <td class="py-2 px-4 font-semibold">
                            ${{ number_format(($sell->qty * ($sell->productPrice?->price ?? 0)), 2) }}
                        </td>

                        <!-- Employee -->
                        <td class="py-2 px-4">
                            {{ $sell->invoice?->employee?->first_name ?? 'N/A' }}
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="py-4 text-center text-gray-500">
                            No sales found for this period.
                        </td>
                    </tr>
                @endforelse
            </tbody>

            @if($sells->isNotEmpty())
                <tfoot class="bg-gray-100">
                    <tr>
                        <td colspan="6" class="text-right font-semibold py-2 px-4">Total:</td>
                        <td colspan="2" class="py-2 px-4 font-bold text-indigo-600">
                            ${{ number_format($total, 2) }}
                        </td>
                    </tr>
                </tfoot>
            @endif

        </table>
    </div>
</div>
