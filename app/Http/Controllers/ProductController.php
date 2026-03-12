<?php

namespace App\Http\Controllers;

use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Category;
use App\Product;
use App\Inventory;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Storage; // added
use PDF;
use App\Traits\LogsActivity;

class ProductController extends Controller
{
    use LogsActivity;
    public function __construct()
    {
        $this->middleware('role:manager');
    }

    public function index()
    {
        $category = Category::orderBy('name','ASC')
            ->get()
            ->pluck('name','id');

        return view('products.index', compact('category'));
    }

    /** Store a newly created product */
    public function store(Request $request)
    {
        $this->validate($request, [
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',   // ✅ ADDED
            'category_id' => 'required|exists:categories,id',
            'price'       => 'nullable|numeric|min:0',
            'quantity'    => 'nullable|integer|min:0',
            'image'       => 'nullable|file|mimetypes:image/jpeg,image/png,image/jpg,image/gif,image/svg+xml,image/webp,image/tiff,image/bmp|max:2048',
        ]);

        DB::beginTransaction();
        try {

            // Upload image
            $imagePath = null;
            if ($request->hasFile('image')) {
                $file = $request->file('image');
                $filename = time() . '-' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
                $destination = public_path('upload/products');

                if (!is_dir($destination)) {
                    @mkdir($destination, 0755, true);
                }

                $file->move($destination, $filename);
                $imagePath = '/upload/products/' . $filename;
            }

            // Create product including description
            $product = Product::create([
                'name'        => $request->input('name'),
                'description' => $request->input('description'), // ✅ ADDED
                'category_id' => $request->input('category_id'),
                'image'       => $imagePath,
                'is_archived' => false,
            ]);

            // Inventory defaults
            $invPrice = $request->has('price') ? (float) $request->input('price') : 0.00;
            $invQuantity = $request->has('quantity') ? (int) $request->input('quantity') : 0;

            Inventory::create([
                'product_id'  => $product->id,
                'category_id' => $product->category_id,
                'name'        => $product->name,
                'price'       => $invPrice,
                'image'       => $product->image,
                'quantity'    => $invQuantity,
                'is_archived' => $product->is_archived,
            ]);

            DB::commit();

            return response()->json([
                'status'  => 'success',
                'message' => 'Product added successfully',
                'product' => $product
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Product store error: ' . $e->getMessage());

            throw ValidationException::withMessages([
                'error' => 'Failed to add product: ' . $e->getMessage()
            ]);
        }
    }

    /** Edit form - return description too */
    public function edit($id)
    {
        return Product::findOrFail($id);
    }

    /** Update a product */
    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'name'        => 'nullable|string|max:255',
            'description' => 'nullable|string',   // ✅ ADDED
            'category_id' => 'required|exists:categories,id',
            'price'       => 'nullable|numeric|min:0',
            'quantity'    => 'nullable|integer|min:0',
            'image'       => 'nullable|file|mimetypes:image/jpeg,image/png,image/jpg,image/gif,image/svg+xml,image/webp,image/tiff,image/bmp|max:2048',
        ]);

        $product = Product::findOrFail($id);
        $oldValues = $product->toArray();

