<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\MedicalRecord;
use App\Models\Patient;
use App\Services\CrmSyncService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PatientController extends Controller
{
    protected CrmSyncService $crmSyncService;

    public function __construct(CrmSyncService $crmSyncService)
    {
        $this->crmSyncService = $crmSyncService;
    }

    /**
     * Patient Directory
     */
    public function index(Request $request): View
    {
        $search = $request->query('q');
        $query = Patient::withCount(['appointments', 'medicalRecords', 'invoices']);

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('national_id', 'like', "%{$search}%");
            });
        }

        $patients = $query->orderBy('created_at', 'desc')->paginate(15);

        return view('admin.patients.index', compact('patients', 'search'));
    }

    /**
     * Show single patient clinical record
     */
    public function show(int $id): View
    {
        $patient = Patient::with(['appointments.doctor', 'medicalRecords.doctor', 'invoices.payments'])
            ->findOrFail($id);

        $doctors = Doctor::where('is_available', true)->get();

        return view('admin.patients.show', compact('patient', 'doctors'));
    }

    /**
     * Add manual medical record / prescription / lab result
     */
    public function storeMedicalRecord(Request $request, int $patientId)
    {
        $patient = Patient::findOrFail($patientId);

        $validated = $request->validate([
            'record_type' => 'required|in:prescription,lab_report,medical_report,clinical_note',
            'title' => 'required|string|max:255',
            'record_date' => 'required|date',
            'doctor_id' => 'nullable|exists:doctors,id',
            'diagnosis' => 'nullable|string',
            'prescription_details' => 'nullable|string',
            'lab_results' => 'nullable|string',
            'doctor_notes' => 'nullable|string',
        ]);

        $record = MedicalRecord::create([
            'patient_id' => $patient->id,
            'doctor_id' => $validated['doctor_id'] ?? null,
            'record_type' => $validated['record_type'],
            'title' => $validated['title'],
            'record_date' => $validated['record_date'],
            'diagnosis' => $validated['diagnosis'] ?? null,
            'prescription_details' => $validated['prescription_details'] ?? null,
            'lab_results' => $validated['lab_results'] ?? null,
            'doctor_notes' => $validated['doctor_notes'] ?? null,
            'crm_record_id' => 'MANUAL-REC-' . rand(1000, 9999),
            'synced_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Medical document added to patient record.');
    }
}
