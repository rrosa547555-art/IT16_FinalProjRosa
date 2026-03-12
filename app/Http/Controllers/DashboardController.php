<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\User;
use App\Inventory;
use App\ProductOut;
use App\ProductIn;
use App\Returns;
use App\Supplier;
use App\Customer;
use App\StockOut;


class DashboardController extends Controller
{
    public function index(Request $request)
    {
        /* ================= BASIC COUNTS ================= */

        $totalUsers = User::count();
        $totalInventoryItems = Inventory::count();
        $totalOrders = ProductOut::count();
        $returnsCount = Returns::count();
        $totalSuppliers = Supplier::count();

        /* ================= THIS MONTH ================= */

        $salesThisMonth = ProductOut::whereYear('date', now()->year)
            ->whereMonth('date', now()->month)
            ->count();

        $lowStockCount = Inventory::whereBetween('quantity', [1, 5])->count();
        $noStockCount = Inventory::where('quantity', 0)->count();

        $stockMovementsThisMonth =
            ProductOut::whereYear('date', now()->year)
                ->whereMonth('date', now()->month)
                ->count()
            +
            Returns::whereYear('date', now()->year)
                ->whereMonth('date', now()->month)
                ->count();

        /* ================= ROLE-SPECIFIC ================= */

        $totalCustomers = Customer::count();
        $availableProducts = Inventory::where('quantity', '>', 0)->count();

        $stockIns = ProductIn::count();
        $salesStockOuts  = ProductOut::count();
$manualStockOuts = StockOut::count();

$stockOuts = $salesStockOuts + $manualStockOuts;


        /* ================= LAST 6 MONTHS LABELS ================= */

        $months = [];
        for ($i = 5; $i >= 0; $i--) {
            $months[] = Carbon::now()->subMonths($i)->format('M Y');
        }

        $startWindow = Carbon::now()->startOfMonth()->subMonths(5);
        $endWindow   = Carbon::now()->endOfMonth();

        /* ================= SALES GROUPED ================= */

        $salesGroupRows = ProductOut::select(
                DB::raw('YEAR(date) as y'),
                DB::raw('MONTH(date) as m'),
                DB::raw('COUNT(*) as total')
            )
            ->whereBetween('date', [$startWindow, $endWindow])
            ->groupBy(DB::raw('YEAR(date)'), DB::raw('MONTH(date)'))
            ->orderBy(DB::raw('YEAR(date)'))
            ->orderBy(DB::raw('MONTH(date)'))
            ->get();

        $salesGroup = [];
        foreach ($salesGroupRows as $r) {
            $label = Carbon::createFromDate($r->y, $r->m, 1)->format('M Y');
            $salesGroup[$label] = (int) $r->total;
        }

        /* ================= RETURNS GROUPED ================= */

        $returnsGroupRows = Returns::select(
                DB::raw('YEAR(date) as y'),
                DB::raw('MONTH(date) as m'),
                DB::raw('COUNT(*) as total')
            )
            ->whereBetween('date', [$startWindow, $endWindow])
            ->groupBy(DB::raw('YEAR(date)'), DB::raw('MONTH(date)'))
            ->orderBy(DB::raw('YEAR(date)'))
            ->orderBy(DB::raw('MONTH(date)'))
            ->get();

        $returnsGroup = [];
        foreach ($returnsGroupRows as $r) {
            $label = Carbon::createFromDate($r->y, $r->m, 1)->format('M Y');
            $returnsGroup[$label] = (int) $r->total;
        }

        /* ================= MAP DATA ================= */

        $salesCounts = [];
        $returnsCounts = [];

        foreach ($months as $m) {
            $salesCounts[] = $salesGroup[$m] ?? 0;
            $returnsCounts[] = $returnsGroup[$m] ?? 0;
        }

        /* ================= LOW / NO STOCK ================= */

        $lowStockItems = Inventory::with('supplier')
    ->whereBetween('quantity', [1, 5])
    ->orderBy('quantity', 'asc')
    ->paginate(5, ['*'], 'low_page');




        $noStockItems = Inventory::with('supplier')
    ->where('quantity', 0)
    ->orderBy('name', 'asc')
    ->paginate(5, ['*'], 'low_page');




        return view('dashboard.index', compact(
            'totalUsers',
            'totalInventoryItems',
            'totalOrders',
            'returnsCount',
            'salesThisMonth',
            'lowStockCount',
            'noStockCount',
            'stockMovementsThisMonth',
            'months',
            'salesCounts',
            'returnsCounts',
            'lowStockItems',
            'noStockItems',
            'totalSuppliers',
            'totalCustomers',
            'availableProducts',
            'stockIns',
            'stockOuts'
        ));
    }
}
