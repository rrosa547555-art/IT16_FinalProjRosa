<?php

namespace App\Http\Controllers;

use App\Customer;
use App\Exports\ExportProductOut;
use App\Inventory;
use App\ProductOut;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use PDF;
use Illuminate\Support\Facades\Schema;

class MoneyController extends Controller
{
    public function __construct()
    {
        $this->middleware('role:manager,sales_associate,inventory_staff');
    }


    public function show($id)
{
    $sale = ProductOut::with([
        'customer',
        'details.inventory'
    ])->findOrFail($id);

    return response()->json($sale);
}

    /**
     * Show the index page (passes inventories for selection)
     */
    public function index()
    {
        $inventories = Inventory::with('supplier', 'category')
            ->orderBy('name','ASC')
            ->get();

        $customers = Customer::orderBy('name','ASC')
            ->get()
            ->pluck('name','id');

        $invoice_data = ProductOut::all();

        return view('money.index', compact('inventories','customers','invoice_data'));
    }

    /**
     * Optional: dedicated sales view (if you moved it)
     */
    public function sales()
    {
        $inventories = Inventory::with('supplier')->orderBy('name','ASC')->get();
        $customers = Customer::orderBy('name','ASC')->get()->pluck('name','id');

        return view('money.index', compact('inventories', 'customers'));
    }

    public function create() {}

