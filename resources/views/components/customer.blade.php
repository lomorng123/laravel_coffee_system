@extends('master')

@section('content')
<div class="bg-gray-50 max-h-screen overflow-y-auto">
    <div class="container mx-auto px-4 py-4">
        <!-- Header Section -->
        <div class="mb-3">
            <h1 class="text-3xl text-center font-bold text-gray-800">Customer</h1>
        </div>
        <div>

        </div>
        <!-- form -->
        <livewire:add-customer />
        <!-- Customer Table -->
        
    </div>
</div>
@endsection