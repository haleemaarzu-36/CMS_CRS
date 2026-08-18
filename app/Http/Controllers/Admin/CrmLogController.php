<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\CrmSyncLog;
use App\Services\CrmSyncService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\View\View;

class CrmLogController extends Controller
{
    protected CrmSyncService $crmSyncService;

    public function __construct(CrmSyncService $crmSyncService)
    {
        $this->crmSyncService = $crmSyncService;
    }

    /**
     * Display CRM Audit Sync Logs
     */
    public function index(Request $request): View
    {
        $status = $request->query('status');
        $entityType = $request->query('entity_type');
        $direction = $request->query('direction');

        $query = CrmSyncLog::query();

        if ($status) {
            $query->where('status', $status);
        }
        if ($entityType) {
            $query->where('entity_type', $entityType);
        }
        if ($direction) {
            $query->where('direction', $direction);
        }

        $logs = $query->orderBy('created_at', 'desc')->paginate(20);

        $counts = [
            'total' => CrmSyncLog::count(),
            'success' => CrmSyncLog::where('status', 'success')->count(),
            'failed' => CrmSyncLog::where('status', 'failed')->count(),
            'inbound' => CrmSyncLog::where('direction', 'inbound')->count(),
            'outbound' => CrmSyncLog::where('direction', 'outbound')->count(),
        ];

        return view('admin.crm-logs.index', compact('logs', 'counts', 'status', 'entityType', 'direction'));
    }

    /**
     * Retry all unsynced items
     */
    public function retryAll()
    {
        Artisan::call('crm:retry-syncs');

        return redirect()->back()->with('success', 'CRM sync retry job executed.');
    }
}