    /**
     * Store new outgoing product (SALES only)
     */
    public function store(Request $request)
    {
        // Basic validation for product, quantity, date and optional supplier
        $this->validate($request, [
            'product_id'  => 'required|exists:inventory,id',
            'quantity'    => 'required|numeric|min:1',
            'date'        => 'required|date',
            'supplier_id' => 'nullable|exists:suppliers,id',
        ]);

        // Load inventory row
        $inventory = Inventory::findOrFail($request->product_id);

        $qtyRequested = (int) $request->quantity;
        if ($inventory->quantity < $qtyRequested) {
            return response()->json([
                'success' => false,
                'message' => 'Insufficient product quantity. Available: ' . $inventory->quantity
            ], 422);
        }

        // Decrement inventory (sales reduces stock)
        $inventory->quantity -= $qtyRequested;
        if ($inventory->quantity < 0) $inventory->quantity = 0;
        $inventory->save();

        // -------------------- SALES PATH --------------------
        $taxRate = env('VAT_RATE', 0.12);

        // Sales-specific validation
        $this->validate($request, [
           'customer_id'    => 'required|exists:customers,id',
           'amount_paid'    => 'required|numeric|min:0',
           'payment_type'   => 'required|string|max:50',
        ]);

        // Authoritative price (inventory) - treated as TAX-INCLUSIVE (gross)
        $price = (float) $inventory->price;

        // gross subtotal (what customer actually pays)
        $grossSubtotal = round($price * $qtyRequested, 2);

        // extract net (excl. VAT) and tax from gross
        $netSubtotal = round($grossSubtotal / (1 + $taxRate), 2);
        $tax = round($grossSubtotal - $netSubtotal, 2);

        // total to charge (same as gross)
        $total = $grossSubtotal;

        // Payment input (required)
        $paymentInput = (float) $request->amount_paid;

        // Server-side enforcement: payment must be non-negative and at least the total (gross)
        if ($paymentInput < $total) {
            return response()->json([
                'success' => false,
                'message' => 'Payment amount must be at least the total: ' . number_format($total, 2)
            ], 422);
        }

        $payment = $paymentInput;
        $change = $payment - $total;

        // Prepare data to insert into product_out
        $data = $request->only(['product_id','customer_id','quantity','date','supplier_id']);
        $data['archived'] = false;

        // if supplier_id not provided, default to inventory supplier
        if (empty($data['supplier_id']) && isset($inventory->supplier_id)) {
            $data['supplier_id'] = $inventory->supplier_id;
        }

        // Save tax always
        $data['tax'] = $tax;

        // Save price/total only if columns exist to avoid DB errors
        $table = (new ProductOut)->getTable();
        if (Schema::hasColumn($table, 'price')) {
            $data['price'] = $price;
        }
        if (Schema::hasColumn($table, 'total')) {
            $data['total'] = $total;
        }

        // amount_paid or payment
        if (Schema::hasColumn($table, 'amount_paid')) {
            $data['amount_paid'] = $payment;
        } elseif (Schema::hasColumn($table, 'payment')) {
            $data['payment'] = $payment;
        }

        if (Schema::hasColumn($table, 'change')) {
            $data['change'] = $change;
        }

        if (Schema::hasColumn($table, 'payment_type')) {
            $data['payment_type'] = $request->payment_type;
        }

        // Create record (sales)
        $po = ProductOut::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Product Out Created Successfully',
            'data' => [
                'product_out_id' => $po->id,
                'price' => number_format($price, 2),
                'quantity' => $qtyRequested,
                'subtotal' => number_format($netSubtotal, 2),
                'tax' => number_format($tax, 2),
                'total' => number_format($total, 2),
                'amount_paid' => number_format($payment,2),
                'payment_type' => $request->payment_type,
                'change' => number_format($change,2),
                'supplier_id' => $data['supplier_id'] ?? null,
            ]
        ]);
    }

    public function panel(Request $request)
    {
        $q = $request->get('q');

        $inventories = Inventory::when($q, function($query, $q) {
                $query->where('name', 'like', "%{$q}%");
            })
            ->orderBy('name', 'ASC')
            ->paginate(24);

        $customers = Customer::orderBy('name','ASC')->get();

        return view('product_out.panel', compact('inventories','customers'));
    }

    public function edit($id)
    {
        $product_out = ProductOut::findOrFail($id);
        return $product_out;
    }

    public function update(Request $request, $id)
    {
        $taxRate = env('VAT_RATE', 0.12);

        $this->validate($request, [
            'product_id'     => 'required|exists:inventory,id',
            'customer_id'    => 'required|exists:customers,id',
            'quantity'       => 'required|numeric|min:1',
            'date'           => 'required|date',
            'amount_paid'    => 'required|numeric|min:0',
            'payment_type'   => 'required|string|max:50',
            'supplier_id'    => 'nullable|exists:suppliers,id',
        ]);

        $product_out = ProductOut::findOrFail($id);

        $data = $request->only(['product_id', 'customer_id', 'date', 'supplier_id']);

        $table = $product_out->getTable();

        $qty = (int)$request->quantity;

        $inventory = Inventory::find($request->product_id ?? $product_out->product_id);

        if ($inventory) {
            $price = (float) $inventory->price;
            $grossSubtotal = round($price * $qty, 2);
            $netSubtotal = round($grossSubtotal / (1 + $taxRate), 2);
            $tax = round($grossSubtotal - $netSubtotal, 2);
            $total = $grossSubtotal;

            $data['tax'] = $tax;

            if (Schema::hasColumn($table, 'price')) {
                $data['price'] = $price;
            }
            if (Schema::hasColumn($table, 'total')) {
                $data['total'] = $total;
            }
            if (Schema::hasColumn($table, 'quantity')) {
                $data['quantity'] = $qty;
            }
        }

        $paymentInput = (float) $request->amount_paid;

        if (isset($total) && $paymentInput < $total) {
            return response()->json([
                'success' => false,
                'message' => 'Payment amount must be at least the total: ' . number_format($total, 2)
            ], 422);
        }

        if (Schema::hasColumn($table, 'amount_paid')) {
            $data['amount_paid'] = $paymentInput;
        } elseif (Schema::hasColumn($table, 'payment')) {
            $data['payment'] = $paymentInput;
        }

        if (Schema::hasColumn($table, 'change')) {
            $data['change'] = isset($total) ? ($paymentInput - $total) : null;
        }

        if (Schema::hasColumn($table, 'payment_type')) {
            $data['payment_type'] = $request->payment_type;
        }

        $product_out->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Product Out Updated Successfully'
        ]);
    }

    public function destroy($id)
    {
        $product_out = ProductOut::findOrFail($id);
        $product_out->update(['archived' => true]);

        return response()->json([
            'success' => true,
            'message' => 'Product Out Archived'
        ]);
    }

    /**
     * DataTables: Active Product Outs (Sales)
     */
     public function apiProductsOut()
{
    $query = DB::table('product_out as po')
        ->leftJoin('product_out_details as pod', 'po.id', '=', 'pod.product_out_id')
        ->leftJoin('inventory as i', 'pod.product_id', '=', 'i.id')
        ->leftJoin('suppliers as s', 'i.supplier_id', '=', 's.id')
        ->leftJoin('customers as c', 'po.customer_id', '=', 'c.id')
        ->where('po.archived', false)
        ->groupBy(
            'po.id',
            'po.date',
            'po.payment_type',
            'po.amount_paid',
            'po.tax',
            'po.total',
            'po.change',
            'po.processed_by',
            'c.name'
        )
        ->select([
    'po.id',
    DB::raw("COUNT(pod.id) as items_count"),
    DB::raw("GROUP_CONCAT(DISTINCT s.name SEPARATOR ', ') as supplier_name"),
    DB::raw("COALESCE(c.name, '—') as customer_name"),
    'po.tax',
    'po.total',
    'po.amount_paid',
    'po.change',
    'po.payment_type',
    'po.date',
    'po.processed_by',
    DB::raw("
        CONCAT(
            '<button class=\"btn btn-sm btn-primary\" onclick=\"viewSale(', po.id, ')\">View</button>'
        ) as action
    "),

    // ✅ PRICE FROM product_out_details
    DB::raw("
        ROUND(
            SUM(pod.price * pod.quantity) / NULLIF(SUM(pod.quantity), 0),
            2
        ) as price
    "),

    DB::raw("SUM(pod.quantity) as quantity"),
])
->groupBy(
    'po.id',
    'po.date',
    'po.payment_type',
    'po.amount_paid',
    'po.tax',
    'po.total',
    'po.change',
    'po.processed_by',
    'c.name'
);

        

    return DataTables::of($query)
        ->editColumn('tax', fn($r) => number_format($r->tax, 2))
        ->editColumn('total', fn($r) => number_format($r->total, 2))
        ->editColumn('amount_paid', fn($r) => number_format($r->amount_paid, 2))
        ->make(true);
}



    /**
     * DataTables: Archived Product Outs (Sales)
     */
    public function apiArchivedProductsOut()
    {
        $productOuts = ProductOut::with('customer')->where('archived', true)->get();

        $inventoryIds = $productOuts->pluck('product_id')->unique()->filter()->values()->All();
        $inventories = Inventory::with('supplier')->whereIn('id', $inventoryIds)->get()->keyBy('id');

        return Datatables::of($productOuts)
            ->addColumn('products_name', function ($productOut) use ($inventories) {
                $inv = $inventories->get($productOut->product_id);
                return $inv ? $inv->name : ($productOut->product->name ?? '—');
            })
            ->addColumn('supplier_name', function ($productOut) use ($inventories) {
                $inv = $inventories->get($productOut->product_id);
                if ($inv && isset($inv->supplier) && $inv->supplier) {
                    return $inv->supplier->name;
                }
                return $productOut->supplier ? $productOut->supplier->name : '—';
            })
            ->addColumn('customer_name', function ($productOut) {
                return $productOut->customer ? $productOut->customer->name : '—';
            })
            ->addColumn('price', function ($productOut) use ($inventories) {
                if (isset($productOut->price) && $productOut->price !== null) {
                    return number_format($productOut->price, 2);
                }
                $inv = $inventories->get($productOut->product_id);
                return $inv ? number_format($inv->price, 2) : '0.00';
            })
            ->addColumn('tax', function ($productOut) {
                return isset($productOut->tax) ? number_format($productOut->tax, 2) : '0.00';
            })
            ->addColumn('total', function ($productOut) use ($inventories) {
                if (isset($productOut->total) && $productOut->total !== null) {
                    return number_format($productOut->total, 2);
                }
                $inv = $inventories->get($productOut->product_id);
                $qty = $productOut->quantity ?? 0;
                if ($inv) {
                    $gross = $inv->price * $qty;
                    return number_format($gross, 2);
                }
                return '0.00';
            })
            ->addColumn('amount_paid', function ($productOut) {
                if (isset($productOut->amount_paid) && $productOut->amount_paid !== null) {
                    return number_format($productOut->amount_paid, 2);
                }
                if (isset($productOut->payment) && $productOut->payment !== null) {
                    return number_format($productOut->payment, 2);
                }
                return null;
            })
            ->addColumn('payment_type', function ($productOut) {
                return $productOut->payment_type ?? '—';
            })
            ->addColumn('reason', function ($productOut) {
                return $productOut->reason ? ucwords($productOut->reason) : '—';
            })
            ->make(true);
    }

    public function unarchive($id)
    {
        $product_out = ProductOut::findOrFail($id);
        $product_out->update(['archived' => false]);

        return response()->json([
            'success' => true,
            'message' => 'Product Out Unarchived'
        ]);
    }

    public function exportProductOutAll()
{
    // load product outs (sales) with customer
    $product_out = ProductOut::with('customer')->orderByDesc('id')->get();

    // collect inventory rows referenced by those product_out items
    $inventoryIds = $product_out->pluck('product_id')->unique()->filter()->values()->all();
    $inventories = Inventory::whereIn('id', $inventoryIds)->get()->keyBy('id');

    // company info
    $company = [
        'name' => 'Laptop Factory',
        'address' => '', // optional
        'logo' => public_path('assets/img/Ryoshka Logo.png'), // change if needed
    ];

    $data = [
        'product_out' => $product_out,
        'inventories' => $inventories,
        'company'     => $company,
        'generatedAt' => now()->toDateTimeString(),
        'preparedBy'  => auth()->user()->name ?? '',
    ];

    // view path: resources/views/money/moneyALLPDF.blade.php
    $pdf = PDF::loadView('money.moneyALLPDF', $data)
              ->setPaper('a4', 'portrait');

    $filename = 'sales_' . now()->format('Ymd_His') . '.pdf';
    return $pdf->download($filename);
}

}