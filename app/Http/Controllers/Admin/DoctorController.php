<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\Doctor;
use App\Models\Specialization;
use App\Services\CrmSyncService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class DoctorController extends Controller
{
    protected CrmSyncService $crmSyncService;

    public function __construct(CrmSyncService $crmSyncService)
    {
        $this->crmSyncService = $crmSyncService;
    }

    /**
     * List all doctors
     */
    public function index(): View
    {
        $doctors = Doctor::with(['branch', 'specializations'])->paginate(15);
        return view('admin.doctors.index', compact('doctors'));
    }

    /**
     * Show Doctor creation form
     */
    public function create(): View
    {
        $branches = Branch::all();
        $specializations = Specialization::all();
        return view('admin.doctors.create', compact('branches', 'specializations'));
    }

    /**
     * Store new Doctor
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name_en' => 'required|string|max:255',
            'name_ar' => 'required|string|max:255',
            'title_en' => 'required|string',
            'title_ar' => 'required|string',
            'branch_id' => 'required|exists:branches,id',
            'specialization_ids' => 'required|array',
            'experience_years' => 'required|integer',
            'consultation_fee' => 'required|numeric',
            'bio_en' => 'nullable|string',
            'bio_ar' => 'nullable|string',
            'qualifications_en' => 'nullable|string',
            'qualifications_ar' => 'nullable|string',
            'certifications_en' => 'nullable|string',
            'certifications_ar' => 'nullable|string',
            'is_featured' => 'boolean',
            'is_available' => 'boolean',
        ]);

        $validated['slug'] = Str::slug($validated['name_en']) . '-' . rand(10, 99);
        $validated['crm_doctor_id'] = 'CRM-DOC-' . rand(1000, 9999);
        $validated['is_featured'] = $request->has('is_featured');
        $validated['is_available'] = $request->has('is_available');

        $doctor = Doctor::create($validated);
        $doctor->specializations()->sync($validated['specialization_ids']);

        // Sync initial schedule from CRM
        $this->crmSyncService->syncDoctorScheduleFromCrm($doctor);

        return redirect()->route('admin.doctors.index')
            ->with('success', "Dr. {$doctor->name_en} added and synced with CRM.");
    }

    /**
     * Show Doctor edit form
     */
    public function edit(int $id): View
    {
        $doctor = Doctor::with(['specializations'])->findOrFail($id);
        $branches = Branch::all();
        $specializations = Specialization::all();
        return view('admin.doctors.edit', compact('doctor', 'branches', 'specializations'));
    }

    /**
     * Update Doctor
     */
    public function update(Request $request, int $id)
    {
        $doctor = Doctor::findOrFail($id);

        $validated = $request->validate([
            'name_en' => 'required|string|max:255',
            'name_ar' => 'required|string|max:255',
            'title_en' => 'required|string',
            'title_ar' => 'required|string',
            'branch_id' => 'required|exists:branches,id',
            'specialization_ids' => 'required|array',
            'experience_years' => 'required|integer',
            'consultation_fee' => 'required|numeric',
            'bio_en' => 'nullable|string',
            'bio_ar' => 'nullable|string',
            'qualifications_en' => 'nullable|string',
            'qualifications_ar' => 'nullable|string',
            'certifications_en' => 'nullable|string',
            'certifications_ar' => 'nullable|string',
        ]);

        $validated['is_featured'] = $request->has('is_featured');
        $validated['is_available'] = $request->has('is_available');

        $doctor->update($validated);
        $doctor->specializations()->sync($validated['specialization_ids']);

        return redirect()->route('admin.doctors.index')
            ->with('success', "Doctor details updated successfully.");
    }

    /**
     * Sync doctor schedules from CRM immediately
     */
    public function syncSchedule(int $id)
    {
        $doctor = Doctor::findOrFail($id);
        $count = $this->crmSyncService->syncDoctorScheduleFromCrm($doctor);

        return redirect()->back()
            ->with('success', "Synchronized {$count} slots from Clinic CRM for Dr. {$doctor->name_en}.");
    }
}
