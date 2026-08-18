<?php

namespace App\Http\Controllers;

use App\Models\AvailabilitySlot;
use App\Models\Branch;
use App\Models\Doctor;
use App\Models\Specialization;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DoctorController extends Controller
{
    /**
     * Doctor directory with search and filtering
     */
    public function index(Request $request): View
    {
        $specialtySlug = $request->query('specialty');
        $branchSlug = $request->query('branch');
        $search = $request->query('q');

        $query = Doctor::where('is_available', true)
            ->with(['branch', 'specializations']);

        if ($specialtySlug) {
            $query->whereHas('specializations', function ($q) use ($specialtySlug) {
                $q->where('slug', $specialtySlug);
            });
        }

        if ($branchSlug) {
            $query->whereHas('branch', function ($q) use ($branchSlug) {
                $q->where('slug', $branchSlug);
            });
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name_en', 'like', "%{$search}%")
                    ->orWhere('name_ar', 'like', "%{$search}%")
                    ->orWhere('qualifications_en', 'like', "%{$search}%")
                    ->orWhere('qualifications_ar', 'like', "%{$search}%");
            });
        }

        $doctors = $query->orderBy('is_featured', 'desc')->paginate(12);
        $specializations = Specialization::where('is_active', true)->get();
        $branches = Branch::where('is_active', true)->get();

        return view('public.doctors.index', compact('doctors', 'specializations', 'branches', 'specialtySlug', 'branchSlug', 'search'));
    }

    /**
     * Doctor profile details page
     */
    public function show(string $slug): View
    {
        $doctor = Doctor::where('slug', $slug)
            ->with(['branch', 'specializations', 'schedules'])
            ->firstOrFail();

        // Get upcoming available slots for this doctor
        $today = Carbon::today()->format('Y-m-d');
        $nextWeek = Carbon::today()->addDays(7)->format('Y-m-d');

        $availableSlots = AvailabilitySlot::where('doctor_id', $doctor->id)
            ->whereBetween('slot_date', [$today, $nextWeek])
            ->where('is_booked', false)
            ->where('status', 'available')
            ->orderBy('slot_date')
            ->orderBy('start_time')
            ->get()
            ->groupBy(function ($slot) {
                return $slot->slot_date->format('Y-m-d');
            });

        return view('public.doctors.show', compact('doctor', 'availableSlots'));
    }
}
