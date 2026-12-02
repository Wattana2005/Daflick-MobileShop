<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🏆 สินค้าขายดี Top 5</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-pink-50">
    <header class="bg-pink-300 text-white py-6 shadow-lg">
        <h1 class="text-3xl font-bold text-center">🏆 สินค้าขายดี Top 5</h1>
    </header>
    <section class="container mx-auto mt-8 p-6 bg-white rounded-2xl shadow-md">
        <div class="flex justify-between items-center mb-6">
            <a href="{{ route('reports.index') }}" 
               class="px-4 py-2 bg-gray-400 hover:bg-gray-500 text-white rounded-lg shadow">
                ⬅️ กลับไปหน้ารายงาน
            </a>
        </div>
        <h2 class="text-xl font-semibold text-pink-600 mb-4 text-center">
            📊 5 อันดับสินค้าขายดีที่สุด
        </h2>
        <!-- ตาราง Top 5 -->
        <table class="table-auto w-full border-collapse border border-pink-200 mb-10">
            <thead>
                <tr class="bg-pink-100 text-pink-700">
                    <th class="border border-pink-200 px-4 py-2 text-center">อันดับ</th>
                    <th class="border border-pink-200 px-4 py-2 text-center">ชื่อสินค้า</th>
                    <th class="border border-pink-200 px-4 py-2 text-center">จำนวนที่ขายได้</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($topProducts as $index => $product)
                    <tr class="hover:bg-pink-50">
                        <td class="border border-pink-200 px-4 py-2 text-center font-semibold">{{ $index + 1 }}</td>
                        <td class="border border-pink-200 px-4 py-2">{{ $product->name }}</td>
                        <td class="border border-pink-200 px-4 py-2 text-center">{{ $product->total_sold }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <!-- กราฟ Chart.js -->
        <div class="bg-pink-100 p-6 rounded-lg shadow">
            <canvas id="topProductsChart"></canvas>
        </div>
    </section>
    <script>
        const ctx = document.getElementById('topProductsChart').getContext('2d');
        const chart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: {!! json_encode($topProducts->pluck('name')) !!},
                datasets: [{
                    label: 'จำนวนที่ขายได้',
                    data: {!! json_encode($topProducts->pluck('total_sold')) !!},
                    backgroundColor: [
                        '#f472b6', '#ec4899', '#db2777', '#be185d', '#9d174d'
                    ]
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { display: false },
                    title: {
                        display: true,
                        text: 'Top 5 สินค้าขายดี 💖',
                        font: { size: 18 }
                    }
                },
                scales: {
                    y: { beginAtZero: true }
                }
            }
        });
    </script>
</body>
</html>
