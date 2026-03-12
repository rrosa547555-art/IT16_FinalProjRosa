<?php

namespace App\Traits;

use App\AuditLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

trait LogsActivity
{
    /**
     * Log an activity to the audit_logs table.
     *
     * @param string      $action      created|updated|archived|unarchived|deleted|login|logout|exported|imported
     * @param string      $module      Category, Product, Inventory, User, Auth, etc.
     * @param int|null    $recordId    The ID of the affected record
     * @param string|null $description Human-readable description
     * @param array|null  $oldValues   Previous values (for updates)
     * @param array|null  $newValues   New values (for creates/updates)
     */
    protected function logActivity(
        string $action,
        string $module,
        $recordId = null,
        $description = null,
        $oldValues = null,
        $newValues = null
    ) {
        $user = Auth::user();

        AuditLog::create([
            'user_id'    => $user ? $user->id : null,
            'user_name'  => $user ? $user->name . ' (' . $user->email . ')' : 'System',
            'action'     => $action,
            'module'     => $module,
            'record_id'  => $recordId,
            'description'=> $description,
            'old_values' => $oldValues ? json_encode($oldValues) : null,
            'new_values' => $newValues ? json_encode($newValues) : null,
            'ip_address' => Request::ip(),
            'created_at' => now(),
        ]);
    }
}