        DB::beginTransaction();
        try {

            // Prepare update input
            $input = $request->only(['name', 'category_id', 'description']); // ✅ include description
            $input['image'] = $product->image;

            // Handle image upload
            if ($request->hasFile('image')) {
                if ($product->image) {
                    $oldPath = ltrim($product->image, '/');
                    $oldFull = public_path($oldPath);
                    if (file_exists($oldFull)) {
                        @unlink($oldFull);
                    }
                }

                $file = $request->file('image');
                $filename = time() . '-' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();

                $destination = public_path('upload/products');
                if (!is_dir($destination)) @mkdir($destination, 0755, true);

                $file->move($destination, $filename);
                $input['image'] = '/upload/products/' . $filename;
            }

            // Update product INCLUDING description
            $product->update($input); // ✅ description saved here

            // Inventory sync
            $inventory = Inventory::firstOrNew(['product_id' => $product->id]);
            $inventory->category_id = $product->category_id;
            $inventory->name = $product->name;
            $inventory->image = $product->image;
            $inventory->is_archived = $product->is_archived;

            if ($request->has('price')) {
                $inventory->price = (float) $request->input('price', 0);
            } elseif (!$inventory->exists) {
                $inventory->price = 0;
            }

            if ($request->has('quantity')) {
                $inventory->quantity = (int) $request->input('quantity', 0);
            } elseif (!$inventory->exists) {
                $inventory->quantity = 0;
            }

            $inventory->save();

            DB::commit();

            $this->logActivity('updated', 'Product', $id, 'Updated product #' . $id, $oldValues, $product->fresh()->toArray());

            return response()->json([
                'success' => true,
                'message' => 'Product Updated and Inventory synced',
                'product' => $product
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Product update error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Failed to update product. Please try again.',
            ], 500);
        }
    }

    /** Archive product */
    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->is_archived = true;
        $product->save();

        $this->logActivity('archived', 'Product', $id, 'Archived product: ' . $product->name);

        return response()->json([
            'success' => true,
            'message' => 'Product Archived'
        ]);
    }

    /** API: Active products */
    public function apiProducts()
    {
        $products = Product::with('category')->where('is_archived', false);

        return DataTables::of($products)
            ->addColumn('category_name', function ($product) {
                return $product->category ? $product->category->name : '';
            })
            ->addColumn('show_photo', function ($product) {
                if (!$product->image) return 'No Image';
                return '<img class="rounded-square" width="50" height="50" src="'.e(url($product->image)).'" alt="">';
            })
            ->addColumn('action', function ($product) {
                return '<a onclick="editForm('.(int)$product->id.')" class="btn btn-primary btn-xs"><i class="glyphicon glyphicon-edit"></i> Edit</a>'
                     .' <a onclick="archiveData('.(int)$product->id.')" class="btn btn-warning btn-xs"><i class="glyphicon glyphicon-folder-close"></i> Archive</a>';
            })
            ->rawColumns(['show_photo','action'])
            ->make(true);
    }

    /** API: Archived products */
    public function apiArchivedProducts()
    {
        $products = Product::with('category')->where('is_archived', true);

        return DataTables::of($products)
            ->addColumn('category_name', function ($product) {
                return $product->category ? $product->category->name : '';
            })
            ->addColumn('show_photo', function ($product) {
                if (!$product->image) return 'No Image';
                return '<img class="rounded-square" width="50" height="50" src="'.e(url($product->image)).'" alt="">';
            })
            ->addColumn('action', function ($product) {
                return '<a onclick="unarchiveData('.(int)$product->id.')" class="btn btn-success btn-xs"><i class="glyphicon glyphicon-folder-open"></i> Unarchive</a>';
            })
            ->rawColumns(['show_photo','action'])
            ->make(true);
    }

    /** Unarchive */
    public function unarchive($id)
    {
        $product = Product::findOrFail($id);
        $product->is_archived = false;
        $product->save();

        $this->logActivity('unarchived', 'Product', $id, 'Unarchived product: ' . $product->name);

        return response()->json([
            'success' => true,
            'message' => 'Product Unarchived'
        ]);
    }

    public function exportProductInAll()
{
    $products = DB::table('products as p')
        ->leftJoin('categories as c', 'p.category_id', '=', 'c.id')
        ->select(
            'p.id',
            'p.name',
            'p.description',
            'c.name as category_name',
            'p.image'
        )
        ->where('p.is_archived', 0)
        ->orderBy('p.id')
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
        'products.ProductsAllPDF',
        compact('products', 'company', 'generatedAt', 'preparedBy')
    )->setPaper('a4', 'portrait');

    return $pdf->download('products_' . now()->format('Ymd_His') . '.pdf');
}

}