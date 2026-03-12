<?php

namespace App\Http\Controllers;

use App\Category;
use App\Customer;
use App\Exports\ExportProductOut;
use App\Inventory;
use App\ProductOut;
use App\Traits\LogsActivity;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use PDF;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ProductOutController extends Controller
{
    use LogsActivity;
    public function __construct()
    {
        $this->middleware('role:manager,sales_associate,inventory_staff');
    }

    /**
     * Show the index page (passes inventories for selection)
     * 
     * 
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

        return view('product_out.index', compact('inventories','customers','invoice_data'));
    }

    public function create() {}

    /**
     * Store new outgoing product
     *
     * This method preserves the original sales behavior unchanged.
     * It also detects manual stock-outs (when 'manual' flag is present or customer_id missing)
     * and inserts into 'stock_out' table instead (leaving product_out untouched).
     */
    public function store(Request $request)
{
    /*
    |--------------------------------------------------------------------------
    | MANUAL STOCK OUT (Damage / Transfer)
    |--------------------------------------------------------------------------
    */
    if ($request->mode === 'manual') {

        $request->validate([
            'product_id'  => 'required|exists:inventory,id',
            'supplier_id' => 'nullable|exists:suppliers,id',
            'quantity'    => 'required|integer|min:1',
            'reason'      => 'required|in:Damage,transfer',
            'date'        => 'required|date',
            'to_branch'   => 'nullable|string|max:255',
            'notes'       => 'nullable|string',
        ]);

        DB::beginTransaction();
        try {

            // 1️⃣ Insert stock_out header (NO timestamps)
            $stockOutId = DB::table('stock_out')->insertGetId([
                'supplier_id' => $request->supplier_id,
                'reason'      => $request->reason,
                'to_branch'   => $request->reason === 'transfer' ? $request->to_branch : null,
                'date'        => $request->date,
                'processed_by'=> auth()->id(),
                'notes'       => $request->notes,
                'archived'    => 0,
            ]);

            // 2️⃣ Insert stock_out_details
            DB::table('stock_out_details')->insert([
                'stock_out_id' => $stockOutId,
                'product_id'   => $request->product_id,
                'quantity'     => $request->quantity,
            ]);

            // 3️⃣ Deduct inventory
            Inventory::where('id', $request->product_id)
                ->decrement('quantity', $request->quantity);

            DB::commit();

            $this->logActivity('created', 'Stock Out', $stockOutId, 'Manual stock out: ' . $request->reason . ' - Product #' . $request->product_id);

            return response()->json([
                'success' => true,
                'message' => 'Manual stock out saved successfully'
            ]);

        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 422);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | SALES CHECKOUT (EXISTING BEHAVIOR)
    |--------------------------------------------------------------------------
    */

    $request->validate([
        'customer_id'  => 'required|exists:customers,id',
        'payment_type' => 'required|string|max:50',
        'amount_paid'  => 'required|numeric|min:0',
        'date'         => 'required|date',
        'items'        => 'required|json',
    ]);

    $items = json_decode($request->items, true);

    if (!is_array($items) || empty($items)) {
        return response()->json([
            'success' => false,
            'message' => 'Cart items are invalid'
        ], 422);
    }

    $taxRate = env('VAT_RATE', 0.12);
    $gross = 0;

    DB::beginTransaction();
    try {

        // 1️⃣ Check stock and compute total
        foreach ($items as $item) {
            $inventory = Inventory::lockForUpdate()->findOrFail($item['id']);

            if ($inventory->quantity < $item['qty']) {
                throw new \Exception("Insufficient stock for {$inventory->name}");
            }

            $gross += $inventory->selling_price * $item['qty'];
        }

        $gross = round($gross, 2);
        $net   = round($gross / (1 + $taxRate), 2);
        $tax   = round($gross - $net, 2);

        if ($request->amount_paid < $gross) {
            throw new \Exception('Insufficient payment');
        }

        // 2️⃣ Create sale header
        $productOut = ProductOut::create([
            'customer_id'  => $request->customer_id,
            'date'         => $request->date,
            'payment_type' => $request->payment_type,
            'amount_paid'  => $request->amount_paid,
            'tax'          => $tax,
            'total'        => $gross,
            'change'       => $request->amount_paid - $gross,
            'processed_by' => auth()->user()->name . ' - ' . auth()->user()->email,
            'archived'     => false,
        ]);

        // 3️⃣ Insert sale details + deduct stock
        foreach ($items as $item) {
            $inventory = Inventory::findOrFail($item['id']);

            DB::table('product_out_details')->insert([
                'product_out_id' => $productOut->id,
                'product_id'     => $inventory->id,
                'quantity'       => $item['qty'],
                'price'          => $inventory->selling_price,
            ]);

            $inventory->decrement('quantity', $item['qty']);
        }

        DB::commit();

        $this->logActivity('created', 'Product Out', $productOut->id, 'Sales checkout - Customer #' . $request->customer_id . ', Total: ' . $gross);

        return response()->json([
            'success' => true,
            'message' => 'Checkout successful'
        ]);

    } catch (\Throwable $e) {
        DB::rollBack();
        return response()->json([
            'success' => false,
            'message' => $e->getMessage()
        ], 422);
    }
}


    public function panel(Request $request)
{
    $q = $request->get('q');

    $inventories = Inventory::when($q, function ($query, $q) {
            $query->where('name', 'like', "%{$q}%");
        })
        ->orderBy('name', 'ASC')
        ->orderBy('id', 'ASC') // FIFO: older stock first
        ->get()
        ->groupBy('name')
        ->flatMap(function ($group) {
            $unlocked = false;

            return $group->map(function ($item) use (&$unlocked) {
                if (!$unlocked && $item->quantity > 0) {
                    $item->is_available = true;   // ✅ only first stock row
                    $unlocked = true;
                } else {
                    $item->is_available = false;  // 🔒 locked by FIFO
                }
                return $item;
            });
        });

    // manual pagination (since we transformed the collection)
    $perPage = 12;
    $page = request()->get('page', 1);
    $paged = $inventories->slice(($page - 1) * $perPage, $perPage)->values();

    $inventories = new \Illuminate\Pagination\LengthAwarePaginator(
        $paged,
        $inventories->count(),
        $perPage,
        $page,
        ['path' => request()->url(), 'query' => request()->query()]
    );

    $customers = Customer::orderBy('name', 'ASC')->get();

    return view('product_out.panel', compact('inventories', 'customers'));
}


    public function show($id)
{
    $sale = ProductOut::with(['customer', 'details.inventory'])->findOrFail($id);

    return response()->json($sale);
}


    public function edit($id)
    {
        $product_out = ProductOut::findOrFail($id);
        return $product_out;
    }

    public function update(Request $request, $id)
    {
        // keep your update logic unchanged — copied from original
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

        $this->logActivity('updated', 'Product Out', $product_out->id, 'Updated product out #' . $product_out->id);

        return response()->json([
            'success' => true,
            'message' => 'Product Out Updated Successfully'
        ]);
    }

    public function destroy($id)
    {
        $product_out = ProductOut::findOrFail($id);
        $product_out->update(['archived' => true]);

        $this->logActivity('archived', 'Product Out', $product_out->id, 'Archived product out #' . $product_out->id);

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

    /**
     * API: Manual stock-outs (active)
     * Returns server-side DataTables JSON expected by your Blade
     */
    public function apiManualStockOuts()
{
    $query = DB::table('stock_out as s')
        ->leftJoin('stock_out_details as sd', 's.id', '=', 'sd.stock_out_id')
        ->leftJoin('inventory as i', 'sd.product_id', '=', 'i.id')
        ->leftJoin('suppliers as sp', 's.supplier_id', '=', 'sp.id')
        ->leftJoin('users as u', 's.processed_by', '=', 'u.id')
        ->where('s.archived', false)
        ->select(
            's.id',
            DB::raw("COALESCE(i.name, '—') as product_name"),
            DB::raw("COALESCE(sp.name, '—') as supplier_name"),
            's.reason',
            's.to_branch',
            'sd.quantity as qty',
            DB::raw("CONCAT(u.role, ' - ', u.email) as processed_by"),
            's.notes',
            's.date'
        );

    return DataTables::of($query)->make(true);
}




    /**
     * API: Manual stock-outs (archived)
     */


    /**
 * Export all Product Outs (Sales) + Manual Stock Outs into one landscape PDF.
 */
    public function exportProductOutAll()
{
    // =======================
    // SALES (Stock Out)
    // =======================
   $sales = DB::table('product_out as po')
    ->leftJoin('customers as c', 'po.customer_id', '=', 'c.id')
    ->leftJoin('product_out_details as pod', 'po.id', '=', 'pod.product_out_id')
    ->leftJoin('inventory as i', 'pod.product_id', '=', 'i.id') // ✅ FIX
    ->select(
        'po.id as sale_id',
        'po.date',
        'po.tax',
        'po.total',
        'po.amount_paid',
        'po.change',
        'po.processed_by',
        'c.name as customer_name',  
        'i.name as product_name', // ✅ FIX
        'pod.quantity',
        'pod.price'
    )
    ->where('po.archived', 0)
    ->orderBy('po.id')
    ->get()
    ->groupBy('sale_id');


    // =======================
    // MANUAL STOCK OUT
    // =======================
    $manualStockOuts = DB::table('stock_out as so')
    ->leftJoin('stock_out_details as sod', 'so.id', '=', 'sod.stock_out_id')
    ->leftJoin('products as p', 'sod.product_id', '=', 'p.id')
    ->leftJoin('suppliers as sp', 'so.supplier_id', '=', 'sp.id')
    ->leftJoin('users as u', 'so.processed_by', '=', 'u.id')
    ->select(
        'so.id',
        'so.reason',
        'so.to_branch',
        'so.date',
        'so.notes',
        'p.name as product_name',
        'sp.name as supplier_name',
        'sod.quantity',
        DB::raw("CONCAT(u.name,' - ',u.email) as processed_by")
    )
    ->where('so.archived', 0)
    ->orderBy('so.id')
    ->get();


    $company = [
        'name' => 'Laptop Factory',
        'logo' => public_path('assets/img/Ryoshka Logo.jfif'),
    ];

    $generatedAt = now()->toDateTimeString();
    $preparedBy = auth()->user()
        ? auth()->user()->name . ' - ' . auth()->user()->email
        : '';

    $pdf = PDF::loadView(
        'product_out.productOutAllPDF',
        compact('sales', 'manualStockOuts', 'company', 'generatedAt', 'preparedBy')
    )->setPaper('a4', 'landscape');

    return $pdf->download('stock_report_' . now()->format('Ymd_His') . '.pdf');
}




    public function exportProductOut($id)
    {
        $product_out = ProductOut::with('customer')->findOrFail($id);

        $inventories = Inventory::whereIn('id', [$product_out->product_id])->get()->keyBy('id');

        $pdf = PDF::loadView('product_out.productOutPDF', compact('product_out','inventories'));
        return $pdf->download($product_out->id.'_product_out.pdf');
    }

    public function exportExcel()
    {
        return (new ExportProductOut)->download('product_out.xlsx');
    }


}
