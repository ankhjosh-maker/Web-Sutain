<!DOCTYPE html>
<html lang="mn">
<head>
    <meta charset="UTF-8">
    <title>Сутайн Буянт</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100">

<!-- HEADER -->
<header class="bg-white shadow">
    <div class="container mx-auto px-4 py-3 flex justify-between items-center">

        <!-- Logo -->
        <div class="flex items-center space-x-2">
            <img src="https://via.placeholder.com/40" alt="logo">
            <h1 class="text-xl font-bold text-blue-600">Сутайн Буянт</h1>
        </div>

        <!-- MENU -->
        <nav class="flex items-center space-x-6">

            <!-- Бидний тухай -->
            <div class="relative group">
                <button class="hover:text-blue-600">Бидний тухай</button>
                <div class="absolute hidden group-hover:block bg-white shadow mt-2">
                    <a href="#" class="block px-4 py-2 hover:bg-gray-100">Мэндчилгээ</a>
                    <a href="#" class="block px-4 py-2 hover:bg-gray-100">Зорилго зорилт</a>
                    <a href="#" class="block px-4 py-2 hover:bg-gray-100">Бүтэц</a>
                </div>
            </div>

            <!-- Үйлчилгээ -->
            <a href="#" class="hover:text-blue-600">Үйлчилгээ</a>

            <!-- Ил тод байдал -->
            <div class="relative group">
                <button class="hover:text-blue-600">Ил тод байдал</button>
                <div class="absolute hidden group-hover:block bg-white shadow mt-2">
                    <a href="#" class="block px-4 py-2 hover:bg-gray-100">Шилэн данс</a>
                    <a href="#" class="block px-4 py-2 hover:bg-gray-100">Хүний нөөц</a>
                    <a href="#" class="block px-4 py-2 hover:bg-gray-100">Санхүү</a>
                </div>
            </div>

            <!-- Search -->
            <input type="text" placeholder="Хайх..." class="border rounded px-2 py-1">

            <!-- Login -->
            @guest
                <a href="{{ route('login') }}" class="bg-blue-600 text-white px-3 py-1 rounded">
                    Нэвтрэх
                </a>
            @endguest

            @auth
                <a href="/dashboard" class="bg-green-600 text-white px-3 py-1 rounded">
                    Dashboard
                </a>
            @endauth

        </nav>
    </div>
</header>

<!-- CONTENT -->
<main class="p-6">
    @yield('content')
</main>

</body>
</html>