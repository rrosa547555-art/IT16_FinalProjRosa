<?php

namespace App\Http\Controllers;

use App\Exports\ExportProductIn;
use App\Product;
use App\ProductIn;
use App\ProductInDetail;
use App\Supplier;
use App\Inventory;
use App\User;
use App\Traits\LogsActivity;
use PDF;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Exception;
use Carbon\Carbon;

class ProductInController extends Controller
{
    use LogsActivity;
    public function __construct()
    {
        $this->middleware('role:inventory_staff');
    }

    public function index()
    {
        $products = Inventory::orderBy('name','ASC')->get()->pluck('name','id');
        $inventoryMeta = Inventory::orderBy('name','ASC')->get()->pluck('quantity','id');
        $suppliers = Supplier::orderBy('name','ASC')->get()->pluck('name','id');
        $invoice_data = ProductIn::all();
        return view('product_in.index', compact('products','suppliers','invoice_data','inventoryMeta'));
    }

    public function create()
{
    $inventories = Inventory::with('supplier')
        ->orderBy('name','ASC')
        ->get();

    // 🔹 group by product name
    $grouped = $inventories->groupBy('name');

    $inventoryUI = [];

    foreach ($grouped as $name => $rows) {
        $hasEnoughStock = $rows->contains(fn ($r) => $r->quantity >= 5);

        foreach ($rows as $row) {
            $inventoryUI[$row->id] = [
                'name'     => $row->name,
                'supplier' => $row->supplier ? $row->supplier->name : '-',
                'price'    => $row->price,
                'quantity' => $row->quantity,
                'blocked'  => $hasEnoughStock, // 🔥 key change
            ];
        }
    }

    $suppliers = Supplier::orderBy('name','ASC')->pluck('name','id');

    return view('product_in.create', compact('inventoryUI', 'suppliers'));
}




    /**
     * Generic clone helper for inventory rows.
     */
    protected function cloneInventoryFromTemplate($template, array $overrides = [])
{
    $blacklist = [
        'id',
        'quantity',
        'supplier_id', // ✅ ADD THIS
        'price',       // ✅ ADD THIS
        'selling_price'
    ];

    $columns = Schema::getColumnListing('inventory');
    $cloneData = [];

    foreach ($columns as $col) {
        if (in_array($col, $blacklist)) continue;

        $cloneData[$col] = $template->{$col};
    }

    // ✅ FORCE correct values
    $cloneData['supplier_id'] = $overrides['supplier_id'];
    $cloneData['price']       = $overrides['price'];
    $cloneData['quantity']    = $overrides['quantity'] ?? 0;
    $cloneData['selling_price'] = round($cloneData['price'] * 1.17, 2);

    return Inventory::create($cloneData);
}



    /**
     * Is the inventory row a "template" (placeholder created when product added)?
     * We treat it as template if supplier_id is empty OR price == 0.
     */
    protected function isTemplateRow($row)
    {
        return empty($row->supplier_id) || (float)$row->price == 0.0;
    }

