<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>บันทึกการขาย</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">

    <script>
        let rowIndex = 1;

        // เพิ่มแถวสินค้าใหม่ในฟอร์ม
        function addProductRow() {
            const container = document.getElementById('product-list');
            const template = document.getElementById('product-row-template').content.cloneNode(true);
            const select = template.querySelector('select');
            const input = template.querySelector('input');

            // ตั้งชื่อ name ไม่ให้ซ้ำ เช่น products[0][id], products[1][id]
            select.name = `products[${rowIndex}][id]`;
            input.name = `products[${rowIndex}][quantity]`;

            // เมื่อเปลี่ยนสินค้า หรือกรอกจำนวน → คำนวณราคารวมทันที
            select.addEventListener('change', calculateTotal);
            input.addEventListener('input', calculateTotal);

            container.appendChild(template);
            rowIndex++;
            calculateTotal();
        }

        // ฟังก์ชันคำนวณยอดรวมราคาสินค้าทั้งหมดแบบเรียลไทม์
        function calculateTotal() {
            let total = 0;
            const rows = document.querySelectorAll('#product-list .product-row');

            rows.forEach(row => {
                const select = row.querySelector('select');
                const input = row.querySelector('input[type="number"]');
                const selected = select.selectedOptions[0];
                if (selected) {
                    const price = parseFloat(selected.dataset.price) || 0;
                    const qty = parseInt(input.value) || 0;
                    total += price * qty;
                }
            });

            // แสดงยอดรวมสินค้าแบบเรียลไทม์
            document.getElementById('total-amount').textContent = total.toFixed(2);
            document.getElementById('final-total').textContent = total.toFixed(2);
        }

        // เปลี่ยนฟอร์มตามวิธีชำระเงิน เช่น แสดงช่องกรอกบัตร หรือ Wallet
        function togglePaymentFields() {
            const method = document.getElementById('payment_method').value;
            document.getElementById('credit-info').classList.add('hidden');
            document.getElementById('wallet-info').classList.add('hidden');

            if (method === 'credit_card') {
                document.getElementById('credit-info').classList.remove('hidden');
            } else if (method === 'ewallet') {
                document.getElementById('wallet-info').classList.remove('hidden');
            }
        }

        // แสดงแต้มสะสมของลูกค้าทันทีเมื่อเลือกชื่อ
        function showCustomerPoints() {
            const select = document.getElementById('customer_id');
            const points = select.selectedOptions[0]?.dataset.points;
            document.getElementById('points-display').textContent = points ? `${points} แต้ม` : '-';
        }

        // Event: เมื่อมีการเปลี่ยนสินค้า หรือจำนวน → คำนวณราคาใหม่
        document.addEventListener('input', (e) => {
            if (e.target.matches('#product-list select, #product-list input')) {
                calculateTotal();
            }
        });

        // เมื่อโหลดหน้าเว็บครั้งแรก → คำนวณยอดรวมเริ่มต้น (0.00)
        document.addEventListener('DOMContentLoaded', () => {
            calculateTotal();
        });
    </script>
</head>

<body class="bg-pink-50">

<header class="bg-pink-300 text-white py-6 shadow-lg">
    <h1 class="text-3xl font-bold text-center">➕ เพิ่มการขาย</h1>
</header>

