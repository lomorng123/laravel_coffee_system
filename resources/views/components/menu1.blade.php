@extends('master')
@section('content')
<div class="flex flex-1 overflow-hidden">
    <!-- Main content -->
    <main class="flex-1 flex flex-col overflow-hidden">
        <!-- Header -->
        <header class="bg-gray-50 shadow-sm border-b">
            <h1 class="text-[30px] text-center font-semibold text-gray-800 mb-4">Menu</h1>
            <div class="ml-3 space-x-2">
                <button class="px-4 py-1 text-sm font-medium text-white bg-teal-600 rounded">Drink</button>
                <button
                    class="px-4 py-1 text-sm font-medium text-gray-500 bg-gray-200 rounded hover:bg-gray-300">Caffe</button>
            </div>
        </header>

        <!-- Product list -->
        <section
            class="flex-1 p-6 grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-3 gap-6 overflow-y-auto bg-gray-100">
           @foreach($products as $product)
            <!-- Example product -->
            <div
                class="bg-white rounded-xl shadow p-4 flex flex-col justify-center items-center text-center gap-4">
                <img src="{{ $product['image'] }}"
                    alt="{{ $product['name'] }}" class="w-24 h-32 object-cover rounded-lg">
                <div class="w-full text-center">
                    <h3 class="mt-3 font-semibold text-xl">{{ $product['name'] }}</h3>
                    <p class="text-md text-gray-600 text-lg">Price: <span class="font-semibold">${{ $product['price'] }}</span>
                    </p>
                    <div class="flex justify-center mt-2 space-x-2 items-center">
                        <label class="text-md text-lg">Qty:</label>
                        <input type="number" value="1" min="1" wire:model.defer="products.{{ $loop->index }}.qty"
                            class="w-14 text-center border rounded outline-0">
                    </div>
                    <button wire:click="addToOrder({{ $product['id'] }})"
                        class="mt-3 bg-blue-600 hover:bg-blue-700 text-white px-4 py-1 w-full rounded">Add</button>
                </div>
            </div>
             @endforeach
           
            <!-- Duplicate for more products -->
        </section>
    </main>

    <!-- Order summary -->
    <aside class="w-80 bg-white border-l p-6 flex flex-col flex-shrink-0">
        <h3 class="text-lg font-semibold mb-4 border-b pb-2">Order Summary</h3>
        <div class="flex-1 overflow-y-auto">
            <table class="w-full text-sm">
                <thead class="border-b">
                    
                    <tr>
                        <th class="text-left pb-2">Product</th>
                        <th class="text-center pb-2">Qty</th>
                        <th class="text-right pb-2">Price</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($order as $id => $item)
                    <tr>
                        <td>{{ $item['name'] }}</td>
                        <td class="text-center">{{ $item['qty'] }}</td>
                        <td class="text-right">${{ number_format($item['price'] * $item['qty'], 2) }}</td>
                        <td class="text-center">
                            <button wire:click="removeFromOrder({{ $id }})" class="text-red-600 hover:text-red-800">×</button>
                        </td>
                    </tr>
                     @empty
                    <tr>
                        <td colspan="4" class="text-center text-gray-500 py-4">No items in order</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4 space-y-2">
            <div class="flex justify-between text-sm">
                <label>Discount (%)</label>
                <select wire:model="discount" class="border rounded px-2 py-1 w-20 text-right">
                    <option value="0">0</option>
                    <option value="5">5</option>
                    <option value="10">10</option>
                </select>
            </div>
            <div class="flex justify-between text-lg font-semibold border-t pt-2">
                <span>Total:</span>
                <span>${{ number_format($this->total, 2) }}</span>
            </div>
        </div>

        <div class="flex mt-6 space-x-3">
            <button 
                class="flex-1 bg-green-600 hover:bg-green-700 text-white py-2 rounded-lg">Receipt</button>
            <button wire:click="clearOrder" class="flex-1 bg-gray-300 hover:bg-gray-400 py-2 rounded-lg">Clear</button>
        </div>
    </aside>
</div>
@endsection