    /**
     * Store bulk product-in entries.
     */
    public function store(Request $request)
{
    $rules = [
        'date' => 'required|date',
        'products' => 'required|array|min:1',
        'products.*.product_id' => 'required|exists:inventory,id',
        'products.*.supplier_id' => 'required|exists:suppliers,id',
        'products.*.quantity' => 'required|numeric|min:1',
        'products.*.price' => 'required|numeric|min:0',
    ];

    $validator = Validator::make($request->all(), $rules);
    if ($validator->fails()) {
        return response()->json(['errors' => $validator->errors()], 422);
    }

    try {
        DB::transaction(function () use ($request) {

            /** ---------------------------------
             * 1. CREATE PRODUCT IN HEADER
             * --------------------------------- */
            $productIn = ProductIn::create([
                'supplier_id'  => $request->products[0]['supplier_id'],
                'date'         => $request->date,
                'processed_by' => auth()->id(),
                'archived'     => false
            ]);

            /** ---------------------------------
             * 2. LOOP PRODUCTS
             * --------------------------------- */
            foreach ($request->products as $item) {

                $quantity = (int) str_replace(',', '', $item['quantity']);
                $price    = round((float) str_replace(',', '', $item['price']), 2);
                $threshold = 5;

                /** ---------------------------------
                 * 3. GET TEMPLATE ROW
                 * --------------------------------- */
                $template = Inventory::findOrFail($item['product_id']);

                /** ---------------------------------
                 * 4. GLOBAL PRODUCT-NAME THRESHOLD CHECK
                 *    (BLOCK if ANY row with same name has qty >= 5)
                 * --------------------------------- */
                $hasEnoughStock = Inventory::where('name', $template->name)
                    ->where('quantity', '>=', $threshold)
                    ->exists();

                if ($hasEnoughStock) {
                    throw new Exception(
                        "Cannot stock in {$template->name}. Stock level already sufficient."
                    );
                }

                /** ---------------------------------
                 * 5. FIRST STOCK-IN → UPDATE TEMPLATE
                 * --------------------------------- */
                if ($this->isTemplateRow($template)) {

                    $template->supplier_id   = $item['supplier_id'];
                    $template->price         = $price;
                    $template->selling_price = round($price * 1.17, 2);
                    $template->quantity      = $quantity;
                    $template->save();

                    $inventory = $template;

                } else {

                    /** ---------------------------------
                     * 6. FIND SAME NAME + SUPPLIER + PRICE
                     * --------------------------------- */
                    $inventory = Inventory::where('name', $template->name)
                        ->where('supplier_id', $item['supplier_id'])
                        ->where('price', $price)
                        ->first();

                    if ($inventory) {
                        // SAME ROW → ADD QUANTITY
                        $inventory->quantity += $quantity;
                        $inventory->save();
                    } else {
                        // DIFFERENT SUPPLIER OR PRICE → CREATE NEW ROW
                        $inventory = $this->cloneInventoryFromTemplate($template, [
                            'supplier_id' => $item['supplier_id'],
                            'price'       => $price,
                            'quantity'    => $quantity
                        ]);
                    }
                }

                /** ---------------------------------
                 * 7. SAVE PRODUCT IN DETAIL
                 * --------------------------------- */
                ProductInDetail::create([
                    'product_in_id' => $productIn->id,
                    'product_id'    => $inventory->id,
                    'quantity'      => $quantity,
                    'price'         => $price
                ]);
            }
        });

        $this->logActivity('created', 'Product In', null, 'Created product in with ' . count($request->products) . ' item(s)');

        return response()->json([
            'success' => true,
            'message' => 'Product In successfully saved'
        ], 201);

    } catch (Exception $e) {

        Log::error('ProductIn STORE error', [
            'message' => $e->getMessage(),
            'file'    => $e->getFile(),
            'line'    => $e->getLine(),
        ]);

        return response()->json([
            'message' => 'Error saving product in',
        ], 500);
    }
}


    public function show($id)
    {
        //
    }

    public function edit($id)
    {
        $product_in = ProductIn::find($id);
        return $product_in;
    }

