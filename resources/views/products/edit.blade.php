<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>✏️ แก้ไขสินค้า</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-pink-50">

    <header class="bg-pink-300 text-white py-6 shadow-lg">
        <h1 class="text-3xl font-bold text-center">✏️ แก้ไขสินค้า</h1>
    </header>

    <section class="container mx-auto mt-8 p-6 bg-white rounded-2xl shadow-md">
        @if ($errors->any())
            <div class="mb-6 p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg">
                <ul class="list-disc list-inside text-left">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PUT')

            <!-- ชื่อสินค้า -->
            <div>
                <label class="block text-pink-700 font-semibold mb-1">ชื่อสินค้า</label>
                <input type="text" name="name" value="{{ $product->name }}" 
                       class="w-full border border-pink-300 rounded-lg px-3 py-2" required>
            </div>

            <!-- รายละเอียด -->
            <div>
                <label class="block text-pink-700 font-semibold mb-1">รายละเอียดสินค้า</label>
                <textarea name="description" rows="4" 
                          class="w-full border border-pink-300 rounded-lg px-3 py-2">{{ $product->description }}</textarea>
            </div>

            <!-- ราคา -->
            <div>
                <label class="block text-pink-700 font-semibold mb-1">ราคา (บาท)</label>
                <input type="number" name="price" value="{{ $product->price }}" 
                       step="0.01" min="0"
                       class="w-full border border-pink-300 rounded-lg px-3 py-2" required>
            </div>

            <!-- จำนวน -->
            <div>
                <label class="block text-pink-700 font-semibold mb-1">จำนวน</label>
                <input type="number" name="stock" value="{{ $product->stock }}" 
                       min="0"
                       class="w-full border border-pink-300 rounded-lg px-3 py-2" required>
            </div>           

            <!-- รูป -->
            <div>
                <label class="block text-pink-700 font-semibold mb-1">เลือกรูปสินค้าใหม่ (ถ้าต้องการเปลี่ยน)</label>
                <input type="file" name="image" accept="image/*" 
                       class="w-full border border-pink-300 rounded-lg px-3 py-2">
                @if($product->image)
                    <p class="mt-2 text-sm text-gray-600">รูปปัจจุบัน:</p>
                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" 
                         class="h-24 rounded shadow mt-1">
                @endif
            </div>

            <!-- หมวดหมู่ -->
            <div>
                <label class="block text-pink-700 font-semibold mb-1">หมวดหมู่สินค้า</label>
                <select name="category" class="w-full border border-pink-300 rounded-lg px-3 py-2" required>
                    <option value="">-- เลือกหมวดหมู่ --</option>
                    <option value="มือถือ" {{ $product->category == 'มือถือ' ? 'selected' : '' }}>มือถือ</option>
                    <option value="หูฟัง" {{ $product->category == 'หูฟัง' ? 'selected' : '' }}>หูฟัง</option>
                    <option value="แท็บเล็ต" {{ $product->category == 'แท็บเล็ต' ? 'selected' : '' }}>แท็บเล็ต</option>
                    <option value="อุปกรณ์เสริม" {{ $product->category == 'อุปกรณ์เสริม' ? 'selected' : '' }}>อุปกรณ์เสริม</option>
                </select>
            </div>

            <!-- ปุ่ม -->
            <div class="flex justify-between mt-6">
                <a href="{{ route('products.index') }}" 
                   class="px-4 py-2 bg-gray-400 hover:bg-gray-500 text-white rounded-lg shadow">
                    ⬅️ ย้อนกลับ
                </a>
                <button type="submit" 
                        class="px-4 py-2 bg-pink-500 hover:bg-pink-600 text-white rounded-lg shadow">
                    💾 อัปเดตสินค้า
                </button>
            </div>
        </form>
    </section>

</body>
</html>
