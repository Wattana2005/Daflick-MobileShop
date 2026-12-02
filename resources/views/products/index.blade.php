<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>📦 ระบบจัดการสินค้า</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    @php use Illuminate\Support\Str; @endphp
</head>
<body class="bg-pink-50">
    <!-- Header -->
    <header class="bg-pink-300 text-white py-6 shadow-lg">
        <h1 class="text-3xl font-bold text-center">📦 ระบบจัดการสินค้า</h1>
    </header>
    <!-- เนื้อหา -->
    <section class="container mx-auto mt-8 p-6 bg-white rounded-2xl shadow-md">
        <!-- Flash Message -->
        @if (session('success'))
            <div class="mb-6 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg">
                {{ session('success') }}
            </div>
        @endif
        <!-- ปุ่มกลับหน้าแรก -->
        <div class="mb-6">
            <a href="{{ route('dashboard') }}" 
               class="inline-block px-4 py-2 bg-gray-400 hover:bg-gray-500 text-white rounded-lg shadow">
                ⬅️ กลับหน้าแรก
            </a>
        </div>
        <!-- หัวตาราง -->
        <div class="flex flex-col sm:flex-row justify-between items-center mb-6 gap-4">
            <h2 class="text-xl font-semibold text-pink-600">รายการสินค้า</h2>
            <!-- ฟอร์มเลือกหมวดหมู่ -->
            <form action="{{ route('products.index') }}" method="GET" class="flex space-x-2">
                <select name="category" class="border rounded-lg px-3 py-1">
                    <option value="">-- ทุกหมวดหมู่ --</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat }}" {{ $category == $cat ? 'selected' : '' }}>
                            {{ $cat }}
                        </option>
                    @endforeach
                </select>
                <button type="submit" class="bg-pink-400 hover:bg-pink-500 text-white px-3 py-1 rounded-lg">
                    🔍 ค้นหา
                </button>
            </form>
            <a href="{{ route('products.create') }}"
               class="px-4 py-2 bg-pink-400 hover:bg-pink-500 text-white rounded-lg shadow">
                ➕ เพิ่มสินค้าใหม่
            </a>
        </div>
        @if($lowStockProducts->count() > 0)
            <div class="mb-6 p-4 bg-yellow-50 border-l-4 border-yellow-400 rounded-lg shadow-sm">
                <h3 class="text-lg font-semibold text-yellow-700 mb-2">⚠️ สินค้าใกล้หมด</h3>
                <ul class="list-disc list-inside text-gray-700">
                    @foreach($lowStockProducts as $item)
                        <li>
                            <span class="font-semibold">{{ $item->name }}</span>
                            (เหลือ {{ $item->stock }} ชิ้น)
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif
        <!-- ตารางสินค้า -->
        <div class="overflow-x-auto">
            <table class="table-auto w-full border-collapse border border-pink-200">
                <thead>
                    <tr class="bg-pink-100 text-pink-700">
                        <th class="border border-pink-200 px-4 py-2">ID</th>
                        <th class="border border-pink-200 px-4 py-2">รูปสินค้า</th>
                        <th class="border border-pink-200 px-4 py-2">ชื่อสินค้า</th>
                        <th class="border border-pink-200 px-4 py-2">รายละเอียด</th>
                        <th class="border border-pink-200 px-4 py-2">ราคา</th>         
                        <th class="border border-pink-200 px-4 py-2">จำนวน</th>
                        <th class="border border-pink-200 px-4 py-2">หมวดหมู่</th>
                        <th class="border border-pink-200 px-4 py-2">การจัดการ</th>              
                    </tr>
                </thead>
                <tbody>
                    @forelse ($products as $product)
                        <tr class="hover:bg-pink-50">
                            <td class="border border-pink-200 px-4 py-2 text-center">{{ $loop->iteration }}</td>

                            <td class="border border-pink-200 px-4 py-2 text-center">
                                @if($product->image)
                                    <img src="{{ asset('storage/' . $product->image) }}" 
                                        alt="{{ $product->name }}" 
                                        class="h-16 mx-auto rounded">
                                @else
                                    <span class="text-gray-400">ไม่มีรูป</span>
                                @endif
                            </td>
                            <td class="border border-pink-200 px-4 py-2">{{ $product->name }}</td>
                            <td class="border border-pink-200 px-4 py-2">
                                {{ $product->description ? Str::limit($product->description, 50, '...') : '-' }}
                            </td>
                            <td class="border border-pink-200 px-4 py-2 text-center font-semibold text-pink-600">
                                ฿ {{ number_format($product->price, 2) }}
                            </td>               
                            <td class="border border-pink-200 px-4 py-2 text-center 
                                {{ $product->stock < 5 ? 'text-red-600 font-semibold' : '' }}">
                                {{ $product->stock }}
                            </td>
                            <td class="border border-pink-200 px-4 py-2 text-center">{{ $product->category }}</td>
                            <td class="border border-pink-200 px-4 py-2 text-center space-x-1">
                                <a href="{{ route('products.edit', $product->id) }}"
                                class="px-3 py-1 bg-yellow-400 hover:bg-yellow-500 text-white rounded shadow">✏️</a>
                                <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="px-3 py-1 bg-red-500 hover:bg-red-600 text-white rounded shadow"
                                        onclick="return confirm('คุณแน่ใจหรือไม่ว่าต้องการลบสินค้านี้?')">
                                        🗑️
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-4 text-gray-500">
                                😔 ยังไม่มีข้อมูลสินค้า
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

</body>
</html>
