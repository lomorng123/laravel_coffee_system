<aside class="bg-gradient-to-b from-blue-950 via-blue-900 to-blue-800 text-white w-64 flex flex-col flex-shrink-0 shadow-xl h-screen overflow-y-auto">
    <!-- Header -->
    <div class="p-6 text-center border-b border-blue-800/40 flex-shrink-0">
        <h1 class="text-2xl font-bold tracking-wide text-blue-100">☕ ENGINEER CAFFE</h1>
        <p class="text-sm mt-2 text-blue-300">Welcome Admin</p>
    </div>

    <!-- Navigation -->
    <nav class="flex-1 flex flex-col items-center space-y-1 text-sm font-medium px-2 py-4">
        @php
            $linkClass = 'w-full flex items-center gap-3 px-5 py-2.5 rounded-lg transition-all duration-300 ease-in-out hover:bg-blue-800/70 hover:translate-x-1 hover:shadow-lg hover:shadow-blue-500/20 focus:ring-2 focus:ring-blue-400 focus:outline-none';
        @endphp

        <!-- Dashboard -->
        <a href="{{ url('/') }}" wire:navigate
           class="{{ $linkClass }} {{ request()->is('/') ? 'bg-blue-800 text-white shadow-md shadow-blue-500/30 font-semibold' : 'text-blue-100 hover:text-white' }}">
            <i class="fas fa-home text-blue-300 w-5"></i>
            <span>Dashboard</span>
        </a>

        <!-- Menu -->
        <a href="{{ url('/menu') }}" wire:navigate
           class="{{ $linkClass }} {{ request()->is('menu') ? 'bg-blue-800 text-white shadow-md shadow-blue-500/30 font-semibold' : 'text-blue-100 hover:text-white' }}">
            <i class="fas fa-utensils text-blue-300 w-5"></i>
            <span>Menu</span>
        </a>

        <!-- Product Dropdown -->
        <div x-data="{ open: {{ request()->is('product/*') ? 'true' : 'false' }} }" class="w-full space-y-1">
            <button @click="open = !open"
                class="w-full flex justify-between items-center px-5 py-2.5 rounded-lg transition-all duration-300 ease-in-out hover:bg-blue-800/70 hover:translate-x-1 focus:ring-2 focus:ring-blue-400 focus:outline-none">
                <span class="flex items-center gap-3">
                    <i class="fas fa-box text-blue-300 w-5"></i> Product
                </span>
                <svg :class="{ 'rotate-90': open }"
                     class="w-4 h-4 transition-transform duration-300 text-blue-200"
                     fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </button>
            <div x-show="open" x-transition class="flex flex-col items-start pl-10 space-y-1">
                <a href="{{ url('/product/add') }}" wire:navigate
                   class="{{ $linkClass }} text-sm {{ request()->is('product/add') ? 'bg-blue-800 text-white shadow-md shadow-blue-500/30 font-semibold' : 'text-blue-100 hover:text-white' }}">
                   ➕ Add Product
                </a>
                <a href="{{ url('/product/list') }}" wire:navigate
                   class="{{ $linkClass }} text-sm {{ request()->is('product/list') ? 'bg-blue-800 text-white shadow-md shadow-blue-500/30 font-semibold' : 'text-blue-100 hover:text-white' }}">
                   📋 Product List
                </a>
            </div>
        </div>

        <!-- Category Dropdown -->
        <div x-data="{ open: {{ request()->is('category/*') ? 'true' : 'false' }} }" class="w-full space-y-1">
            <button @click="open = !open"
                class="w-full flex justify-between items-center px-5 py-2.5 rounded-lg transition-all duration-300 ease-in-out hover:bg-blue-800/70 hover:translate-x-1 focus:ring-2 focus:ring-blue-400 focus:outline-none">
                <span class="flex items-center gap-3">
                    <i class="fas fa-tags text-blue-300 w-5"></i> Category
                </span>
                <svg :class="{ 'rotate-90': open }"
                     class="w-4 h-4 transition-transform duration-300 text-blue-200"
                     fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </button>
            <div x-show="open" x-transition class="flex flex-col items-start pl-10 space-y-1">
                <a href="{{ url('/category/add') }}" wire:navigate
                   class="{{ $linkClass }} text-sm {{ request()->is('category/add') ? 'bg-blue-800 text-white shadow-md shadow-blue-500/30 font-semibold' : 'text-blue-100 hover:text-white' }}">
                   ➕ Add Category
                </a>
                <a href="{{ url('/category/list') }}" wire:navigate
                   class="{{ $linkClass }} text-sm {{ request()->is('category/list') ? 'bg-blue-800 text-white shadow-md shadow-blue-500/30 font-semibold' : 'text-blue-100 hover:text-white' }}">
                   📋 Category List
                </a>
            </div>
        </div>

        <!-- Other Links -->
        <a href="{{ url('/customer') }}" wire:navigate
           class="{{ $linkClass }} {{ request()->is('customer') ? 'bg-blue-800 text-white shadow-md shadow-blue-500/30 font-semibold' : 'text-blue-100 hover:text-white' }}">
            <i class="fas fa-user text-blue-300 w-5"></i>
            <span>Customer</span>
        </a>

        <a href="{{ url('/employee') }}" wire:navigate
           class="{{ $linkClass }} {{ request()->is('employee') ? 'bg-blue-800 text-white shadow-md shadow-blue-500/30 font-semibold' : 'text-blue-100 hover:text-white' }}">
            <i class="fas fa-users text-blue-300 w-5"></i>
            <span>Employee</span>
        </a>

        <a href="{{ url('/sales-report') }}" wire:navigate
           class="{{ $linkClass }} {{ request()->is('all-report') ? 'bg-blue-800 text-white shadow-md shadow-blue-500/30 font-semibold' : 'text-blue-100 hover:text-white' }}">
            <i class="fas fa-chart-line text-blue-300 w-5"></i>
            <span>Report</span>
        </a>
    </nav>
</aside>

<!-- FontAwesome for icons -->
<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
