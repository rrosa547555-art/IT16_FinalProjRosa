<?php

namespace App\Http\Controllers;

use PDF;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;

class ReportsController extends Controller
{
    /**
     * Show reports index (form)
     */
    public function index()
    {
        // default date range: current month
        $from = Carbon::now()->startOfMonth()->toDateString();
        $to   = Carbon::now()->endOfMonth()->toDateString();

        return view('reports.index', compact('from','to'));
    }

    /**
     * Handle the generate form and redirect to the appropriate report page
     */
    public function generate(Request $request)
    {
        $request->validate([
            'report_type' => 'required|in:inventory,sales,supplier,financial',
            'from' => 'required|date',
            'to'   => 'required|date',
            'period' => 'required|in:daily,weekly,monthly,yearly'
        ]);

        $report = $request->input('report_type');
        $params = [
            'from' => $request->input('from'),
            'to'   => $request->input('to'),
            'period' => $request->input('period'),
        ];

        switch ($report) {
            case 'inventory':
                return redirect()->route('reports.inventory', $params);
            case 'sales':
                return redirect()->route('reports.sales', $params);
            case 'supplier':
                return redirect()->route('reports.supplier', $params);
            case 'financial':
                return redirect()->route('reports.financial', $params);
            default:
                return redirect()->back()->withErrors(['report_type' => 'Unknown report type']);
        }
    }

