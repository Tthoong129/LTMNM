<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AuditLog;
use App\Models\User;

class AuditLogController extends Controller
{
    /**
     * Tra cứu Nhật ký hoạt động hệ thống (Audit Log)
     */
    public function index(Request $request)
    {
        $action = $request->query('action');
        $module = $request->query('module');
        $userId = $request->query('user_id');

        $query = AuditLog::with('user')->latest('id');

        if ($action) {
            $query->where('action', $action);
        }
        if ($module) {
            $query->where('module', $module);
        }
        if ($userId) {
            $query->where('user_id', $userId);
        }

        $logs = $query->paginate(20)->withQueryString();
        $users = User::orderBy('name')->get();
        $modules = AuditLog::select('module')->distinct()->pluck('module');
        $actions = AuditLog::select('action')->distinct()->pluck('action');

        return view('audit_logs.index', compact('logs', 'users', 'modules', 'actions', 'action', 'module', 'userId'));
    }
}
