<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $query = Customer::query();
        if ($request->filled('level')) {
            $query->where('member_level', $request->level);
        }
        $customers = $query->get();
        return view('customers.index', compact('customers'));
    }


    public function create()
    {
        return view('customers.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string',
            'member_level' => 'nullable|string|max:50',
        ]);

        Customer::create($request->all());

        return redirect()->route('customers.index')->with('success', 'เพิ่มลูกค้าเรียบร้อยแล้ว ✅');
    }

    public function edit(Customer $customer)
    {
        return view('customers.edit', compact('customer'));
    }

    public function update(Request $request, Customer $customer)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string',
            'member_level' => 'nullable|string|max:50',
        ]);

        $customer->update($request->all());

        return redirect()->route('customers.index')->with('success', 'แก้ไขข้อมูลลูกค้าเรียบร้อยแล้ว ✨');
    }

    public function destroy(Customer $customer)
    {
        $customer->delete();

        return redirect()->route('customers.index')->with('success', 'ลบลูกค้าเรียบร้อยแล้ว 🗑️');
    }

    public function show($id)
    {
        $customer = \App\Models\Customer::with(['sales.items.product'])->findOrFail($id);
        return view('customers.show', compact('customer'));
    }

}
