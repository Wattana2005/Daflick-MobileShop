<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sale;
use App\Models\Product;
use App\Models\Customer;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();
        // ยอดขายวันนี้
        $salesToday = Sale::whereDate('created_at', $today)->sum('total_amount');
        // จำนวนสินค้า
        $productCount = Product::count();
        // จำนวนลูกค้า
        $customerCount = Customer::count();
        return view('dashboard', compact('salesToday', 'productCount', 'customerCount'));
    }
}
