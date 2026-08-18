<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use App\Services\CrmSyncService;
use Illuminate\Http\Request;

class LeadController extends Controller
{
    protected CrmSyncService $crmSyncService;

    public function __construct(CrmSyncService $crmSyncService)
    {
        $this->crmSyncService = $crmSyncService;
    }

    /**
     * Store lead inquiry from landing pages or contact form
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:30',
            'email' => 'nullable|email|max:255',
            'service_interested' => 'nullable|string|max:255',
            'campaign_source' => 'nullable|string|max:100',
            'branch_id' => 'nullable|exists:branches,id',
            'doctor_id' => 'nullable|exists:doctors,id',
            'message' => 'nullable|string|max:1000',
        ]);

        $lead = Lead::create([
            'name' => $validated['name'],
            'phone' => $validated['phone'],
            'email' => $validated['email'] ?? null,
            'service_interested' => $validated['service_interested'] ?? 'General Consultation',
            'campaign_source' => $validated['campaign_source'] ?? 'website_contact',
            'branch_id' => $validated['branch_id'] ?? null,
            'doctor_id' => $validated['doctor_id'] ?? null,
            'message' => $validated['message'] ?? null,
            'status' => 'new',
        ]);

        // Push lead to Clinic CRM (Single Source of Truth)
        $this->crmSyncService->pushLeadToCrm($lead);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => __('messages.lead_submitted_success'),
                'lead_id' => $lead->id,
            ]);
        }

        return redirect()->back()->with('success', __('messages.lead_submitted_success'));
    }
}
