<?php
namespace App\Helpers;

use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

class AuditLogger {
    public static function log($action, $module, $recordId, $description) {
        AuditLog::create([
            'user' => Auth::user()->name ?? 'Guest',
            'role' => Auth::user()->role ?? 'guest',
            'action' => strtoupper($action),
            'module' => $module,
            'record_id' => $recordId,
            'description' => $description,
            'ip_address' => Request::ip(),
        ]);
    }
}