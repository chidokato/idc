<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;

class CustomerController extends Controller
{
    public function index()
    {
        $items = Customer::orderBy('id', 'desc')->paginate(25);
        return view('admin.customers.index', compact('items'));
    }

    public function destroy(Customer $customer)
    {
        $customer->delete();
        return redirect()->route('admin.customers.index')->with('success', 'Đã xóa khách hàng!');
    }
}