    /**
     * Inventory Report
     */
    public function inventoryReport(Request $request)
{
    $period = $request->get('period', 'monthly');
    $from   = $request->get('from', Carbon::now()->startOfMonth()->toDateString());
    $to     = $request->get('to', Carbon::now()->endOfMonth()->toDateString());
    $q      = $request->get('q');

    $fromDate = Carbon::parse($from)->startOfDay();
    $toDate   = Carbon::parse($to)->endOfDay();

    /* ================= PERIOD EXPRESSIONS ================= */
    switch ($period) {
        case 'daily':
            $exprIn  = "DATE(pi.date)";
            $exprOut = "DATE(po.date)";
            $exprSo  = "DATE(so.date)";
            $exprRet = "DATE(r.date)";
            break;

        case 'weekly':
            $exprIn  = "YEARWEEK(pi.date,1)";
            $exprOut = "YEARWEEK(po.date,1)";
            $exprSo  = "YEARWEEK(so.date,1)";
            $exprRet = "YEARWEEK(r.date,1)";
            break;

        case 'yearly':
            $exprIn  = "YEAR(pi.date)";
            $exprOut = "YEAR(po.date)";
            $exprSo  = "YEAR(so.date)";
            $exprRet = "YEAR(r.date)";
            break;

        case 'monthly':
        default:
            $exprIn  = "DATE_FORMAT(pi.date,'%Y-%m')";
            $exprOut = "DATE_FORMAT(po.date,'%Y-%m')";
            $exprSo  = "DATE_FORMAT(so.date,'%Y-%m')";
            $exprRet = "DATE_FORMAT(r.date,'%Y-%m')";
            break;
    }

    /* ================= STOCK IN ================= */
    $stockInRows = DB::table('product_in as pi')
        ->join('product_in_details as pid', 'pi.id', '=', 'pid.product_in_id')
        ->selectRaw("
            pid.product_id,
            {$exprIn} as period_label,
            SUM(pid.quantity) as total_in
        ")
        ->whereBetween('pi.date', [$fromDate, $toDate])
        ->groupBy('pid.product_id', DB::raw($exprIn))
        ->get();

    /* ================= SALES OUT ================= */
    $salesRows = DB::table('product_out as po')
        ->join('product_out_details as pod', 'po.id', '=', 'pod.product_out_id')
        ->selectRaw("
            pod.product_id,
            {$exprOut} as period_label,
            SUM(pod.quantity) as total_out_sales
        ")
        ->whereBetween('po.date', [$fromDate, $toDate])
        ->groupBy('pod.product_id', DB::raw($exprOut))
        ->get();

    /* ================= MANUAL STOCK OUT ================= */
    $manualRows = DB::table('stock_out as so')
        ->join('stock_out_details as sod', 'so.id', '=', 'sod.stock_out_id')
        ->selectRaw("
            sod.product_id,
            {$exprSo} as period_label,
            SUM(sod.quantity) as total_out_manual
        ")
        ->whereBetween('so.date', [$fromDate, $toDate])
        ->groupBy('sod.product_id', DB::raw($exprSo))
        ->get();

    /* ================= RETURNS (NEW) ================= */
    $returnRows = DB::table('returns as r')
        ->selectRaw("
            r.product_id,
            {$exprRet} as period_label,
            SUM(r.quantity) as total_returns
        ")
        ->whereBetween('r.date', [$fromDate, $toDate])
        ->where('archived', 0)
        ->groupBy('r.product_id', DB::raw($exprRet))
        ->get();

    /* ================= INDEX TOTALS ================= */
    $stockIn = $salesOut = $manualOut = $returns = [];

    foreach ($stockInRows as $r) {
        $stockIn[$r->product_id.'||'.$r->period_label] = (int)$r->total_in;
    }
    foreach ($salesRows as $r) {
        $salesOut[$r->product_id.'||'.$r->period_label] = (int)$r->total_out_sales;
    }
    foreach ($manualRows as $r) {
        $manualOut[$r->product_id.'||'.$r->period_label] = (int)$r->total_out_manual;
    }
    foreach ($returnRows as $r) {
        $returns[$r->product_id.'||'.$r->period_label] = (int)$r->total_returns;
    }

    /* ================= PRODUCTS + SUPPLIERS ================= */
    $products = DB::table('inventory')
        ->select('id','name','quantity','supplier_id')
        ->when($q, fn($qr) => $qr->where('name','like',"%{$q}%"))
        ->get();

    $suppliers = DB::table('suppliers')
        ->whereIn('id', $products->pluck('supplier_id')->filter())
        ->select('id','name')
        ->get()
        ->keyBy('id');

    /* ================= PERIOD LABELS ================= */
    $periodLabels = collect()
        ->merge($stockInRows->pluck('period_label'))
        ->merge($salesRows->pluck('period_label'))
        ->merge($manualRows->pluck('period_label'))
        ->merge($returnRows->pluck('period_label'))
        ->unique()
        ->values();

    /* ================= BUILD ROWS ================= */
    $rows = [];

    foreach ($products as $p) {
        $supplierName = $suppliers[$p->supplier_id]->name ?? '-';

        foreach ($periodLabels as $label) {
            $key = $p->id.'||'.$label;

            $in   = $stockIn[$key] ?? 0;
            $ret  = $returns[$key] ?? 0;
            $outS = $salesOut[$key] ?? 0;
            $outM = $manualOut[$key] ?? 0;
            $outT = $outS + $outM;

            $currentQty = (int)$p->quantity;

            // inventory math (safe, no negative opening)
            $opening = max(0, $currentQty - ($in + $ret - $outT));
            $closing = $opening + $in + $ret - $outT;

            $rows[] = [
                'product_id' => $p->id,
                'product_name' => $p->name,
                'supplier_name' => $supplierName,
                'period' => $label,
                'opening_estimate' => $opening,
                'total_in' => $in,
                'total_returns' => $ret,          // ✅ NEW
                'total_out_sales' => $outS,
                'total_out_manual' => $outM,
                'total_out_all' => $outT,
                'closing_estimate' => $closing,
                'current_quantity' => $currentQty,
            ];
        }
    }

    return view('reports.inventory', compact(
        'rows','from','to','period'
    ));
}




    /**
     * Sales Report
     */
    public function salesReport(Request $request)
    {
        $period = $request->get('period', 'monthly');
        $from = $request->get('from', Carbon::now()->startOfMonth()->toDateString());
        $to   = $request->get('to', Carbon::now()->endOfMonth()->toDateString());

        $fromDate = Carbon::parse($from)->startOfDay()->toDateTimeString();
        $toDate   = Carbon::parse($to)->endOfDay()->toDateTimeString();

        // Build sales aggregation safely per period
        $sales = collect();
        if (Schema::hasTable('product_out')) {
            if ($period === 'weekly') {
                $sales = DB::table('product_out as po')
    ->join('product_out_details as pod', 'po.id', '=', 'pod.product_out_id')
    ->select(DB::raw("
        pod.product_id,
        YEARWEEK(po.date,1) as period_key,
        ANY_VALUE(CONCAT(YEAR(po.date), '-W', LPAD(WEEK(po.date,1),2,'0'))) as period_label,
        SUM(pod.quantity) as total_qty,
        SUM(pod.quantity * pod.price) as total_sales_amount
    "))
    ->whereBetween('po.date', [$fromDate, $toDate])
    ->groupBy('pod.product_id', DB::raw("YEARWEEK(po.date,1)"))
    ->get();

            } else {
                // daily/monthly/yearly: reuse labelExpr/groupExpr built similarly to inventoryReport
                switch ($period) {
                    case 'daily':
                        $labelExpr = "DATE(`date`) as period_label";
                        $groupExpr = "DATE(`date`)";
                        break;
                    case 'yearly':
                        $labelExpr = "YEAR(`date`) as period_label";
                        $groupExpr = "YEAR(`date`)";
                        break;
                    case 'monthly':
                    default:
                        $labelExpr = "DATE_FORMAT(`date`,'%Y-%m') as period_label";
                        $groupExpr = "DATE_FORMAT(`date`,'%Y-%m')";
                        break;
                }

                $sales = DB::table('product_out as po')
    ->join('product_out_details as pod', 'po.id', '=', 'pod.product_out_id')
    ->select(DB::raw("
        pod.product_id,
        DATE_FORMAT(po.date,'%Y-%m') as period_label,
        SUM(pod.quantity) as total_qty,
        SUM(pod.quantity * pod.price) as total_sales_amount
    "))
    ->whereBetween('po.date', [$fromDate, $toDate])
    ->groupBy('pod.product_id', DB::raw("DATE_FORMAT(po.date,'%Y-%m')"))
    ->get();

            }
        }

        $productIds = collect($sales)->pluck('product_id')->unique()->values()->all();
        $inventory = collect();
        if (!empty($productIds) && Schema::hasTable('inventory')) {
            // include supplier_id so we can show supplier name
            $inventory = DB::table('inventory')
                ->whereIn('id', $productIds)
                ->select('id','name','supplier_id')
                ->get()
                ->keyBy('id');
        }

        // Fetch supplier names for the products present
        $supplierIds = $inventory->pluck('supplier_id')->filter()->unique()->values()->all();
        $suppliers = collect();
        if (!empty($supplierIds) && Schema::hasTable('suppliers')) {
            $suppliers = DB::table('suppliers')->whereIn('id', $supplierIds)->select('id','name')->get()->keyBy('id');
        }

        $rows = $sales->map(function($r) use ($inventory, $suppliers) {
            $prodName = isset($inventory[$r->product_id]) ? $inventory[$r->product_id]->name : 'Product '.$r->product_id;

            // Determine supplier name (fall back to '-' if unknown)
            $supplierName = '-';
            if (isset($inventory[$r->product_id]) && !empty($inventory[$r->product_id]->supplier_id)) {
                $sid = $inventory[$r->product_id]->supplier_id;
                if (isset($suppliers[$sid])) {
                    $supplierName = $suppliers[$sid]->name;
                } else {
                    $supplierName = 'Supplier #'.$sid;
                }
            }

            return [
                'product_id' => $r->product_id,
                'product_name' => $prodName,
                'supplier_name' => $supplierName,
                'period' => $r->period_label,
                'quantity' => (int)$r->total_qty,
                'sales_amount' => (float)$r->total_sales_amount,
            ];
        })->toArray();

        return view('reports.sales', [
            'rows' => $rows,
            'from' => $from,
            'to' => $to,
            'period' => $period,
        ]);
    }

    /**
     * Export inventory report as PDF
     */
    public function exportInventory(Request $request)
{
    // reuse same inputs & defaults as inventoryReport
    $period = $request->get('period', 'monthly');
    $from = $request->get('from', Carbon::now()->startOfMonth()->toDateString());
    $to   = $request->get('to', Carbon::now()->endOfMonth()->toDateString());

    // Build $rows by reusing the inventoryReport logic.
    $view = $this->inventoryReport($request);
    $data = $view->getData();

    $pdf = PDF::loadView('reports.inventory_pdf', [
        'rows'   => $data['rows'],
        'from'   => $data['from'],
        'to'     => $data['to'],
        'period' => $data['period'],
    ])->setPaper('a4', 'landscape'); // MAKE PDF LANDSCAPE

    $filename = 'inventory_report_'.$data['from'].'_to_'.$data['to'].'.pdf';

    // --- Save report log to DB ---
    try {
        DB::table('reports')->insert([
            'report_type'  => 'inventory',
            'generated_by' => auth()->id(),            // nullable if no user
            'generated_at' => Carbon::now(),
            'updated_at'   => Carbon::now(),
        ]);
    } catch (\Exception $e) {
        // Log but don't block download. (optional) use logger() or \Log::error(...)
        \Log::error('Failed to insert report log (inventory): '.$e->getMessage());
    }

    return $pdf->download($filename);
}


    /**
     * Export sales report as PDF
     */
    public function exportSales(Request $request)
{
    // Reuse salesReport to build rows
    $view = $this->salesReport($request);
    $data = $view->getData();

    $pdf = PDF::loadView('reports.sales_pdf', [
        'rows' => $data['rows'],
        'from' => $data['from'],
        'to' => $data['to'],
        'period' => $data['period'],
    ])->setPaper('a4', 'landscape');

    $filename = 'sales_report_'.$data['from'].'_to_'.$data['to'].'.pdf';

    // save log
    try {
        DB::table('reports')->insert([
            'report_type'  => 'sales',
            'generated_by' => auth()->id(),
            'generated_at' => Carbon::now(),
            'updated_at'   => Carbon::now(),
        ]);
    } catch (\Exception $e) {
        \Log::error('Failed to insert report log (sales): '.$e->getMessage());
    }

    return $pdf->download($filename);
}


    /**
     * Supplier report - use product_in as "PO" source (no avg lead days).
     *
     * PO Count = number of product_in records for supplier in period.
     * PO Total Amount = SUM(product_in.quantity * product_in.price) (falls back to inventory.price).
     */
    public function supplierReport(Request $request)
{
    $from   = $request->get('from', Carbon::now()->startOfMonth()->toDateString());
    $to     = $request->get('to', Carbon::now()->endOfMonth()->toDateString());
    $period = $request->get('period', 'monthly');

    $fromDate = Carbon::parse($from)->startOfDay();
    $toDate   = Carbon::parse($to)->endOfDay();

    /* -----------------------------
     | Suppliers
     * ----------------------------- */
    $suppliers = Schema::hasTable('suppliers')
        ? DB::table('suppliers')->select('id','name')->get()->keyBy('id')
        : collect();

    /* -----------------------------
     | Period expressions
     * ----------------------------- */
    switch ($period) {
        case 'daily':
            $labelExpr = "DATE(pi.date)";
            $groupExpr = "DATE(pi.date)";
            break;

        case 'weekly':
            $labelExpr = "ANY_VALUE(CONCAT(YEAR(pi.date), '-W', LPAD(WEEK(pi.date,1),2,'0')))";
            $groupExpr = "YEARWEEK(pi.date,1)";
            break;

        case 'yearly':
            $labelExpr = "YEAR(pi.date)";
            $groupExpr = "YEAR(pi.date)";
            break;

        case 'monthly':
        default:
            $labelExpr = "DATE_FORMAT(pi.date,'%Y-%m')";
            $groupExpr = "DATE_FORMAT(pi.date,'%Y-%m')";
            break;
    }

    /* -----------------------------
     | PRODUCT IN (supplier metrics)
     * ----------------------------- */
    $rows = collect();

    if (
        Schema::hasTable('product_in') &&
        Schema::hasTable('product_in_details')
    ) {
        $rows = DB::table('product_in as pi')
            ->join('product_in_details as pid', 'pi.id', '=', 'pid.product_in_id')
            ->leftJoin('inventory as i', 'pid.product_id', '=', 'i.id')
            ->selectRaw("
                COALESCE(pi.supplier_id, i.supplier_id) AS supplier_id,
                {$labelExpr} AS period_label,
                SUM(pid.quantity) AS total_received_qty,
                SUM(pid.quantity * pid.price) AS total_received_cost,
                COUNT(DISTINCT pi.id) AS po_count
            ")
            ->whereBetween('pi.date', [$fromDate, $toDate])
            ->groupBy(
                DB::raw("COALESCE(pi.supplier_id, i.supplier_id)"),
                DB::raw($groupExpr)
            )
            ->orderByDesc('total_received_qty')
            ->get();
    }

    /* -----------------------------
     | Aggregate per supplier
     * ----------------------------- */
    $supplierMetrics = [];

    foreach ($rows as $r) {
        $sid = $r->supplier_id ?? 0;

        if (!isset($supplierMetrics[$sid])) {
            $supplierMetrics[$sid] = [
                'supplier_id' => $sid,
                'supplier_name' => $suppliers[$sid]->name ?? ('Supplier #' . $sid),
                'total_received_qty' => 0,
                'total_received_cost' => 0,
                'po_total_amount' => 0, // ✅ ADD THIS
                'po_count' => 0,
                'period_rows' => [],
            ];
        }

        $supplierMetrics[$sid]['total_received_qty'] += (int) $r->total_received_qty;
        $supplierMetrics[$sid]['total_received_cost'] += (float) $r->total_received_cost;
        $supplierMetrics[$sid]['po_total_amount'] += (float) $r->total_received_cost; // ✅
        $supplierMetrics[$sid]['po_count'] += (int) $r->po_count;

        $supplierMetrics[$sid]['period_rows'][] = [
            'period' => $r->period_label,
            'qty' => (int) $r->total_received_qty,
            'cost' => (float) $r->total_received_cost,
            'po_count' => (int) $r->po_count,
        ];
    }

    $supplierMetrics = array_values($supplierMetrics);
    usort($supplierMetrics, fn($a, $b) =>
        $b['total_received_qty'] <=> $a['total_received_qty']
    );

    return view('reports.supplier', [
        'metrics' => $supplierMetrics,
        'from' => $from,
        'to' => $to,
        'period' => $period,
    ]);
}




    /**
     * Export supplier report as PDF
     */
    public function exportSupplier(Request $request)
{
    $view = $this->supplierReport($request);
    $data = $view->getData();

    $pdf = PDF::loadView('reports.supplier_pdf', [
        'metrics' => $data['metrics'],
        'from' => $data['from'],
        'to' => $data['to'],
        'period' => $data['period'],
    ])->setPaper('a4', 'portrait');

    $filename = 'supplier_report_'.$data['from'].'_to_'.$data['to'].'.pdf';

    // save log
    try {
        DB::table('reports')->insert([
            'report_type'  => 'supplier',
            'generated_by' => auth()->id(),
            'generated_at' => Carbon::now(),
            'updated_at'   => Carbon::now(),
        ]);
    } catch (\Exception $e) {
        \Log::error('Failed to insert report log (supplier): '.$e->getMessage());
    }

    return $pdf->download($filename);
}


    /**
     * Financial report - collects useful metrics (no COGS/expenses tables required).
     *
     * COGS = sum of net prices (price excluding VAT) for sold items
     * Gross Profit = revenue (gross, with tax) - COGS
     * The report intentionally omits unique_customers, low_stock_count, and returns_count.
     */
}