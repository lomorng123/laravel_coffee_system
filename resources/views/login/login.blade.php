<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Coffee Admin Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body class="bg-gradient-to-br from-amber-100 via-amber-50 to-white flex items-center justify-center min-h-screen">

    <div class="bg-white shadow-lg rounded-2xl w-full max-w-md p-8 border border-amber-200">
        <!-- Logo -->
        <div class="text-center mb-8">
            <div class="flex justify-center mb-3">
                <img src="https://cdn-icons-png.flaticon.com/512/924/924514.png" alt="Coffee Logo" class="w-16 h-16">
            </div>
            <h1 class="text-3xl font-bold text-amber-800">Engineer Caffe ☕</h1>
            <p class="text-sm text-gray-500 mt-1">Welcome back, please login to your account</p>
        </div>

        
        <!-- Form -->
        <form action="{{ route('login') }}" method="POST">
            @csrf
            <div class="mb-4">
                <label for="email" class="block text-gray-700 font-medium mb-2">Email Address</label>
                <input type="email" id="email" placeholder="admin@coffeecafe.com" name="email"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:outline-none">
                @error('email')
                <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                @enderror
            </div>

            <div class="mb-6 relative">
                <label for="password" class="block text-gray-700 font-medium mb-2">Password</label>
                <input type="password" id="password" placeholder="••••••••" name="password"
                    class="w-full px-4 py-2 pr-10 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:outline-none">
                <!-- Eye Icon -->
                <button type="button" id="togglePassword"
                    class="absolute right-3 top-10 text-gray-400 hover:text-amber-700 focus:outline-none">
                    <i class="fas fa-eye"></i>
                </button>
                @error('email')
                <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                @enderror
            </div>

            <!-- Button -->
            <button type="submit"
                class="w-full bg-amber-700 hover:bg-amber-800 text-white font-semibold py-2.5 rounded-lg shadow-md transition duration-200">
                Login
            </button>
        </form>


    </div>

    <!-- Password Toggle Script -->
    <script>
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');
        const icon = togglePassword.querySelector('i');

        togglePassword.addEventListener('click', () => {
            const isPasswordHidden = passwordInput.type === 'password';
            passwordInput.type = isPasswordHidden ? 'text' : 'password';
            icon.classList.toggle('fa-eye', !isPasswordHidden);
            icon.classList.toggle('fa-eye-slash', isPasswordHidden);
        });
    </script>

</body>

</html>