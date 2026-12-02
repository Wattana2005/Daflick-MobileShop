@php
    use Illuminate\Support\Facades\Route;
@endphp

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'POS Mobile Shop') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-pink-50 min-h-screen flex flex-col">

    <!-- Header -->
    <header class="bg-pink-300 text-white py-4 shadow-lg">
        <div class="container mx-auto flex justify-between items-center px-6">
            <h1 class="text-2xl font-bold">🌸 Daflick Mobile Shop</h1>

            <nav class="space-x-3">
                @auth
                    <a href="{{ route('dashboard') }}" class="px-4 py-1.5 bg-white text-pink-500 rounded-lg shadow hover:bg-pink-100">
                        Dashboard
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button class="px-4 py-1.5 bg-white text-pink-500 rounded-lg shadow hover:bg-pink-100">
                            Logout
                        </button>
                    </form>
                @else
                    @if (Route::has('login'))
                        <a href="{{ route('login') }}" class="px-4 py-1.5 bg-white text-pink-500 rounded-lg shadow hover:bg-pink-100">
                            เข้าสู่ระบบ
                        </a>
                    @endif
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="px-4 py-1.5 bg-white text-pink-500 rounded-lg shadow hover:bg-pink-100">
                            สมัครสมาชิก
                        </a>
                    @endif
                @endauth
            </nav>
        </div>
    </header>

    <!-- Main -->
    <main class="flex-1 flex flex-col justify-center items-center text-center px-4">
        <h1 class="text-3xl font-bold text-pink-600 mb-4">ยินดีต้อนรับสู่ระบบ Daflick Mobile Shop</h1>
        <p class="text-gray-700 mb-6">
            ระบบจัดการการขายสินค้า Mobile
        </p>

        @auth
            <div class="flex flex-wrap justify-center gap-3">
                <a href="{{ route('sales.index') }}" class="px-5 py-3 bg-pink-500 hover:bg-pink-600 text-white rounded-lg shadow">
                    🧾 หน้าการขาย
                </a>
                <a href="{{ route('products.index') }}" class="px-5 py-3 bg-yellow-400 hover:bg-yellow-500 text-white rounded-lg shadow">
                    📦 จัดการสินค้า
                </a>
                <a href="{{ route('customers.index') }}" class="px-5 py-3 bg-green-500 hover:bg-green-600 text-white rounded-lg shadow">
                    👥 จัดการลูกค้า
                </a>
            </div>
        @else
            <p class="text-sm text-gray-600 mt-4">กรุณาเข้าสู่ระบบเพื่อใช้งานระบบ</p>
        @endauth
    </main>

    <!-- Footer -->
    <footer class="bg-pink-200 py-3 text-center text-pink-800 text-sm">
        © {{ date('Y') }} POS Mobile Shop. All rights reserved.
    </footer>

</body>
</html>