    /**
     * Update existing Product_In.
     */
    public function update(Request $request, $id)
    {
        $rules = [
            'product_id'  => 'required|exists:inventory,id',
            'supplier_id' => 'required|exists:suppliers,id',
            'quantity'    => 'required|numeric|min:1',
            'date'        => 'required|date',
            'price'       => 'required|numeric|min:0'
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $rawQuantity = (string) $request->quantity;
        $rawPrice = (string) $request->price;
        $newQuantity = (int) str_replace(',', '', $rawQuantity);
        $newPrice = round((float) str_replace(',', '', $rawPrice), 2);

        try {
            $result = DB::transaction(function () use ($request, $id, $newQuantity, $newPrice) {
                $product_in = ProductIn::findOrFail($id);

                $oldInventoryId = (int) $product_in->product_id;
                $oldQuantity = (int) $product_in->quantity;
                $oldInventoryRow = Inventory::find($oldInventoryId);

                $selectedTemplate = Inventory::findOrFail((int) $request->product_id);
                $requestedSupplierId = (int) $request->supplier_id;
                $requestedPrice = $newPrice;

                // CASE 1: keep same inventory row -> update in place (apply delta)
                if ($selectedTemplate->id === $oldInventoryId) {
                    $delta = $newQuantity - $oldQuantity;
                    $oldInventoryRow->quantity = max(0, (int) ($oldInventoryRow->quantity ?? 0) + $delta);
                    $oldInventoryRow->supplier_id = $requestedSupplierId;
                    $oldInventoryRow->price = $requestedPrice;
                    $oldInventoryRow->save();

                    $product_in->product_id  = (int) $oldInventoryRow->id;
                    $product_in->supplier_id = $requestedSupplierId;
                    $product_in->quantity    = $newQuantity;
                    $product_in->date        = $request->date;
                    $product_in->price       = $requestedPrice;
                    // update processed_by to current user (audit)
                    $product_in->processed_by = auth()->id() ?? $product_in->processed_by;
                    $product_in->save();

                    return $product_in;
                }

                // CASE 2: switching to another inventory row
                if ($this->isTemplateRow($selectedTemplate)) {
                    // Selected is a template row -> use it (set supplier/price/quantity), decrement old
                    if ($oldInventoryRow) {
                        $oldInventoryRow->quantity = max(0, (int) ($oldInventoryRow->quantity ?? 0) - $oldQuantity);
                        $oldInventoryRow->save();
                    }

                    $selectedTemplate->supplier_id = $requestedSupplierId;
                    $selectedTemplate->price = $requestedPrice;
                    $selectedTemplate->quantity = $newQuantity;
                    $selectedTemplate->save();

                    $target = $selectedTemplate;
                } else {
                    // Selected is not template: try to find existing by name+supplier+price
                    $existing = Inventory::where('name', $selectedTemplate->name)
                        ->where('supplier_id', $requestedSupplierId)
                        ->where('price', $requestedPrice)
                        ->first();

                    if ($existing) {
                        // move stock: decrement oldInventoryRow by oldQuantity, increment existing
                        if ($oldInventoryRow) {
                            $oldInventoryRow->quantity = max(0, (int) ($oldInventoryRow->quantity ?? 0) - $oldQuantity);
                            $oldInventoryRow->save();
                        }

                        $existing->quantity = (int) ($existing->quantity ?? 0) + $newQuantity;
                        $existing->save();
                        $target = $existing;
                    } else {
                        // clone selectedTemplate into a new stock-line for requested supplier/price
                        $target = $this->cloneInventoryFromTemplate($selectedTemplate, [
                            'supplier_id' => $requestedSupplierId,
                            'price'       => $requestedPrice,
                            'quantity'    => $newQuantity
                        ]);

                        if ($oldInventoryRow) {
                            $oldInventoryRow->quantity = max(0, (int) ($oldInventoryRow->quantity ?? 0) - $oldQuantity);
                            $oldInventoryRow->save();
                        }
                    }
                }

                // update product_in to point to target
                $product_in->product_id  = (int) $target->id;
                $product_in->supplier_id = $requestedSupplierId;
                $product_in->quantity    = $newQuantity;
                $product_in->date        = $request->date;
                $product_in->price       = $requestedPrice;
                // update processed_by to current user (audit)
                $product_in->processed_by = auth()->id() ?? $product_in->processed_by;
                $product_in->save();

                Log::debug('ProductIn::update result', [
                    'old_inventory' => $oldInventoryId,
                    'selected_template' => $selectedTemplate->id,
                    'target_inventory' => $target->id ?? null,
                    'old_qty' => $oldQuantity,
                    'new_qty' => $newQuantity,
                    'processed_by' => $product_in->processed_by
                ]);

                return $product_in;
            }, 5);

            $this->logActivity('updated', 'Product In', $id, 'Updated product in #' . $id);

            return response()->json([
                'success' => true,
                'message' => 'Product In Updated',
                'data'    => $result
            ], 200);
        } catch (Exception $e) {
            Log::error('Error updating Product_In: '.$e->getMessage(), ['exception' => $e, 'id' => $id]);
            return response()->json(['message' => 'Validation error', 'detail' => $e->getMessage()], 422);
        }
    }

    public function details($id)
{
    $productIn = ProductIn::with([
        'details.product.supplier',
        'processedBy'
    ])->findOrFail($id);

    return view('product_in.partials.details', compact('productIn'));
}



    public function destroy($id)
    {
        try {
            $product_in = ProductIn::findOrFail($id);
            $product_in->update(['archived' => true]);

            $this->logActivity('archived', 'Product In', $product_in->id, 'Archived product in #' . $product_in->id);

            return response()->json(['success' => true, 'message' => 'Product In Archived'], 200);
        } catch (Exception $e) {
            return response()->json(['message' => 'Server error while archiving Product In.', 'detail' => $e->getMessage()], 500);
        }
    }

    public function apiProductsIn()
{
    $productIns = ProductIn::query()
        ->with(['details.product', 'supplier', 'processedBy'])
        ->where('archived', false);

    return DataTables::of($productIns)

        ->addColumn('items', function ($pi) {
            return $pi->details->count() . ' item(s)';
        })

        ->addColumn('supplier_name', function ($pi) {
            return $pi->details
                ->pluck('product.supplier.name')
                ->filter()
                ->unique()
                ->implode(', ') ?: '—';
        })

        ->addColumn('total_qty', function ($pi) {
            return $pi->details->sum('quantity');
        })

        ->addColumn('processed_by', function ($pi) {
            return $pi->processedBy
                ? "{$pi->processedBy->name} - {$pi->processedBy->email}"
                : '—';
        })

        ->addColumn('date', function ($pi) {
            return $pi->date;
        })

        ->addColumn('action', function ($pi) {
            return '
                <button class="btn btn-primary btn-xs view"
                    data-id="'.$pi->id.'">
                    <i class="fa fa-eye"></i> View
                </button>
            ';
        })

        ->rawColumns(['action'])
        ->make(true);
}



    public function apiArchivedProductsIn(){
        $productIns = Product_In::where('archived', true)->get();

        return DataTables::of($productIns)
            ->addColumn('products_name', function ($productIn){
                $p = Inventory::find($productIn->product_id);
                return $p ? $p->name : '';
            })
            ->addColumn('supplier_name', function ($productIn){
                return $productIn->supplier ? $productIn->supplier->name : '';
            })
            ->addColumn('processed_by', function ($productIn) {
    if ($productIn->processed_by) {
        $user = \App\User::find($productIn->processed_by);
        if ($user) {
            return "{$user->name} - {$user->email}";
        }
    }

    if (is_string($productIn->processed_by) && trim($productIn->processed_by) !== '') {
        return $productIn->processed_by;
    }

    return '—';
})


            ->addColumn('price', function ($productIn){
                return number_format($productIn->price, 2);
            })
            ->addColumn('action', function($productIn){
                return '<a onclick="unarchiveData('. (int)$productIn->id .')" class="btn btn-success btn-xs"><i class="fa fa-undo"></i> Unarchive</a>';
            })
            ->rawColumns(['action'])->make(true);
    }

    public function unarchive($id)
    {
        try {
            $product_in = ProductIn::findOrFail($id);
            $product_in->update(['archived' => false]);

            $this->logActivity('unarchived', 'Product In', $product_in->id, 'Unarchived product in #' . $product_in->id);

            return response()->json(['success' => true, 'message' => 'Product In Unarchived'], 200);
        } catch (Exception $e) {
            return response()->json(['message' => 'Server error while unarchiving Product In.', 'detail' => $e->getMessage()], 500);
        }
    }

    public function exportProductInAll()
{
    $productIns = ProductIn::with([
        'details.product.supplier',
        'processedBy'
    ])
    ->where('archived', 0)
    ->orderBy('id')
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
        'product_in.productInAllPDF',
        compact('productIns', 'company', 'generatedAt', 'preparedBy')
    )->setPaper('a4', 'landscape');

    return $pdf->download('product_in_report_' . now()->format('Ymd_His') . '.pdf');
}



    public function exportProductIn($id)
    {
        $product_in = ProductIn::with('supplier')->findOrFail($id);

        $inventories = Inventory::whereIn('id', [$product_in->product_id])->get()->keyBy('id');

        $pdf = PDF::loadView('product_in.productInPDF', compact('product_in','inventories'));
        return $pdf->download($product_in->id.'_product_in.pdf');
    }

    public function exportExcel()
    {
        return (new ExportProductIn)->download('product_in.xlsx');
    }
}
