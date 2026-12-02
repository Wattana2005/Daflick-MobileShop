<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SaleItem extends Model
{
    // ฟิลด์ที่สามารถบันทึกข้อมูลลงฐานข้อมูลได้
    protected $fillable = [
        'sale_id',      // รหัสการขาย (ใบเสร็จหลัก) — เชื่อมกับตาราง sales
        'product_id',   // รหัสสินค้า — เชื่อมกับตาราง products
        'quantity',     // จำนวนสินค้าที่ขายในบิลนี้
        'unit_price',   // ราคาต่อหน่วยของสินค้า
        'line_total'    // ยอดรวมต่อแถว 
    ];

    // ความสัมพันธ์กับตาราง Sale (การขายหลัก)
    // รายการสินค้าแต่ละรายการจะสังกัดการขายหนึ่งครั้ง
    public function sale()
    {
        return $this->belongsTo(Sale::class);
    }

    // ความสัมพันธ์กับตาราง Product (สินค้า)
    // รายการสินค้าแต่ละรายการจะอ้างถึงสินค้าเพียงตัวเดียว
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
