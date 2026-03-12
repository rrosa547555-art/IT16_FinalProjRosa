<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Returns;
use PDF;

class ReturnsController extends Controller
{
    /**
     * View page — inventories, customers, recent sales
     */
    public function viewPage()
    {
        $inventories = DB::table('inventory')->get();
        $customers   = DB::table('customers')->pluck('name', 'id');

        $recentSales = DB::table('product_out as po')
            ->join('product_out_details as pod', 'po.id', '=', 'pod.product_out_id')
            ->leftJoin('inventory as i', 'pod.product_id', '=', 'i.id')
            ->select(
                'po.id as product_out_id',
                'po.customer_id',
                'pod.product_id',
                'pod.quantity as sold_qty',
                'pod.price',
                'po.date',
                'i.name as product_name'
            )
            ->orderByDesc('po.id')
            ->limit(50)
            ->get();

        return view('returns.index', compact('inventories', 'customers', 'recentSales'));
    }

    /**
     * DataTables: Active returns
     */
    public function index(Request $request)
    {
        $columns = [
            0 => 'r.id',
            1 => 'i.name',
            2 => 'r.return_type',
            3 => 'c.name',
            4 => 'r.reason',
            5 => 'r.quantity',
            6 => 'r.processed_by',
            7 => 'r.notes',
            8 => 'r.date',
        ];

        $orderColIndex = intval($request->input('order.0.column', 0));
        $orderDir      = $request->input('order.0.dir', 'desc');
        $orderColumn   = $columns[$orderColIndex] ?? 'r.id';

        $base = DB::table('returns as r')
            ->leftJoin('inventory as i', 'i.id', '=', 'r.product_id')
            ->leftJoin('customers as c', 'c.id', '=', 'r.customer_id')
            ->where('r.archived', 0)
            ->select(
                'r.id',
                'i.name as product_name',
                'r.return_type',
                DB::raw('COALESCE(c.name, "—") as party_name'),
                'r.reason',
                'r.quantity',
                'r.processed_by',
                'r.notes',
                'r.date'
            );

        $recordsTotal = $base->count();

        $rows = (clone $base)
            ->orderBy($orderColumn, $orderDir)
            ->skip(intval($request->start))
            ->take(intval($request->length))
            ->get();

        $data = $rows->map(function ($r) {
            return [
                'id'           => $r->id,
                'product_name' => $r->product_name ?? '—',
                'return_type'  => ucfirst($r->return_type),
                'party_name'   => $r->party_name ?? '—',
                'reason'       => $r->reason ?? '—',
                'quantity'     => $r->quantity,
                'processed_by' => $r->processed_by ?? '—',
                'notes'        => $r->notes ?? '—',
                'date'         => $r->date,
            ];
        });

        return response()->json([
            'draw'            => intval($request->draw),
            'recordsTotal'    => $recordsTotal,
            'recordsFiltered' => $recordsTotal,
            'data'            => $data
        ]);
    }

    /**
     * DataTables: Archived returns
     */
    public function archived(Request $request)
    {
        $columns = [
            0 => 'r.id',
            1 => 'i.name',
            2 => 'r.return_type',
            3 => 'c.name',
            4 => 'r.reason',
            5 => 'r.quantity',
            6 => 'r.processed_by',
            7 => 'r.notes',
            8 => 'r.date',
        ];

        $orderColIndex = intval($request->input('order.0.column', 0));
        $orderDir      = $request->input('order.0.dir', 'desc');
        $orderColumn   = $columns[$orderColIndex] ?? 'r.id';

        $base = DB::table('returns as r')
            ->leftJoin('inventory as i', 'i.id', '=', 'r.product_id')
            ->leftJoin('customers as c', 'c.id', '=', 'r.customer_id')
            ->where('r.archived', 1)
            ->select(
                'r.id',
                'i.name as product_name',
                DB::raw('COALESCE(c.name, "—") as party_name'),
                'r.return_type',
                'r.reason',
                'r.quantity',
                'r.processed_by',
                'r.notes',
                'r.date'
            );

        $recordsTotal = $base->count();

        $rows = (clone $base)
            ->orderBy($orderColumn, $orderDir)
            ->skip(intval($request->start))
            ->take(intval($request->length))
            ->get();

        return response()->json([
            'draw' => intval($request->draw),
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsTotal,
            'data' => $rows
        ]);
    }

