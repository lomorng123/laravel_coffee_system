<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Coffee Shop</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 font-sans">
    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar -->
        <aside class="bg-blue-900 text-white w-64 flex flex-col flex-shrink-0">
            <div class="p-6 text-center border-b border-blue-700">
                <h1 class="text-2xl font-bold">☕ ENGINEER CAFFE</h1>
                <p class="text-sm mt-2">Welcome Admin</p>
            </div>
            <nav class="flex-1 mt-6 space-y-2">
                <a href="{{ url('/dashboard') }}" class="block px-6 py-2 hover:bg-blue-800 rounded-r-full">Dashboard</a>
                <a href="{{ url('/menu') }}" class="block px-6 py-2 hover:bg-blue-800 rounded-r-full bg-blue-800">Menu</a>
                <a href="{{ url('/customer') }}" class="block px-6 py-2 hover:bg-blue-800 rounded-r-full">Customer</a>
                <a href="{{ url('/employee') }}" class="block px-6 py-2 hover:bg-blue-800 rounded-r-full">Employee</a>
            </nav>
        </aside>

        <!-- Main and Order Section -->
        <div class="flex flex-1 overflow-hidden flex-col">
            <!-- Navbar -->
            <nav class="bg-white border-b shadow-sm px-6 py-3 flex justify-between items-center">
                <!-- Left Section (optional title/logo) -->
                <div class="text-lg font-semibold text-gray-800">

                </div>

                <!-- Profile Dropdown -->
                <div class="relative">
                    <button id="profileBtn" onclick="toggleDropdown()"
                        class="flex items-center space-x-3 focus:outline-none">
                        <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png"
                            alt="Profile"
                            class="w-8 h-8 rounded-full border">
                        <span class="text-gray-700 font-medium">Admin</span>
                        <svg xmlns="http://www.w3.org/2000/svg"
                            class="w-4 h-4 text-gray-600" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    <!-- Dropdown Menu -->
                    <div id="dropdownMenu"
                        class="hidden absolute right-0 mt-2 w-40 bg-white rounded-lg shadow-lg z-50">
                        <button
                            class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-gray-100">
                            Logout
                        </button>
                    </div>
                </div>
            </nav>

            <!-- Main Content + Order -->
            @yield('content')

           

        </div>
    </div>

    <!-- Simple JS for dropdown -->
    <script>
        function toggleDropdown() {
            const menu = document.getElementById('dropdownMenu');
            menu.classList.toggle('hidden');
        }

        window.addEventListener('click', function(e) {
            const dropdown = document.getElementById('dropdownMenu');
            const button = e.target.closest('button');
            if (!dropdown.contains(e.target) && !button) {
                dropdown.classList.add('hidden');
            }
        });
    </script>
</body>

</html>