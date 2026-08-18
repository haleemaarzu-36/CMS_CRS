<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\MedicalRecord;
use App\Services\CrmSyncService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class MedicalRecordController extends Controller
{
    protected CrmSyncService $crmSyncService;

    public function __construct(CrmSyncService $crmSyncService)
    {
        $this->crmSyncService = $crmSyncService;
    }

    /**
     * Display Patient Medical Records & Document Vault
     */
    public function index(Request $request): View
    {
        $patient = Auth::guard('patient')->user();
        $type = $request->query('type');

        $query = MedicalRecord::where('patient_id', $patient->id)->with(['doctor', 'appointment']);

        if ($type && in_array($type, ['prescription', 'lab_report', 'medical_report', 'clinical_note'])) {
            $query->where('record_type', $type);
        }

        $records = $query->orderBy('record_date', 'desc')->paginate(12);

        $counts = [
            'all' => MedicalRecord::where('patient_id', $patient->id)->count(),
            'prescription' => MedicalRecord::where('patient_id', $patient->id)->where('record_type', 'prescription')->count(),
            'lab_report' => MedicalRecord::where('patient_id', $patient->id)->where('record_type', 'lab_report')->count(),
            'medical_report' => MedicalRecord::where('patient_id', $patient->id)->where('record_type', 'medical_report')->count(),
        ];

        return view('patient.medical-records.index', compact('records', 'counts', 'type'));
    }

    /**
     * Show single record detail / printable view
     */
    public function show(int $id): View
    {
        $patient = Auth::guard('patient')->user();
        $record = MedicalRecord::where('id', $id)
            ->where('patient_id', $patient->id)
            ->with(['doctor.branch', 'appointment'])
            ->firstOrFail();

        return view('patient.medical-records.show', compact('record'));
    }

    /**
     * Force synchronization with CRM to pull new lab tests/prescriptions
     */
    public function syncNow()
    {
        $patient = Auth::guard('patient')->user();
        $count = $this->crmSyncService->syncPatientMedicalRecordsFromCrm($patient);

        return redirect()->route('patient.records')
            ->with('success', "Medical records synchronized with CRM ({$count} records updated).");
    }
}
