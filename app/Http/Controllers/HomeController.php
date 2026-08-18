<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Doctor;
use App\Models\PageContent;
use App\Models\Specialization;
use App\Models\Treatment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Homepage with hero, quick booking bar, featured doctors, treatments & why choose us
     */
    public function index(): View
    {
        $branches = Branch::where('is_active', true)->get();
        $specializations = Specialization::where('is_active', true)->withCount('doctors')->get();
        $featuredDoctors = Doctor::where('is_available', true)
            ->where('is_featured', true)
            ->with(['branch', 'specializations'])
            ->take(6)
            ->get();

        if ($featuredDoctors->isEmpty()) {
            $featuredDoctors = Doctor::where('is_available', true)
                ->with(['branch', 'specializations'])
                ->take(6)
                ->get();
        }

        $featuredTreatments = Treatment::where('is_active', true)
            ->where('is_featured', true)
            ->with('specialization')
            ->take(6)
            ->get();

        $stats = [
            'patients' => '15,000+',
            'doctors' => Doctor::where('is_available', true)->count() ?: 12,
            'branches' => Branch::where('is_active', true)->count() ?: 3,
            'treatments' => '45,000+',
        ];

        return view('public.home', compact('branches', 'specializations', 'featuredDoctors', 'featuredTreatments', 'stats'));
    }

    /**
     * About Us Page
     */
    public function about(): View
    {
        $branches = Branch::where('is_active', true)->get();
        $specialistsCount = Doctor::where('is_available', true)->count();
        return view('public.about', compact('branches', 'specialistsCount'));
    }

    /**
     * Treatments & Services Catalog Page
     */
    public function treatments(Request $request): View
    {
        $selectedSpecialty = $request->query('specialty');
        $query = Treatment::where('is_active', true)->with('specialization');

        if ($selectedSpecialty) {
            $query->whereHas('specialization', function ($q) use ($selectedSpecialty) {
                $q->where('slug', $selectedSpecialty);
            });
        }

        $treatments = $query->paginate(9);
        $specializations = Specialization::where('is_active', true)->get();

        return view('public.treatments.index', compact('treatments', 'specializations', 'selectedSpecialty'));
    }

    /**
     * Specializations Directory
     */
    public function specializations(): View
    {
        $specializations = Specialization::where('is_active', true)
            ->withCount(['doctors', 'treatments'])
            ->get();

        return view('public.specializations.index', compact('specializations'));
    }

    /**
     * Branches Directory & Interactive Map Page
     */
    public function branches(): View
    {
        $branches = Branch::where('is_active', true)->with('doctors')->get();
        return view('public.branches.index', compact('branches'));
    }

    /**
     * Contact Us Page
     */
    public function contact(): View
    {
        $branches = Branch::where('is_active', true)->get();
        return view('public.contact', compact('branches'));
    }

    /**
     * Frequently Asked Questions Page
     */
    public function faq(): View
    {
        return view('public.faq');
    }

    /**
     * Blog / Health Articles Page
     */
    public function blog(): View
    {
        return view('public.blog.index');
    }

    /**
     * Privacy Policy & Terms Page
     */
    public function terms(): View
    {
        return view('public.terms');
    }

    /**
     * Language Switcher route
     */
    public function switchLanguage(string $lang)
    {
        if (in_array($lang, ['en', 'ar'])) {
            Session::put('locale', $lang);
        }
        return redirect()->back();
    }
}
