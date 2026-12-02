<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🧍 ระบบจัดการลูกค้า</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-pink-50">

    <!-- Header -->
    <header class="bg-pink-300 text-white py-6 shadow-lg">
        <h1 class="text-3xl font-bold text-center">🧍 ระบบจัดการลูกค้า</h1>
    </header>

    <!-- เนื้อหา -->
    <section class="container mx-auto mt-8 p-6 bg-white rounded-2xl shadow-md">

        <!-- ปุ่มกลับหน้าแรก -->
        <div class="mb-6">
            <a href="{{ route('dashboard') }}" 
               class="inline-block px-4 py-2 bg-gray-400 hover:bg-gray-500 text-white rounded-lg shadow">
                ⬅️ กลับหน้าแรก
            </a>
        </div>

        <!-- ส่วนหัวตาราง -->
        <div class="flex flex-col sm:flex-row justify-between items-center mb-6 gap-4">
            <h2 class="text-xl font-semibold text-pink-600">รายการลูกค้าทั้งหมด</h2>
            <!-- ฟอร์มเลือกระดับสมาชิก -->
            <form action="{{ route('customers.index') }}" method="GET" class="flex space-x-2">
                <select name="level"
                    class="border border-pink-300 rounded-lg px-3 py-1 focus:ring-pink-300 focus:border-pink-400 bg-white text-gray-700">
                    <option value="">-- ทุกระดับสมาชิก --</option>
                    @foreach (['ทั่วไป', 'VIP', 'Premium'] as $lvl)
                        <option value="{{ $lvl }}" {{ request('level') == $lvl ? 'selected' : '' }}>
                            {{ $lvl }}
                        </option>
                    @endforeach
                </select>
                <button type="submit"
                    class="bg-pink-400 hover:bg-pink-500 text-white px-3 py-1 rounded-lg transition shadow">
                    🔍 ค้นหา
                </button>
            </form>
            <!-- ปุ่มเพิ่มลูกค้าใหม่ -->
            <a href="{{ route('customers.create') }}" 
               class="px-4 py-2 bg-pink-400 hover:bg-pink-500 text-white rounded-lg shadow">
                ➕ เพิ่มลูกค้าใหม่
            </a>
        </div>
        <!-- ตารางลูกค้า -->
        <div class="overflow-x-auto">
            <table class="table-auto w-full border-collapse border border-pink-200">
                <thead>
                    <tr class="bg-pink-100 text-pink-700">
                        <th class="border border-pink-200 px-4 py-2">ลำดับ</th>
                        <th class="border border-pink-200 px-4 py-2">ชื่อ</th>
                        <th class="border border-pink-200 px-4 py-2">เบอร์โทร</th>
                        <th class="border border-pink-200 px-4 py-2">อีเมล</th>
                        <th class="border border-pink-200 px-4 py-2">ที่อยู่</th>
                        <th class="border border-pink-200 px-4 py-2">ระดับสมาชิก</th>
                        <th class="border border-pink-200 px-4 py-2">การจัดการ</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($customers as $customer)
                        @php
                            $levelColor = match($customer->member_level) {
                                'Premium' => 'bg-yellow-100 text-yellow-700 font-semibold border border-yellow-200',
                                'VIP'     => 'bg-blue-100 text-blue-700 font-semibold border border-blue-200',
                                default   => 'bg-pink-50 text-pink-700 border border-pink-100',
                            };
                        @endphp
                        <tr class="hover:bg-pink-50">
                            <td class="border border-pink-200 px-4 py-2 text-center">{{ $loop->iteration }}</td>
                            <td class="border border-pink-200 px-4 py-2">{{ $customer->name }}</td>
                            <td class="border border-pink-200 px-4 py-2 text-center">{{ $customer->phone ?? '-' }}</td>
                            <td class="border border-pink-200 px-4 py-2 text-center">{{ $customer->email ?? '-' }}</td>
                            <td class="border border-pink-200 px-4 py-2 text-center">{{ $customer->address ?? '-' }}</td>
                            <td class="border border-pink-200 px-4 py-2 text-center">
                                <span class="inline-block px-3 py-1 rounded-lg {{ $levelColor }}">
                                    {{ $customer->member_level ?? 'ทั่วไป' }}
                                </span>
                            </td>
                            <td class="border border-pink-200 px-4 py-2 text-center space-x-1">
                                <a href="{{ route('customers.show', $customer->id) }}" 
                                   class="px-3 py-1 bg-blue-400 hover:bg-blue-500 text-white rounded shadow">🧾</a>
                                <a href="{{ route('customers.edit', $customer->id) }}" 
                                   class="px-3 py-1 bg-yellow-400 hover:bg-yellow-500 text-white rounded shadow">✏️</a>
                                <form action="{{ route('customers.destroy', $customer->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            onclick="return confirm('แน่ใจหรือไม่ว่าต้องการลบลูกค้าคนนี้?')"
                                            class="px-3 py-1 bg-red-500 hover:bg-red-600 text-white rounded shadow">
                                        🗑️
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-gray-500">
                                😔 ยังไม่มีข้อมูลลูกค้า
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </section>

</body>
</html>
