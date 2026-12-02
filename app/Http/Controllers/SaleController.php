<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Product;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Facades\Storage;

class SaleController extends Controller
{
    // ฟังก์ชัน index() ใช้ดึงข้อมูลรายการขายทั้งหมด
    public function index(Request $request)
    {
        // ดึงข้อมูลการขายพร้อมลูกค้าและสินค้าที่ขาย
        $query = \App\Models\Sale::with(['customer', 'items.product']);

        // กรองตามวิธีชำระเงิน (เช่น เงินสด, โอน, บัตร)
        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->payment_method);
        }

        // กรองตามวันที่ขาย
        if ($request->filled('date')) {
            $query->whereDate('created_at', $request->date);
        }

        // ดึงข้อมูลล่าสุดก่อน
        $sales = $query->latest()->get();

        // สรุปยอดรวม ยอดขายทั้งหมด และจำนวนสินค้าที่ขายได้
        $totalSales   = $sales->sum('total_amount');
        $salesCount   = $sales->count();
        $totalItemsSold = $sales->flatMap(fn($s) => $s->items)->sum('quantity');

        // ส่งข้อมูลไปหน้า sales.index
        return view('sales.index', compact('sales', 'totalSales', 'salesCount', 'totalItemsSold'));
    }


    // ฟังก์ชัน create() ใช้แสดงฟอร์มเพิ่มการขายใหม่
    public function create()
    {
        $products = Product::all(); // ดึงสินค้าทั้งหมด
        $customers = \App\Models\Customer::select('id', 'name', 'points')->get(); // ดึงลูกค้าและแต้มสะสม
        return view('sales.create', compact('products', 'customers'));
    }


    // ฟังก์ชัน store() ใช้บันทึกข้อมูลการขาย
    public function store(Request $request)
    {
        // ใช้ Transaction เพื่อความปลอดภัย ถ้ามี error จะ rollback อัตโนมัติ
        DB::transaction(function () use ($request) {
            $total = 0;

            // คำนวณยอดรวมทั้งหมดจากสินค้าที่เลือก
            foreach ($request->products as $item) {
                $product = Product::findOrFail($item['id']);
                $total += $product->price * $item['quantity'];
            }

            // บันทึกข้อมูลบิลขายลงตาราง sales
            $sale = \App\Models\Sale::create([
                'invoice_no' => 'INV-' . strtoupper(Str::random(6)), // สร้างเลขบิลแบบสุ่ม
                'total_amount' => $total,                            // ยอดรวม
                'payment_method' => $request->payment_method,        // วิธีชำระเงิน
                'customer_id' => $request->customer_id,              // รหัสลูกค้า
            ]);

            // บันทึกสินค้าแต่ละรายการในบิล และตัดสต็อกทันที
            foreach ($request->products as $item) {
                $product = Product::findOrFail($item['id']);
                \App\Models\SaleItem::create([
                    'sale_id' => $sale->id,
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'unit_price' => $product->price,
                    'line_total' => $product->price * $item['quantity'],
                ]);

                // ลดจำนวนสินค้าในสต็อก
                $product->decrement('stock', $item['quantity']);
            }

            // คำนวณและเพิ่มแต้มสะสมให้ลูกค้า (1 แต้ม ต่อ 100 บาท)
            if ($request->customer_id) {
                $customer = \App\Models\Customer::find($request->customer_id);
                if ($customer) {
                    $earnedPoints = floor($total / 100);
                    $customer->points += $earnedPoints;
                    $customer->save();
                }
            }
        });

        // กลับไปหน้า index พร้อมข้อความแจ้งเตือน
        return redirect()->route('sales.index')->with('success', 'บันทึกการขายและสะสมแต้มเรียบร้อยแล้ว ✅');
    }


    // ฟังก์ชัน show() ใช้ดูรายละเอียดบิลแต่ละใบ
    public function show(\App\Models\Sale $sale)
    {
        $sale->load(['items.product', 'customer']);
        return view('sales.show', compact('sale'));
    }

    // ฟังก์ชัน downloadInvoice() ใช้สร้างไฟล์ PDF ของบิล
    public function downloadInvoice($id)
    {
        $sale = \App\Models\Sale::with(['items.product', 'customer'])->findOrFail($id);

        // ถ้าเป็นการชำระแบบโอน จะแสดง QR PromptPay
        $qrImage = null;
        if ($sale->payment_method === 'transfer') {
            $qrUrl = "https://promptpay.io/0123456789012/{$sale->total_amount}";
            $qrImage = $qrUrl;
        }

        // ใช้ library DomPDF แปลง view → PDF
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('sales.invoice-pdf', compact('sale', 'qrImage'));
        return $pdf->download("invoice-{$sale->invoice_no}.pdf");
    }


    // ฟังก์ชัน destroy() ลบการขาย + คืนสินค้าเข้าสต็อก
    public function destroy($id)
    {
        $sale = \App\Models\Sale::with('items.product')->findOrFail($id);

        // คืนสินค้าเข้าสต็อก
        foreach ($sale->items as $item) {
            $product = $item->product;
            if ($product) {
                $product->increment('stock', $item->quantity);
            }
        }

        // ลบ SaleItem ก่อน
        \App\Models\SaleItem::where('sale_id', $sale->id)->delete();

        // ลบ Sale หลัก
        $sale->delete();

        return redirect()->route('sales.index')->with('success', 'ลบการขายเรียบร้อยแล้ว และคืนสต็อกสินค้าแล้ว ✅');
    }
}

