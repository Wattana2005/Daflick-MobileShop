<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ประวัติการซื้อของ {{ $customer->name }}</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-pink-50">
<header class="bg-pink-300 text-white py-6 shadow-lg">
    <h1 class="text-3xl font-bold text-center">🧾 ประวัติการซื้อของ {{ $customer->name }}</h1>
</header>
<div class="mb-6 text-center">
    <p class="text-lg text-pink-600 font-semibold">แต้มสะสมปัจจุบัน</p>
    <p class="text-3xl font-bold text-pink-600">{{ $customer->points }} 🪙 คะแนน</p>
</div>
<section class="container mx-auto mt-8 p-6 bg-white rounded-2xl shadow-md">
    <div class="mb-4">
        <a href="{{ route('customers.index') }}" 
           class="px-4 py-2 bg-gray-400 hover:bg-gray-500 text-white rounded-lg">⬅️ กลับ</a>
    </div>
    @if ($customer->sales->count() > 0)
        <table class="table-auto w-full border-collapse border border-pink-200">
            <thead>
                <tr class="bg-pink-100 text-pink-700">
                    <th class="border border-pink-200 px-4 py-2">Invoice</th>
                    <th class="border border-pink-200 px-4 py-2">วันที่</th>
                    <th class="border border-pink-200 px-4 py-2">สินค้า</th>
                    <th class="border border-pink-200 px-4 py-2">ยอดรวม (บาท)</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($customer->sales as $sale)
                    <tr class="hover:bg-pink-50 align-top">
                        <td class="border border-pink-200 px-4 py-2 text-center">{{ $sale->invoice_no }}</td>
                        <td class="border border-pink-200 px-4 py-2 text-center">{{ $sale->created_at->format('d/m/Y H:i') }}</td>
                        <td class="border border-pink-200 px-4 py-2 text-left">
                            <ul class="list-disc list-inside">
                                @foreach ($sale->items as $item)
                                    <li>{{ $item->product->name ?? 'สินค้าถูกลบแล้ว' }} ({{ $item->quantity }} ชิ้น)</li>
                                @endforeach
                            </ul>
                        </td>
                        <td class="border border-pink-200 px-4 py-2 text-right font-semibold">
                            ฿ {{ number_format($sale->total_amount, 2) }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p class="text-center text-gray-500 mt-6">ลูกค้าคนนี้ยังไม่มีประวัติการซื้อ</p>
    @endif
</section>

</body>
</html>
