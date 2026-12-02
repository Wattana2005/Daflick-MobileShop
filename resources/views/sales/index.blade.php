<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>รายการขาย</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-pink-50">

    <!-- Header -->
    <header class="bg-pink-300 text-white py-6 shadow-lg">
        <h1 class="text-3xl font-bold text-center">📋 รายการขายทั้งหมด</h1>
    </header>

    <section class="container mx-auto mt-8 p-6 bg-white rounded-2xl shadow-md">

        <!-- ปุ่มกลับ + เพิ่มการขาย -->
        <div class="mb-4 flex justify-between">
            <a href="{{ route('dashboard') }}" 
               class="inline-block px-4 py-2 bg-gray-400 hover:bg-gray-500 text-white rounded-lg shadow">
                ⬅️ กลับหน้าแรก
            </a>

            <a href="{{ route('sales.create') }}" 
               class="px-4 py-2 bg-pink-400 hover:bg-pink-500 text-white rounded-lg shadow">
                ➕ เพิ่มการขายใหม่
            </a>
        </div>

        <!-- ตัวกรองค้นหา -->
        <form method="GET" action="{{ route('sales.index') }}" class="flex flex-wrap justify-center gap-3 mb-6">
            <select name="payment_method" class="border border-pink-300 rounded-lg px-3 py-2 focus:ring-pink-300 focus:border-pink-400">
                <option value="">-- ทุกวิธีชำระเงิน --</option>
                <option value="cash" {{ request('payment_method') == 'cash' ? 'selected' : '' }}>เงินสด</option>
                <option value="transfer" {{ request('payment_method') == 'transfer' ? 'selected' : '' }}>โอน/QR พร้อมเพย์</option>
                <option value="credit_card" {{ request('payment_method') == 'credit_card' ? 'selected' : '' }}>บัตรเครดิต / เดบิต</option>
                <option value="ewallet" {{ request('payment_method') == 'ewallet' ? 'selected' : '' }}>e-Wallet</option>
            </select>

            <input type="date" name="date" value="{{ request('date') }}" 
                   class="border border-pink-300 rounded-lg px-3 py-2 focus:ring-pink-300 focus:border-pink-400">

            <button type="submit" class="bg-pink-400 hover:bg-pink-500 text-white px-3 py-2 rounded-lg shadow">
                🔍 ค้นหา
            </button>
        </form>

        <!-- ตารางข้อมูล -->
        <div class="overflow-x-auto">
            <table class="table-auto w-full border-collapse border border-pink-200 text-sm">
                <thead>
                    <tr class="bg-pink-100 text-pink-700 text-center">
                        <th class="border border-pink-200 px-4 py-2">Invoice</th>
                        <th class="border border-pink-200 px-4 py-2">ลูกค้า</th>
                        <th class="border border-pink-200 px-4 py-2">สินค้า</th>
                        <th class="border border-pink-200 px-4 py-2">ยอดรวม (บาท)</th>
                        <th class="border border-pink-200 px-4 py-2">วิธีชำระเงิน</th>
                        <th class="border border-pink-200 px-4 py-2">วันที่ขาย</th>
                        <th class="border border-pink-200 px-4 py-2">การจัดการ</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($sales as $sale)
                        @php
                            $paymentStyle = match($sale->payment_method) {
                                'cash' => 'bg-green-100 text-green-700',
                                'transfer' => 'bg-blue-100 text-blue-700',
                                'credit_card' => 'bg-purple-100 text-purple-700',
                                'ewallet' => 'bg-yellow-100 text-yellow-700',
                                default => 'bg-gray-100 text-gray-700',
                            };
                        @endphp
                        <tr class="hover:bg-pink-50 align-top">
                            <td class="border border-pink-200 px-4 py-2 text-center">{{ $sale->invoice_no }}</td>
                            <td class="border border-pink-200 px-4 py-2 text-center">
                                {{ $sale->customer->name ?? '-' }}
                            </td>
                            <!-- รายการสินค้า -->
                            <td class="border border-pink-200 px-4 py-2 text-left">
                                @foreach ($sale->items as $item)
                                    <div>{{ $item->product->name ?? '-' }} ({{ $item->quantity }} ชิ้น)</div>
                                @endforeach
                            </td>
                            <!-- ยอดรวม -->
                            <td class="border border-pink-200 px-4 py-2 text-right font-semibold">
                                {{ number_format($sale->total_amount, 2) }}
                            </td>
                            <!-- วิธีชำระเงิน -->
                            <td class="border border-pink-200 px-4 py-2 text-center">
                                <span class="inline-block px-3 py-1 rounded-full font-semibold {{ $paymentStyle }}">
                                    @switch($sale->payment_method)
                                        @case('cash') 💵 เงินสด @break
                                        @case('transfer') 💰 โอน/QR @break
                                        @case('credit_card') 💳 บัตรเครดิต @break
                                        @case('ewallet') 📱 e-Wallet @break
                                        @default ❓ ไม่ระบุ
                                    @endswitch
                                </span>
                            </td>
                            <td class="border border-pink-200 px-4 py-2 text-center">
                                {{ $sale->created_at->format('d/m/Y H:i') }}
                            </td>
                            <td class="border border-pink-200 px-4 py-2 text-center space-x-2">
                                <a href="{{ route('sales.show', $sale->id) }}" class="text-blue-500 hover:underline">ดูรายละเอียด</a>
                                <a href="{{ route('sales.invoice', $sale->id) }}" class="text-green-600 hover:underline">⬇️ PDF</a>
                                <form action="{{ route('sales.destroy', $sale->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                        class="text-red-500 hover:text-red-700"
                                        onclick="return confirm('แน่ใจว่าจะลบการขายนี้?')">
                                        🗑️ ลบ
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-6 text-gray-500">ยังไม่มีข้อมูลการขาย</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

</body>
</html>
