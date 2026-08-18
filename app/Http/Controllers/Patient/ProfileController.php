<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Services\CrmSyncService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ProfileController extends Controller
{
    protected CrmSyncService $crmSyncService;

    public function __construct(CrmSyncService $crmSyncService)
    {
        $this->crmSyncService = $crmSyncService;
    }

    /**
     * Show Patient Profile
     */
    public function index(): View
    {
        $patient = Auth::guard('patient')->user();
        return view('patient.profile', compact('patient'));
    }

    /**
     * Update Profile Data
     */
    public function update(Request $request)
    {
        $patient = Auth::guard('patient')->user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'national_id' => 'nullable|string|max:50',
            'date_of_birth' => 'nullable|date',
            'gender' => 'nullable|in:male,female,other',
            'blood_group' => 'nullable|string|max:10',
            'address' => 'nullable|string|max:500',
            'emergency_contact' => 'nullable|string|max:50',
            'preferred_language' => 'required|in:en,ar',
        ]);

        $patient->update($validated);

        // Sync changes to CRM
        $this->crmSyncService->pushPatientToCrm($patient);

        return redirect()->back()->with('success', __('messages.profile_updated_success'));
    }
}
