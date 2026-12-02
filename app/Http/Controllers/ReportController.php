<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sale;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\SalesReportExport;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    // แสดงรายงานยอดขายตามช่วงวันที่
    public function index(Request $request)
    {
        // รับค่าวันที่จากฟอร์ม (ถ้าไม่ได้เลือก ให้ใช้วันที่วันนี้เป็นค่าเริ่มต้น)
        $startDate = $request->input('start_date', Carbon::today()->toDateString());
        $endDate = $request->input('end_date', Carbon::today()->toDateString());

        // ดึงข้อมูลยอดขายจากตาราง sales ตามช่วงวันที่ที่เลือก
        $sales = Sale::whereDate('created_at', '>=', $startDate)
                    ->whereDate('created_at', '<=', $endDate)
                    ->with('customer')
                    ->get();

        // คำนวณยอดขายรวม และจำนวนบิลทั้งหมดในช่วงเวลานั้น
        $totalAmount = $sales->sum('total_amount');
        $totalInvoices = $sales->count();

        // ส่งข้อมูลทั้งหมดไปยังหน้า view (reports.index)
        return view('reports.index', compact('sales', 'totalAmount', 'totalInvoices', 'startDate', 'endDate'));
    }

    // แสดงสินค้าขายดี Top 5
    public function topProducts()
    {
        // ใช้ Query Builder ดึงข้อมูลจากตาราง sale_items และ products
        $topProducts = DB::table('sale_items')
            ->join('products', 'sale_items.product_id', '=', 'products.id')
            ->select('products.name', DB::raw('SUM(sale_items.quantity) as total_sold')) // รวมจำนวนที่ขายได้
            ->groupBy('products.name') // จัดกลุ่มตามชื่อสินค้า
            ->orderByDesc('total_sold') // เรียงจากสินค้าที่ขายเยอะสุด
            ->limit(5) // แสดงแค่ 5 อันดับแรก
            ->get();

        // ส่งข้อมูลไปแสดงที่หน้า view (reports.top_products)
        return view('reports.top_products', compact('topProducts'));
    }
}
