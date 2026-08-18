<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AvailabilitySlot;
use App\Models\Branch;
use App\Models\Doctor;
use App\Services\CrmSyncService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ScheduleController extends Controller
{
    protected CrmSyncService $crmSyncService;

    public function __construct(CrmSyncService $crmSyncService)
    {
        $this->crmSyncService = $crmSyncService;
    }

    /**
     * Display Weekly Schedule Master View
     */
    public function index(Request $request): View
    {
        $selectedDoctorId = $request->query('doctor_id', Doctor::first()?->id);
        $selectedDate = $request->query('date', Carbon::today()->format('Y-m-d'));

        $doctors = Doctor::where('is_available', true)->get();
        $selectedDoctor = Doctor::with('branch')->find($selectedDoctorId);

        $slots = [];
        if ($selectedDoctor) {
            $slots = AvailabilitySlot::where('doctor_id', $selectedDoctor->id)
                ->where('slot_date', $selectedDate)
                ->orderBy('start_time')
                ->get();
        }

        return view('admin.schedules.index', compact('doctors', 'selectedDoctor', 'selectedDate', 'slots'));
    }

    /**
     * Generate custom availability slot
     */
    public function storeSlot(Request $request)
    {
        $validated = $request->validate([
            'doctor_id' => 'required|exists:doctors,id',
            'slot_date' => 'required|date',
            'start_time' => 'required',
            'end_time' => 'required',
            'is_emergency' => 'boolean',
        ]);

        $doctor = Doctor::findOrFail($validated['doctor_id']);

        AvailabilitySlot::create([
            'doctor_id' => $doctor->id,
            'branch_id' => $doctor->branch_id ?: 1,
            'slot_date' => $validated['slot_date'],
            'start_time' => $validated['start_time'],
            'end_time' => $validated['end_time'],
            'is_emergency' => $request->has('is_emergency'),
            'status' => 'available',
            'crm_slot_id' => 'MANUAL-SLOT-' . rand(1000, 9999),
        ]);

        return redirect()->back()->with('success', 'Custom slot created.');
    }

    /**
     * Toggle slot status (block / unblock)
     */
    public function toggleSlot(int $id)
    {
        $slot = AvailabilitySlot::findOrFail($id);
        $slot->is_booked = !$slot->is_booked;
        $slot->status = $slot->is_booked ? 'blocked' : 'available';
        $slot->save();

        return redirect()->back()->with('success', 'Slot status updated.');
    }
}
