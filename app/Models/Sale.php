<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    // ระบุคอลัมน์ที่สามารถบันทึกข้อมูลได้ 
    protected $fillable = [
        'invoice_no',       // รหัสใบเสร็จ 
        'customer_id',      // รหัสลูกค้า 
        'payment_method',   // วิธีการชำระเงิน 
        'total_amount',     // ยอดรวมสุทธิสุดท้ายที่ลูกค้าจ่าย
        'points_earned',    // จำนวนแต้มสะสมที่ได้จากการซื้อ
    ];

    // ความสัมพันธ์แบบหนึ่งต่อหลาย (One-to-Many) กับ SaleItem
    // คือใบเสร็จหนึ่งใบมีสินค้าหลายรายการ
    public function items()
    {
        return $this->hasMany(\App\Models\SaleItem::class);
    }

    // ความสัมพันธ์แบบหลายต่อหนึ่ง (Many-to-One) กับ Customer
    // คือใบเสร็จหนึ่งใบจะมีลูกค้าคนเดียว
    public function customer()
    {
        return $this->belongsTo(\App\Models\Customer::class);
    }
}
