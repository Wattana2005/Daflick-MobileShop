@php
    use Illuminate\Support\Facades\Auth;
@endphp

<x-app-layout>
    <div class="py-16 bg-pink-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-3xl shadow-lg p-10 text-center">
                {{-- Header Fancy --}}
                <div class="relative mb-14">
                    <div class="absolute inset-0 bg-gradient-to-r from-pink-400 via-yellow-300 to-green-300 opacity-30 blur-2xl rounded-full"></div>
                    <h2 class="relative text-4xl font-extrabold text-pink-500 mb-3">
                        🎉 ยินดีต้อนรับ {{ Auth::user()->name }}
                    </h2>
                    <p class="relative text-gray-600 text-lg">
                        วันนี้วันที่ {{ now()->format('d/m/Y') }}
                    </p>
                    <div class="relative w-32 h-1 bg-gradient-to-r from-transparent via-pink-400 to-transparent mx-auto mt-4 rounded-full animate-pulse"></div>
                </div>
                {{-- กล่องสรุปข้อมูล --}}
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-8 mb-14">
                    <div class="bg-pink-100 rounded-xl p-6 shadow hover:shadow-lg transition-transform duration-200 hover:scale-105">
                        <p class="text-lg text-pink-600 font-semibold">ยอดขายวันนี้</p>
                        <p class="text-3xl font-extrabold text-pink-600 mt-2">
                            ฿ {{ number_format($salesToday, 2) }}
                        </p>
                    </div>
                    <div class="bg-yellow-100 rounded-xl p-6 shadow hover:shadow-lg transition-transform duration-200 hover:scale-105">
                        <p class="text-lg text-yellow-600 font-semibold">จำนวนสินค้า</p>
                        <p class="text-3xl font-extrabold text-yellow-600 mt-2">
                            {{ $productCount }} รายการ
                        </p>
                    </div>
                    <div class="bg-green-100 rounded-xl p-6 shadow hover:shadow-lg transition-transform duration-200 hover:scale-105">
                        <p class="text-lg text-green-600 font-semibold">ลูกค้าทั้งหมด</p>
                        <p class="text-3xl font-extrabold text-green-600 mt-2">
                            {{ $customerCount }} คน
                        </p>
                    </div>
                </div>
                {{-- เมนูหลัก --}}
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-8 mb-14">
                    <a href="{{ route('sales.index') }}" 
                       class="bg-pink-500 hover:bg-pink-600 text-white rounded-xl py-6 shadow font-semibold text-lg transition-transform hover:scale-105">
                        🧾 หน้าการขาย
                    </a>
                    <a href="{{ route('products.index') }}" 
                       class="bg-yellow-400 hover:bg-yellow-500 text-white rounded-xl py-6 shadow font-semibold text-lg transition-transform hover:scale-105">
                        📦 จัดการสินค้า
                    </a>
                    <a href="{{ route('customers.index') }}" 
                       class="bg-green-500 hover:bg-green-600 text-white rounded-xl py-6 shadow font-semibold text-lg transition-transform hover:scale-105">
                        👥 จัดการลูกค้า
                    </a>
                </div>
                {{-- เมนูเสริม --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-8">
                    <a href="{{ route('reports.index') }}"
                       class="bg-blue-500 hover:bg-blue-600 text-white rounded-xl py-6 shadow font-semibold text-lg transition-transform hover:scale-105">
                        📊 ดูรายงาน
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
