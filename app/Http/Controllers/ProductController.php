<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $category = $request->get('category');
        if ($category) {
            $products = Product::where('category', $category)->orderBy('id')->get();
        } else {
            $products = Product::orderBy('id')->get();
        }
        // ดึงหมวดหมู่ไม่ซ้ำ
        $categories = Product::select('category')->distinct()->pluck('category');
        // ดึงสินค้าใกล้หมด
        $lowStockProducts = Product::where('stock', '<', 5)->orderBy('stock', 'asc')->get();
        return view('products.index', compact('products', 'categories', 'category', 'lowStockProducts'));
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'description' => 'nullable|string|max:1000',
            'category' => 'required|string|max:255'
        ]);

        $data = $request->all();

        // ✅ generate SKU อัตโนมัติ (เช่น SKU-652Fxxxxxx)
        $data['sku'] = 'SKU-' . strtoupper(uniqid());

        // ✅ บันทึกไฟล์รูปถ้ามี
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('products', 'public');
            $data['image'] = $path;
        }

        Product::create($data);

        return redirect()->route('products.index')->with('success', 'เพิ่มสินค้าเรียบร้อยแล้ว!');
    }


        public function edit(Product $product)
        {
            return view('products.edit', compact('product'));
        }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'description' => 'nullable|string|max:1000',
            'category' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048'
        ]);

        $data = $request->only(['name', 'price', 'stock', 'description', 'category']);

        // ✅ ถ้ามีการอัปโหลดรูปใหม่
        if ($request->hasFile('image')) {
            // ลบรูปเก่าออกจาก storage
            if ($product->image && Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);
            }

            // บันทึกไฟล์รูปใหม่
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($data);

        return redirect()->route('products.index')
                        ->with('success', 'แก้ไขสินค้าเรียบร้อยแล้ว ✨');
    }

    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()->route('products.index')
                         ->with('success', 'ลบสินค้าเรียบร้อยแล้ว 🗑️');
    }

    public function lowStockNotifications()
    {
        // ดึงสินค้าที่เหลือสต็อก <= 5 (ปรับได้ตามต้องการ)
        $lowStockProducts = \App\Models\Product::where('stock', '<=', 5)->get();

        return response()->json($lowStockProducts);
    }

}
