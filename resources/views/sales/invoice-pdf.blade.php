<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>ใบเสร็จ {{ $sale->invoice_no }}</title>
    <style>
        @font-face {
            font-family: 'THSarabunNew';
            font-style: normal;
            font-weight: normal;
            src: url('{{ public_path('fonts/THSarabunNew.ttf') }}') format('truetype');
        }

        * {
            font-family: 'THSarabunNew', sans-serif !important;
            font-size: 16px;
            line-height: 1.4;
        }

        h1, h2, h3 {
            margin: 0;
            padding: 0;
            text-align: center;
        }

        .header {
            text-align: center;
            margin-bottom: 15px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th, td {
            border: 1px solid #aaa;
            padding: 6px;
        }

        th {
            background: #f2f2f2;
            text-align: center;
        }

        .text-right { text-align: right; }
        .text-center { text-align: center; }

        .total {
            text-align: right;
            font-weight: bold;
        }

        .qr-section {
            text-align: center;
            margin-top: 25px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>ใบเสร็จรับเงิน</h1>
        <h3>POS Mobile Shop</h3>
        <p>เลขที่ใบเสร็จ: {{ $sale->invoice_no }}</p>
        <p>วันที่: {{ $sale->created_at->format('d/m/Y H:i') }}</p>
        <p>ลูกค้า: {{ $sale->customer->name ?? 'ไม่ระบุ' }}</p>
        <p>วิธีชำระเงิน:
            @switch($sale->payment_method)
                @case('cash') เงินสด @break
                @case('transfer') โอน/QR พร้อมเพย์ @break
                @case('credit_card') บัตรเครดิต / เดบิต @break
                @case('ewallet') e-Wallet @break
            @endswitch
        </p>
        @if($sale->discount > 0)
            <p>ส่วนลด: {{ number_format($sale->discount, 2) }} ฿</p>
        @endif
        @if($sale->vat_included)
            <p>รวม VAT 7% ({{ number_format($sale->vat_amount, 2) }} ฿)</p>
        @endif
    </div>

    <table>
        <thead>
            <tr>
                <th>ชื่อสินค้า</th>
                <th>จำนวน</th>
                <th>ราคาต่อหน่วย (บาท)</th>
                <th>รวม (บาท)</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($sale->items as $item)
                <tr>
                    <td>{{ $item->product->name }}</td>
                    <td class="text-center">{{ $item->quantity }}</td>
                    <td class="text-right">{{ number_format($item->unit_price, 2) }}</td>
                    <td class="text-right">{{ number_format($item->line_total, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="3" class="total">ยอดสุทธิ</td>
                <td class="total">{{ number_format($sale->total_amount, 2) }} บาท</td>
            </tr>
        </tfoot>


    </table>

    {{-- ✅ แสดง QR เฉพาะบิลที่เป็นการโอน --}}
    @if($qrImage)
        <div style="text-align:center; margin-top: 20px;">
            <p>สแกน QR พร้อมเพย์เพื่อชำระเงิน</p>
            <img src="{{ $qrImage }}" width="180" height="180" alt="QR PromptPay">
            <p style="margin-top: 5px;">ยอดชำระ: {{ number_format($sale->total_amount, 2) }} บาท</p>
        </div>
    @endif

    <p style="text-align:center; margin-top: 30px;">ขอบคุณที่ใช้บริการ</p>
</body>
</html>
