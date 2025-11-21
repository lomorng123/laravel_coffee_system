<div class="p-6 space-y-8 overflow-auto">

    <!-- Dashboard Title -->
    <div class="flex items-center justify-between">
        <h1 class="text-3xl font-semibold text-gray-800 tracking-tight">Dashboard</h1>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">

        <!-- Total Prices -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 
                    hover:shadow-md hover:-translate-y-1 transition-all duration-200">
            <div class="flex items-center gap-4">
                <div class="p-3 rounded-xl bg-teal-100 text-teal-600">
                    <i class="fas fa-dollar-sign text-xl"></i>
                </div>
                <div>
                    <p class="text-gray-500 text-sm">Total Prices</p>
                    <p class="text-3xl font-bold text-teal-600">{{ $totalRevenue }}</p>
                </div>
            </div>
        </div>

        <!-- Total Customers -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6
                    hover:shadow-md hover:-translate-y-1 transition-all duration-200">
            <div class="flex items-center gap-4">
                <div class="p-3 rounded-xl bg-blue-100 text-blue-600">
                    <i class="fas fa-users text-xl"></i>
                </div>
                <div>
                    <p class="text-gray-500 text-sm">Total Customers</p>
                    <p class="text-3xl font-bold text-blue-600">{{ $totalCustomers }}</p>
                </div>
            </div>
        </div>

        <!-- Total Products -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6
                    hover:shadow-md hover:-translate-y-1 transition-all duration-200">
            <div class="flex items-center gap-4">
                <div class="p-3 rounded-xl bg-purple-100 text-purple-600">
                    <i class="fas fa-box text-xl"></i>
                </div>
                <div>
                    <p class="text-gray-500 text-sm">Total Products</p>
                    <p class="text-3xl font-bold text-purple-600">{{ $totalProducts }}</p>
                </div>
            </div>
        </div>

        <!-- New Customers (or replace with something else) -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6
                    hover:shadow-md hover:-translate-y-1 transition-all duration-200">
            <div class="flex items-center gap-4">
                <div class="p-3 rounded-xl bg-yellow-100 text-yellow-600">
                    <i class="fas fa-user-plus text-xl"></i>
                </div>
                <div>
                    <p class="text-gray-500 text-sm">Total Orders</p>
                    <p class="text-3xl font-bold text-yellow-600">{{ $totalOrders }}</p>
                </div>
            </div>
        </div>

    </div>

</div>
