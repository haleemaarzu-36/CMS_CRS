<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Doctor;
use App\Models\Specialization;
use App\Models\Treatment;
use Illuminate\View\View;

class CampaignController extends Controller
{
    /**
     * Dedicated Campaign Landing Page: Botox Anti-Wrinkle & Aesthetics
     */
    public function botox(): View
    {
        $branches = Branch::where('is_active', true)->get();
        $doctors = Doctor::where('is_available', true)
            ->whereHas('specializations', function ($q) {
                $q->where('slug', 'like', '%aesthetic%')->orWhere('slug', 'like', '%dermatology%');
            })->take(4)->get();

        $campaignKey = 'botox';
        $treatments = Treatment::where('is_active', true)->where('name_en', 'like', '%botox%')->get();

        return view('public.campaigns.botox', compact('branches', 'doctors', 'campaignKey', 'treatments'));
    }

    /**
     * Dedicated Campaign Landing Page: Dermal Fillers & Contouring
     */
    public function fillers(): View
    {
        $branches = Branch::where('is_active', true)->get();
        $doctors = Doctor::where('is_available', true)->take(4)->get();
        $campaignKey = 'fillers';

        return view('public.campaigns.fillers', compact('branches', 'doctors', 'campaignKey'));
    }

    /**
     * Dedicated Campaign Landing Page: Skin Rejuvenation & Laser Care
     */
    public function skinRejuvenation(): View
    {
        $branches = Branch::where('is_active', true)->get();
        $doctors = Doctor::where('is_available', true)->take(4)->get();
        $campaignKey = 'skin_rejuvenation';

        return view('public.campaigns.skin-rejuvenation', compact('branches', 'doctors', 'campaignKey'));
    }

    /**
     * Dedicated Campaign Landing Page: Non-Invasive Body Contouring
     */
    public function bodyContouring(): View
    {
        $branches = Branch::where('is_active', true)->get();
        $doctors = Doctor::where('is_available', true)->take(4)->get();
        $campaignKey = 'body_contouring';

        return view('public.campaigns.body-contouring', compact('branches', 'doctors', 'campaignKey'));
    }

    /**
     * Dedicated Campaign Landing Page: Seasonal Promotions & Exclusive Packages
     */
    public function seasonalPromotions(): View
    {
        $branches = Branch::where('is_active', true)->get();
        $doctors = Doctor::where('is_available', true)->take(4)->get();
        $campaignKey = 'seasonal_promotions';

        return view('public.campaigns.seasonal-promotions', compact('branches', 'doctors', 'campaignKey'));
    }
}
