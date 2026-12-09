<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use Illuminate\Http\Request;

class AuditLogController extends Controller
{
    public function index(Request $request)
    {
        $query = AuditLog::latest();

        // Filter berdasarkan Action
        if ($request->filled('action')) {
            $query->where('action', $request->action);
        }
        // Filter berdasarkan Module
        if ($request->filled('module')) {
            $query->where('module', $request->module);
        }
        // Filter berdasarkan User
        if ($request->filled('user')) {
            $query->where('user', 'like', '%' . $request->user . '%');
        }
        // Filter berdasarkan Tanggal
        if ($request->filled('date')) {
            $query->whereDate('created_at', $request->date);
        }

        $logs = $query->paginate(20)->withQueryString();

        return view('admin.audit-logs.index', compact('logs'));
    }
}