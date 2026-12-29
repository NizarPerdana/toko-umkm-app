<?php

// Tujuan file: jejak audit (UC-60).

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminAuditLogController extends Controller
{
    /** Daftar audit dengan filter pelaku, aksi, entitas, dan tanggal. */
    public function index(Request $request): View
    {
        $filter = $request->validate(['actor' => 'nullable|integer', 'action' => 'nullable|string|max:60', 'entity' => 'nullable|string|max:60', 'from' => 'nullable|date', 'to' => 'nullable|date']);
        $logs = AuditLog::with('user')
            ->when($filter['actor'] ?? null, fn ($q, $id) => $q->where('user_id', $id))
            ->when($filter['action'] ?? null, fn ($q, $action) => $q->where('action', $action))
            ->when($filter['entity'] ?? null, fn ($q, $entity) => $q->where('auditable_type', 'like', "%{$entity}"))
            ->when($filter['from'] ?? null, fn ($q, $date) => $q->whereDate('created_at', '>=', $date))
            ->when($filter['to'] ?? null, fn ($q, $date) => $q->whereDate('created_at', '<=', $date))
            ->latest('id')->paginate(20)->withQueryString();

        return view('admin.audit-logs', ['logs' => $logs, 'actions' => AuditLog::distinct()->orderBy('action')->pluck('action')]);
    }
}