<section class="container mx-auto mt-8 p-6 bg-white rounded-2xl shadow-md">

    <!-- ฟอร์มบันทึกการขาย -->
    <form action="{{ route('sales.store') }}" method="POST" class="space-y-5">
        @csrf

        <!-- เลือกลูกค้า -->
        <div>
            <label class="block text-pink-700 font-semibold">เลือกลูกค้า</label>
            <select name="customer_id" id="customer_id" onchange="showCustomerPoints()" class="w-full border border-pink-300 rounded-lg px-3 py-2">
                <option value="">-- ขายแบบไม่ระบุลูกค้า --</option>
                @foreach ($customers as $customer)
                    <option value="{{ $customer->id }}" data-points="{{ $customer->points }}">
                        {{ $customer->name }}
                    </option>
                @endforeach
            </select>
            <p class="mt-1 text-sm text-gray-500">แต้มสะสม: <span id="points-display">-</span></p>
        </div>

        <!-- รายการสินค้า -->
        <div id="product-list" class="space-y-3">
            <div class="product-row grid grid-cols-3 gap-2">
                <select name="products[0][id]" onchange="calculateTotal()" class="border rounded px-2 py-1">
                    @foreach($products as $p)
                        <option value="{{ $p->id }}" data-price="{{ $p->price }}">
                            {{ $p->name }} ({{ number_format($p->price,2) }}฿ / เหลือ {{ $p->stock }})
                        </option>
                    @endforeach
                </select>
                <input type="number" name="products[0][quantity]" value="1" min="1" 
                       class="border rounded px-2 py-1" oninput="calculateTotal()">
                <button type="button" onclick="addProductRow()" 
                        class="bg-pink-400 hover:bg-pink-500 text-white px-3 py-1 rounded">➕ เพิ่ม</button>
            </div>
        </div>

        <template id="product-row-template">
            <div class="product-row grid grid-cols-3 gap-2 mt-2">
                <select class="border rounded px-2 py-1">
                    @foreach($products as $p)
                        <option value="{{ $p->id }}" data-price="{{ $p->price }}">
                            {{ $p->name }} ({{ number_format($p->price,2) }}฿ / เหลือ {{ $p->stock }})
                        </option>
                    @endforeach
                </select>
                <input type="number" value="1" min="1" class="border rounded px-2 py-1" />
                <button type="button" onclick="this.parentNode.remove(); calculateTotal();" 
                        class="bg-red-400 hover:bg-red-500 text-white px-3 py-1 rounded">🗑️ ลบ</button>
            </div>
        </template>

        <!-- วิธีชำระเงิน -->
        <div>
            <label class="block text-pink-700 font-semibold mb-1">วิธีชำระเงิน</label>
            <select name="payment_method" id="payment_method" onchange="togglePaymentFields()" 
                    class="w-full border rounded px-3 py-2" required>
                <option value="cash">เงินสด</option>
                <option value="transfer">โอน/QR พร้อมเพย์</option>
                <option value="credit_card">บัตรเครดิต / เดบิต</option>
                <option value="ewallet">e-Wallet</option>
            </select>

            <!-- ฟอร์มย่อย: บัตรเครดิต -->
            <div id="credit-info" class="hidden mt-3 bg-purple-50 p-3 rounded-lg">
                <label class="block text-purple-700 font-semibold">ชื่อผู้ถือบัตร</label>
                <input type="text" class="w-full border rounded px-3 py-2 mb-2" placeholder="กรอกชื่อบนบัตร">
                <label class="block text-purple-700 font-semibold">หมายเลขบัตร</label>
                <input type="text" maxlength="16" class="w-full border rounded px-3 py-2" placeholder="XXXX XXXX XXXX XXXX">
            </div>

            <!-- ฟอร์มย่อย: e-Wallet -->
            <div id="wallet-info" class="hidden mt-3 bg-yellow-50 p-3 rounded-lg">
                <label class="block text-yellow-700 font-semibold">เลือก Wallet</label>
                <select class="w-full border rounded px-3 py-2">
                    <option>TrueMoney Wallet</option>
                    <option>ShopeePay</option>
                    <option>PromptPay</option>
                    <option>LINE Pay</option>
                </select>
            </div>
        </div>

        <!-- ยอดรวม -->
        <div class="text-right font-bold text-lg mt-4">
            💵 ยอดสุทธิทั้งหมด: 
            <span id="total-amount" class="text-pink-600 text-2xl">0.00</span> บาท
        </div>

        <!-- ปุ่ม -->
        <div class="flex justify-between mt-6">
            <a href="{{ route('sales.index') }}" class="px-4 py-2 bg-gray-400 hover:bg-gray-500 text-white rounded-lg shadow">
                ⬅️ กลับ
            </a>
            <button type="submit" class="px-6 py-3 bg-gradient-to-r from-pink-500 to-pink-600 hover:from-pink-600 hover:to-pink-700 text-white rounded-lg shadow-lg font-semibold transition-transform hover:scale-105">
                💾 บันทึกการขาย
            </button>
        </div>
    </form>
</section>
</body>
</html>
