<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use Illuminate\Http\Request;

class AdminAuditLogController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $module = $request->input('module');

        $logs = AuditLog::with('admin')
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {

                    $q->whereHas('admin', function ($admin) use ($search) {
                        $admin->where(
                            'nama',
                            'like',
                            '%' . $search . '%'
                        );
                    })
                    ->orWhere('action', 'like', '%' . $search . '%')
                    ->orWhere('description', 'like', '%' . $search . '%');

                });
            })
            ->when($module, function ($query) use ($module) {
                $query->where('module', $module);
            })
            ->latest()
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        $totalLogs = AuditLog::count();

        $todayLogs = AuditLog::whereDate(
            'created_at', today()
        )->count();

        $bookLogs = AuditLog::where('module', 'Buku')->count();

        $loanLogs = AuditLog::where('module', 'Peminjaman')->count();

        return view('admin.audit-logs.index', compact(
            'logs',
            'search',
            'module',
            'totalLogs',
            'todayLogs',
            'bookLogs',
            'loanLogs'
        ));
    }
}