<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lead;
use App\Services\CrmSyncService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LeadController extends Controller
{
    protected CrmSyncService $crmSyncService;

    public function __construct(CrmSyncService $crmSyncService)
    {
        $this->crmSyncService = $crmSyncService;
    }

    /**
     * Display Marketing Leads Pipeline
     */
    public function index(Request $request): View
    {
        $status = $request->query('status');
        $campaign = $request->query('campaign');

        $query = Lead::with(['branch', 'doctor']);

        if ($status) {
            $query->where('status', $status);
        }
        if ($campaign) {
            $query->where('campaign_source', $campaign);
        }

        $leads = $query->orderBy('created_at', 'desc')->paginate(15);

        $counts = [
            'all' => Lead::count(),
            'new' => Lead::where('status', 'new')->count(),
            'contacted' => Lead::where('status', 'contacted')->count(),
            'qualified' => Lead::where('status', 'qualified')->count(),
            'converted' => Lead::where('status', 'converted')->count(),
        ];

        return view('admin.leads.index', compact('leads', 'counts', 'status', 'campaign'));
    }

    /**
     * Update lead pipeline status
     */
    public function updateStatus(Request $request, int $id)
    {
        $lead = Lead::findOrFail($id);

        $validated = $request->validate([
            'status' => 'required|in:new,contacted,qualified,converted,lost',
        ]);

        $lead->update(['status' => $validated['status']]);

        // Push to CRM
        $this->crmSyncService->pushLeadToCrm($lead);

        return redirect()->back()->with('success', 'Lead status updated.');
    }
}
