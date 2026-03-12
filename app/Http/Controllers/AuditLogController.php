<?php

namespace App\Http\Controllers;

use App\AuditLog;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use PDF;

class AuditLogController extends Controller
{
    public function __construct()
    {
        $this->middleware('role:manager');
    }

    public function index()
    {
        $modules = AuditLog::select('module')->distinct()->orderBy('module')->pluck('module');
        $actions = AuditLog::select('action')->distinct()->orderBy('action')->pluck('action');

        return view('audit_logs.index', compact('modules', 'actions'));
    }

    public function apiAuditLogs(Request $request)
    {
        $query = AuditLog::query()->orderByDesc('created_at');

        if ($request->filled('module')) {
            $query->where('module', $request->module);
        }

        if ($request->filled('action')) {
            $query->where('action', $request->action);
        }

        if ($request->filled('from') && $request->filled('to')) {
            $query->whereBetween('created_at', [
                $request->from . ' 00:00:00',
                $request->to . ' 23:59:59',
            ]);
        }

        return DataTables::of($query)
            ->editColumn('created_at', function ($log) {
                return $log->created_at
                    ? $log->created_at->format('M d, Y h:i A')
                    : '';
            })
            ->editColumn('action', function ($log) {
                $colors = [
                    'created'    => '#00c853',
                    'updated'    => '#3e6eff',
                    'archived'   => '#ff9800',
                    'unarchived' => '#9c27b0',
                    'deleted'    => '#f44336',
                    'login'      => '#00bcd4',
                    'logout'     => '#607d8b',
                    'exported'   => '#795548',
                    'imported'   => '#ff5722',
                ];
                $color = $colors[$log->action] ?? '#757575';
                $label = ucfirst(e($log->action));
                return '<span style="background:'.$color.';color:#fff;padding:3px 10px;border-radius:12px;font-size:12px;font-weight:600;">'.$label.'</span>';
            })
            ->editColumn('module', function ($log) {
                return '<strong>' . e($log->module) . '</strong>';
            })
            ->addColumn('details', function ($log) {
                $btn = '<button class="btn btn-xs btn-default view-details" '
                     . 'data-description="' . e($log->description) . '" '
                     . 'data-old=\'' . e($log->old_values) . '\' '
                     . 'data-new=\'' . e($log->new_values) . '\' '
                     . 'data-ip="' . e($log->ip_address) . '">'
                     . '<i class="fa fa-eye"></i> View</button>';
                return $btn;
            })
            ->rawColumns(['action', 'module', 'details'])
            ->make(true);
    }

    public function exportPdf(Request $request)
    {
        $query = AuditLog::query()->orderByDesc('created_at');

        if ($request->filled('module')) {
            $query->where('module', $request->module);
        }
        if ($request->filled('action')) {
            $query->where('action', $request->action);
        }
        if ($request->filled('from') && $request->filled('to')) {
            $query->whereBetween('created_at', [
                $request->from . ' 00:00:00',
                $request->to . ' 23:59:59',
            ]);
        }

        $logs = $query->limit(500)->get();

        $company = [
            'name' => 'Laptop Factory',
            'logo' => public_path('assets/img/Ryoshka Logo.jfif'),
        ];

        $generatedAt = now()->toDateTimeString();
        $preparedBy = auth()->user()
            ? auth()->user()->name . ' - ' . auth()->user()->email
            : '';

        $pdf = PDF::loadView('audit_logs.pdf', compact('logs', 'company', 'generatedAt', 'preparedBy'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('audit_logs_' . now()->format('Ymd_His') . '.pdf');
    }
}
