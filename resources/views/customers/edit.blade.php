<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>แก้ไขข้อมูลลูกค้า</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-pink-50">

<header class="bg-pink-300 text-white py-6 shadow-lg">
    <h1 class="text-3xl font-bold text-center">✏️ แก้ไขข้อมูลลูกค้า</h1>
</header>

<section class="container mx-auto mt-8 p-6 bg-white rounded-2xl shadow-md">
    <form action="{{ route('customers.update', $customer->id) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-pink-700">ชื่อ-นามสกุล</label>
            <input type="text" name="name" value="{{ $customer->name }}" class="w-full border border-pink-300 rounded-lg px-3 py-2" required>
        </div>

        <div>
            <label class="block text-pink-700">เบอร์โทร</label>
            <input type="text" name="phone" value="{{ $customer->phone }}" class="w-full border border-pink-300 rounded-lg px-3 py-2">
        </div>

        <div>
            <label class="block text-pink-700">อีเมล</label>
            <input type="email" name="email" value="{{ $customer->email }}" class="w-full border border-pink-300 rounded-lg px-3 py-2">
        </div>

        <div>
            <label class="block text-pink-700">ที่อยู่</label>
            <textarea name="address" rows="3" class="w-full border border-pink-300 rounded-lg px-3 py-2">{{ $customer->address }}</textarea>
        </div>

        <div>
            <label class="block text-pink-700">ระดับสมาชิก</label>
            <select name="member_level" class="w-full border border-pink-300 rounded-lg px-3 py-2">
                <option value="">-- เลือกระดับสมาชิก --</option>
                <option value="ทั่วไป" {{ $customer->member_level == 'ทั่วไป' ? 'selected' : '' }}>ทั่วไป</option>
                <option value="VIP" {{ $customer->member_level == 'VIP' ? 'selected' : '' }}>VIP</option>
                <option value="Premium" {{ $customer->member_level == 'Premium' ? 'selected' : '' }}>Premium</option>
            </select>
        </div>

        <div class="flex justify-between">
            <a href="{{ route('customers.index') }}" class="px-4 py-2 bg-gray-400 hover:bg-gray-500 text-white rounded-lg">
                ⬅️ กลับ
            </a>
            <button type="submit" class="px-4 py-2 bg-pink-500 hover:bg-pink-600 text-white rounded-lg">
                💾 บันทึกการแก้ไข
            </button>
        </div>
    </form>
</section>

</body>
</html>
