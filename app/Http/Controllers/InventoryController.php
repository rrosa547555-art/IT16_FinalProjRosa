<?php

namespace App\Http\Controllers;

use App\ProductInDetail;
use App\Category;
use App\Inventory;     // renamed model
use App\ProductIn;    // still used for supplier history
use App\Traits\LogsActivity;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class InventoryController extends Controller
{
    use LogsActivity;
    public function __construct()
    {
        $this->middleware('role:manager,sales_associate,inventory_staff');
    }

    public function index()
    {
        $category = Category::orderBy('name','ASC')
            ->get()
            ->pluck('name','id');

        return view('inventory.index', compact('category'));   // renamed view
    }

    public function create() {}

    public function store(Request $request)
    {
        $this->validate($request , [
            'name'          => 'required|string',
            'price'         => 'required',
            'quantity'      => 'required',
            'image'         => 'required',
            'category_id'   => 'required',
        ]);

        $input = $request->all();
        $input['is_archived'] = false;
        $input['image'] = null;

        if ($request->hasFile('image')) {
            $input['image'] = '/upload/inventory/' . str_slug($input['name'], '-') . '.' . $request->image->getClientOriginalExtension();
            $request->image->move(public_path('/upload/inventory/'), $input['image']);
        }

        Inventory::create($input);

        $this->logActivity('created', 'Inventory', null, 'Created inventory item: ' . $request->name);

        return response()->json([
            'success' => true,
            'message' => 'Inventory Created'
        ]);
    }

    public function show($id) {}

    public function edit($id)
    {
        $category = Category::orderBy('name','ASC')
            ->get()
            ->pluck('name','id');

        $inventory = Inventory::find($id);
        return $inventory;
    }

    public function update(Request $request, $id)
    {
        $this->validate($request , [
            'name'          => 'required|string',
            'price'         => 'required',
            'quantity'      => 'required',
            'category_id'   => 'required',
        ]);

        $input = $request->all();
        $item = Inventory::findOrFail($id);
        $oldValues = $item->toArray();

        $input['image'] = $item->image;

        if ($request->hasFile('image')) {
            if ($item->image && file_exists(public_path($item->image))) {
                unlink(public_path($item->image));
            }

            $input['image'] = '/upload/inventory/' . str_slug($input['name'], '-') . '.' . $request->image->getClientOriginalExtension();
            $request->image->move(public_path('/upload/inventory/'), $input['image']);
        }

        $item->update($input);

        $this->logActivity('updated', 'Inventory', $item->id, 'Updated inventory: ' . $item->name, $oldValues, $item->fresh()->toArray());

        return response()->json([
            'success' => true,
            'message' => 'Inventory Updated'
        ]);
    }

    public function destroy($id)
    {
        $inventory = Inventory::findOrFail($id);
        $inventory->is_archived = true;
        $inventory->save();

        $this->logActivity('archived', 'Inventory', $inventory->id, 'Archived inventory: ' . $inventory->name);

        return response()->json([
            'success' => true,
            'message' => 'Item Archived'
        ]);
    }

    // ACTIVE INVENTORY API

public function apiInventory()
{
    $items = Inventory::where('is_archived', false)->get();

    return Datatables::of($items)
        ->addColumn('supplier_name', function ($item) {

            $lastInDetail = ProductInDetail::where('product_id', $item->id)
                ->join('product_in', 'product_in.id', '=', 'product_in_details.product_in_id')
                ->orderBy('product_in.date', 'desc')
                ->select('product_in_details.*')
                ->with('productIn.supplier')
                ->first();

            return $lastInDetail
                ? optional($lastInDetail->productIn->supplier)->name ?? '—'
                : '—';
        })
        ->addColumn('selling_price', function ($item) {
    return number_format($item->selling_price ?? 0, 2);
})

        ->addColumn('show_photo', function($item){
            if (empty($item->image)) {
                return 'No Image';
            }

            return '<img class="rounded-square" width="50" height="50" src="'.e(url($item->image)).'" alt="">';
        })
        ->addColumn('category_name', function ($item){
            return optional($item->category)->name ?? '—';
        })
        ->addColumn('action', function($item){
            return '<a onclick="editForm('. (int)$item->id .')" class="btn btn-primary btn-xs">
                        <i class="glyphicon glyphicon-edit"></i> Edit
                    </a>
                    <a onclick="archiveData('. (int)$item->id .')" class="btn btn-warning btn-xs">
                        <i class="glyphicon glyphicon-folder-close"></i> Archive
                    </a>';
        })
        ->rawColumns(['show_photo','action'])
        ->make(true);
        
}



    // ARCHIVED INVENTORY API
    public function apiArchivedInventory()
    {
        $items = Inventory::where('is_archived', true)->get();

        return Datatables::of($items)
            ->addColumn('supplier_name', function ($item) {
                $lastInDetail = ProductInDetail::where('product_id', $item->id)
    ->whereHas('productIn', function ($q) {
        $q->where('archived', false);
    })
    ->with('productIn.supplier')
    ->orderByDesc(
        ProductIn::select('date')
            ->whereColumn('product_in.id', 'product_in_details.product_in_id')
            ->limit(1)
    )
    ->first();

return optional($lastInDetail->productIn->supplier)->name ?? '—';


            })
            ->addColumn('show_photo', function($item){
                if (empty($item->image)) {
                    return 'No Image';
                }
                return '<img class="rounded-square" width="50" height="50" src="'.e(url($item->image)).'" alt="">';
            })
            ->addColumn('category_name', function ($item){
                return $item->category ? $item->category->name : '—';
            })
            ->addColumn('action', function($item){
                return '<a onclick="unarchiveData('. (int)$item->id .')" class="btn btn-success btn-xs"><i class="glyphicon glyphicon-folder-open"></i> Unarchive</a>';
            })
            ->rawColumns(['show_photo','action'])
            ->make(true);
    }

    public function apiInventoryBySupplier()
{
    /*
     * Build an Eloquent/Query builder that groups stock-ins by product_id & supplier_id
     * so each supplier for the same product becomes its own row.
     *
     * We group by price as well so different price entries appear separately.
     * Remove price from groupBy if you want to sum across prices.
     */
    $stocks = ProductInDetail::selectRaw(
    'product_id, product_in.supplier_id, price,
     SUM(quantity) as total_quantity,
     MAX(product_in.date) as last_in_date,
     MIN(product_in_details.id) as any_id'
)
->join('product_in', 'product_in.id', '=', 'product_in_details.product_in_id')
->groupBy('product_id', 'product_in.supplier_id', 'price');


    // Return a DataTables-ready query (note: no ->get() — keep the Builder)
    return DataTables::of($stocks)
        ->addColumn('id', function ($row) {
            return $row->any_id;
        })
        ->addColumn('name', function ($row) {
            $product = Inventory::find($row->product_id); // Inventory is your product model
            return $product ? $product->name : '—';
        })
        ->addColumn('supplier_name', function ($row) {
            $supplier = \App\Supplier::find($row->supplier_id);
            return $supplier ? $supplier->name : '—';
        })
        ->addColumn('price', function ($row) {
            return number_format($row->price, 2);
        })
        ->addColumn('show_photo', function ($row) {
            $product = Inventory::find($row->product_id);
            if (!$product || empty($product->image)) return 'No Image';
            return '<img class="rounded-square" width="50" height="50" src="'.e(url($product->image)).'" alt="">';
        })
        ->addColumn('quantity', function ($row) {
            return (int) $row->total_quantity;
        })
        ->addColumn('category_name', function ($row) {
            $product = Inventory::find($row->product_id);
            return $product && $product->category ? $product->category->name : '—';
        })
        // optional actions column (edit/archive product)
        ->addColumn('action', function ($row) {
            $productId = (int) $row->product_id;
            return '<a onclick="editForm('. $productId .')" class="btn btn-primary btn-xs"><i class="glyphicon glyphicon-edit"></i> Edit</a> ' .
                   '<a onclick="archiveData('. $productId .')" class="btn btn-warning btn-xs"><i class="glyphicon glyphicon-folder-close"></i> Archive</a>';
        })
        ->rawColumns(['show_photo','action'])
        ->make(true);
}
}
