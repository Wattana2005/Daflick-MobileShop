<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>📊 รายงานยอดขาย</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-pink-50 min-h-screen flex flex-col">
    <!-- Header -->
    <header class="bg-pink-300 text-white py-6 shadow-lg">
        <h1 class="text-3xl font-bold text-center tracking-wide">📊 รายงานยอดขาย</h1>
    </header>
    <!-- เนื้อหา -->
    <main class="container mx-auto mt-8 mb-10 p-6 bg-white rounded-2xl shadow-md flex-grow">    
        <!-- ปุ่มกลับ -->
        <div class="flex justify-between items-center mb-8">
            <a href="{{ route('dashboard') }}" 
               class="px-4 py-2 bg-gray-400 hover:bg-gray-500 text-white rounded-lg shadow transition">
                ⬅️ กลับหน้าแรก
            </a>
            <a href="{{ route('reports.top_products') }}" 
               class="px-4 py-2 bg-pink-500 hover:bg-pink-600 text-white rounded-lg shadow transition">
                🏆 ดูสินค้าขายดี Top 5
            </a>
        </div>
        <!-- ฟอร์มเลือกวันที่ -->
        <form method="GET" action="{{ route('reports.index') }}" 
              class="flex flex-col sm:flex-row gap-4 justify-center items-end mb-10">
            <div>
                <label class="block text-pink-600 font-semibold mb-1">วันที่เริ่มต้น</label>
                <input type="date" name="start_date" value="{{ $startDate }}"
                       class="border border-pink-300 rounded-lg px-3 py-2 w-48 focus:ring-pink-300 focus:border-pink-500">
            </div>
            <div>
                <label class="block text-pink-600 font-semibold mb-1">วันที่สิ้นสุด</label>
                <input type="date" name="end_date" value="{{ $endDate }}"
                       class="border border-pink-300 rounded-lg px-3 py-2 w-48 focus:ring-pink-300 focus:border-pink-500">
            </div>
            <button type="submit" 
                    class="bg-pink-500 hover:bg-pink-600 text-white rounded-lg px-5 py-2 shadow transition">
                📅 ดูรายงาน
            </button>
        </form>
        <!-- กล่องสรุป -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 mb-8">
            <div class="bg-pink-100 p-6 rounded-lg shadow hover:shadow-lg transform hover:scale-105 transition">
                <p class="text-lg text-pink-600 font-semibold">ยอดขายรวม</p>
                <p class="text-3xl font-bold text-pink-600 mt-2">฿ {{ number_format($totalAmount, 2) }}</p>
            </div>
            <div class="bg-yellow-100 p-6 rounded-lg shadow hover:shadow-lg transform hover:scale-105 transition">
                <p class="text-lg text-yellow-600 font-semibold">จำนวนบิล</p>
                <p class="text-3xl font-bold text-yellow-600 mt-2">{{ $totalInvoices }} บิล</p>
            </div>
        </div>
        <!-- ตาราง -->
        <div class="overflow-x-auto">
            <table class="table-auto w-full border-collapse border border-pink-200 rounded-lg overflow-hidden">
                <thead>
                    <tr class="bg-pink-100 text-pink-700 text-center">
                        <th class="border border-pink-200 px-4 py-2">Invoice</th>
                        <th class="border border-pink-200 px-4 py-2">ลูกค้า</th>
                        <th class="border border-pink-200 px-4 py-2">สินค้า</th>
                        <th class="border border-pink-200 px-4 py-2">ยอดรวม (บาท)</th>
                        <th class="border border-pink-200 px-4 py-2">วันที่</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($sales as $sale)
                        <tr class="hover:bg-pink-50 align-top text-sm">
                            <td class="border border-pink-200 px-4 py-2 text-center font-semibold text-gray-700">
                                {{ $sale->invoice_no }}
                            </td>
                            <td class="border border-pink-200 px-4 py-2 text-center">{{ $sale->customer->name ?? '-' }}</td>
                            <td class="border border-pink-200 px-4 py-2 text-left leading-relaxed">
                                @foreach ($sale->items as $item)
                                    <div>• {{ $item->product->name ?? 'สินค้าถูกลบแล้ว' }} 
                                        <span class="text-gray-500">({{ $item->quantity }} ชิ้น)</span>
                                    </div>
                                @endforeach
                            </td>
                            <td class="border border-pink-200 px-4 py-2 text-right font-semibold text-pink-600">
                                {{ number_format($sale->total_amount, 2) }}
                            </td>
                            <td class="border border-pink-200 px-4 py-2 text-center text-gray-600">
                                {{ $sale->created_at->format('d/m/Y H:i') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-6 text-gray-500 text-lg">
                                😔 ไม่พบข้อมูลการขาย
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>