    /**
     * AJAX: products sold to a customer
     */
    public function customerProducts($customerId)
    {
        return DB::table('product_out as po')
    ->join('product_out_details as pod', 'po.id', '=', 'pod.product_out_id')
    ->leftJoin('inventory as i', 'pod.product_id', '=', 'i.id')
    ->leftJoin('returns as r', function ($join) {
        $join->on('r.product_out_id', '=', 'po.id')
             ->on('r.product_id', '=', 'pod.product_id');
    })
    ->where('po.customer_id', $customerId)
    ->whereRaw('DATEDIFF(CURDATE(), po.date) <= 7')
    ->groupBy(
        'po.id',
        'pod.product_id',
        'pod.quantity',
        'po.date',
        'i.name'
    )
    ->select(
        'po.id as product_out_id',
        'pod.product_id',
        'pod.quantity as sold_qty',
        DB::raw('COALESCE(SUM(r.quantity),0) as returned_qty'),
        DB::raw('(pod.quantity - COALESCE(SUM(r.quantity),0)) as remaining_qty'),
        'po.date',
        'i.name as product_name',
        DB::raw('GREATEST(0, 7 - DATEDIFF(CURDATE(), po.date)) as days_left')
    )
    ->having('remaining_qty', '>', 0)
    ->get();

    }

    /**
     * Check eligibility for return
     */
    public function checkEligibility(Request $request)
    {
        $sale = DB::table('product_out as po')
            ->join('product_out_details as pod', 'po.id', '=', 'pod.product_out_id')
            ->where('po.customer_id', $request->customer_id)
            ->where('pod.product_id', $request->product_id)
            ->orderByDesc('po.date')
            ->select(
                'po.id as product_out_id',
                'pod.quantity',
                'po.date'
            )
            ->first();

        if (!$sale) {
            return response()->json(['allowed' => false, 'reason' => 'No matching sale found']);
        }

        if (Carbon::parse($sale->date)->diffInDays(Carbon::now()) > 7) {
            return response()->json(['allowed' => false, 'reason' => 'Sale is more than 7 days old']);
        }

        return response()->json([
    'allowed' => true,
    'product_out_id' => $sale->product_out_id,
    'sold_qty' => $sale->quantity
]);

    }

    /**
     * Store return
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'product_out_id' => 'required|integer',
            'product_id'     => 'required|integer',
            'customer_id'    => 'required|integer',
            'quantity'       => 'required|integer|min:1',
            'reason'         => 'nullable|string',
            'notes'          => 'nullable|string',
            'processed_by'   => 'nullable|string',
            'date'           => 'nullable|date'
        ]);

        $sale = DB::table('product_out as po')
    ->join('product_out_details as pod', 'po.id', '=', 'pod.product_out_id')
    ->where('po.id', $data['product_out_id'])
    ->where('pod.product_id', $data['product_id'])
    ->select(
        'po.id',
        'po.customer_id',
        'pod.product_id',
        'pod.quantity',
        'po.date'
    )
    ->first();
    $daysPassed = Carbon::parse($sale->date)->diffInDays(Carbon::now());

if ($daysPassed > 7) {
    return response()->json([
        'message' => 'Return period expired (7 days only)'
    ], 422);
}



        if (!$sale || $sale->customer_id != $data['customer_id']) {
            return response()->json(['message' => 'Invalid sale reference'], 422);
        }

        $returnedQty = DB::table('returns')
            ->where('product_out_id', $sale->id)
            ->where('product_id', $sale->product_id)
            ->sum('quantity');

        if ($data['quantity'] > ($sale->quantity - $returnedQty)) {
            return response()->json(['message' => 'Return quantity exceeds available amount'], 422);
        }

        Returns::create([
            'product_id'     => $sale->product_id,
            'product_out_id' => $sale->id,
            'return_type'    => 'customer',
            'customer_id'    => $sale->customer_id,
            'reason'         => $data['reason'] ?? null,
            'quantity'       => $data['quantity'],
            'processed_by'   => $data['processed_by'] ?? auth()->user()->name ?? null,
            'notes'          => $data['notes'] ?? null,
            'date'           => $data['date'] ?? Carbon::now()->toDateString(),
            'archived'       => 0
        ]);

        DB::table('inventory')
            ->where('id', $sale->product_id)
            ->increment('quantity', $data['quantity']);

        return response()->json(['message' => 'Return recorded successfully']);
    }

    /**
     * Export PDF
     */
    public function exportPDF()
{
    $returns = Returns::with(['product', 'customer'])
        ->orderByDesc('id')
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
        'returns.pdf',
        compact('returns', 'company', 'generatedAt', 'preparedBy')
    )->setPaper('a4', 'landscape');

    return $pdf->download('returns_' . now()->format('Ymd_His') . '.pdf');
}

}
