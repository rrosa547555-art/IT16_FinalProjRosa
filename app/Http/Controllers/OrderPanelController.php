<?php

namespace App\Http\Controllers;

use App\Inventory;
use App\Customer;
use Illuminate\Http\Request;

class OrderPanelController extends Controller
{
    public function __construct()
    {
        $this->middleware('role:sales_associate');
    }

    // show the order panel (restaurant-style)
    public function panel(Request $request)
    {
        $q = $request->get('q');
        $inventories = Inventory::when($q, function($query, $q) {
            $query->where('name', 'like', "%{$q}%");
        })->orderBy('name')->paginate(24);

        $customers = Customer::orderBy('name')->get();

        return view('product_out.panel', compact('inventories','customers'));
    }

    // optional: redirect to product_out index or show a dedicated list view
    public function list()
    {
        return redirect()->route('product_out.index'); // or return view('orders.list');
    }
}
