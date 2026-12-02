<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>รายละเอียดการขาย {{ $sale->invoice_no }}</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        /* สำหรับหน้าพิมพ์ */
        @media print {
            header, .no-print {
                display: none;
            }
            body {
                background: white;
            }
            section {
                box-shadow: none;
                border: none;
                margin: 0;
                padding: 0;
            }
        }
    </style>
</head>
<body class="bg-pink-50">

<header class="bg-pink-300 text-white py-6 shadow-lg no-print">
    <h1 class="text-3xl font-bold text-center">🧾 รายละเอียดการขาย</h1>
</header>

<section class="container mx-auto mt-8 p-6 bg-white rounded-2xl shadow-md" id="invoice-area">

    <div class="mb-4">
        <h2 class="text-xl font-bold text-pink-600">ข้อมูลบิล</h2>
        <p><strong>เลขที่ใบกำกับ:</strong> {{ $sale->invoice_no }}</p>
        <p><strong>วันที่ขาย:</strong> {{ $sale->created_at->format('d/m/Y H:i') }}</p>
        <p><strong>ลูกค้า:</strong> {{ $sale->customer->name ?? 'ไม่ระบุ' }}</p>
        <p><strong>วิธีชำระเงิน:</strong>
            @switch($sale->payment_method)
                @case('cash') เงินสด @break
                @case('transfer') โอน/QR พร้อมเพย์ @break
                @case('credit_card') 💳 บัตรเครดิต / เดบิต @break
                @case('ewallet') 📱 e-Wallet @break
                @default - 
            @endswitch
        </p>
    </div>

    <h3 class="text-lg font-semibold text-pink-600 mt-6 mb-2">รายการสินค้า</h3>
    <table class="table-auto w-full border-collapse border border-pink-200">
        <thead>
            <tr class="bg-pink-100 text-pink-700">
                <th class="border border-pink-200 px-4 py-2">ชื่อสินค้า</th>
                <th class="border border-pink-200 px-4 py-2">จำนวน</th>
                <th class="border border-pink-200 px-4 py-2">ราคาต่อหน่วย</th>
                <th class="border border-pink-200 px-4 py-2">รวม</th>
            </tr>

        </thead>
        <tbody>
            @foreach ($sale->items as $item)
                <tr class="hover:bg-pink-50">
                    <td class="border border-pink-200 px-4 py-2">{{ $item->product->name }}</td>
                    <td class="border border-pink-200 px-4 py-2 text-center">{{ $item->quantity }}</td>
                    <td class="border border-pink-200 px-4 py-2 text-right">{{ number_format($item->unit_price, 2) }}</td>
                    <td class="border border-pink-200 px-4 py-2 text-right">{{ number_format($item->line_total, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr class="bg-pink-100 font-bold">
                <td colspan="3" class="text-right border border-pink-200 px-4 py-2">ยอดสุทธิ</td>
                <td class="border border-pink-200 px-4 py-2 text-right text-pink-600">{{ number_format($sale->total_amount, 2) }} ฿</td>
            </tr>
        </tfoot>

    </table>

    {{-- ✅ แสดง QR พร้อมเพย์เฉพาะเมื่อเป็นการโอน --}}
    @if($sale->payment_method === 'transfer')
        <div class="mt-8 text-center">
            <p class="text-lg font-semibold text-pink-600 mb-2">สแกน QR พร้อมเพย์เพื่อชำระเงิน</p>
            {!! QrCode::size(200)->generate("https://promptpay.io/0123456789012/{$sale->total_amount}") !!}
            <p class="mt-2 text-gray-700">ยอดชำระ: {{ number_format($sale->total_amount, 2) }} บาท</p>
        </div>
    @endif

    <div class="mt-6 flex justify-between no-print">
        <a href="{{ route('sales.index') }}" 
           class="px-4 py-2 bg-gray-400 hover:bg-gray-500 text-white rounded-lg">
            ⬅️ กลับไปหน้ารายการขาย
        </a>

        <div class="space-x-2">
            <button onclick="window.print()" 
                    class="px-4 py-2 bg-pink-500 hover:bg-pink-600 text-white rounded-lg">
                🖨️ พิมพ์บิล
            </button>

            <a href="{{ route('sales.invoice', $sale->id) }}" 
               class="px-4 py-2 bg-green-500 hover:bg-green-600 text-white rounded-lg">
                ⬇️ ดาวน์โหลด PDF
            </a>
        </div>
    </div>

</section>

</body>
</html>
