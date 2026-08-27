<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use App\Services\CrmSyncService;
use App\Services\WhatsAppService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\View\View;

class AuthController extends Controller
{
    protected WhatsAppService $whatsAppService;
    protected CrmSyncService $crmSyncService;

    public function __construct(WhatsAppService $whatsAppService, CrmSyncService $crmSyncService)
    {
        $this->whatsAppService = $whatsAppService;
        $this->crmSyncService = $crmSyncService;
    }

    /**
     * Show Patient Phone Entry Form
     */
    public function showLoginForm(Request $request): \Illuminate\View\View|\Illuminate\Http\RedirectResponse
    {
        if ($request->has('redirect')) {
            Session::put('patient_auth_redirect', $request->query('redirect'));
        }

        if (Auth::guard('patient')->check()) {
            $redirect = Session::pull('patient_auth_redirect');
            if ($redirect === 'book-appointment' || $redirect === 'booking') {
                return redirect()->route('booking.index');
            }
            return redirect()->route('patient.dashboard');
        }

        return view('patient.auth.login');
    }

    /**
     * Send OTP verification code to patient's mobile number
     */
    public function sendOtp(Request $request)
    {
        $validated = $request->validate([
            'phone' => 'required|string|min:8|max:20',
        ]);

        $cleanPhone = trim($validated['phone']);

        // Find or create patient record
        $patient = Patient::firstOrCreate(
            ['phone' => $cleanPhone],
            [
                'name' => 'Patient ' . substr($cleanPhone, -4),
                'preferred_language' => app()->getLocale(),
            ]
        );

        // Generate 6-digit OTP
        $otp = (string) rand(100000, 999999);
        $expiresAt = Carbon::now()->addMinutes(10);

        $patient->update([
            'otp_code' => $otp,
            'otp_expires_at' => $expiresAt,
        ]);

        // Send OTP via WhatsApp / SMS
        $this->whatsAppService->sendOtp($cleanPhone, $otp);

        Session::put('patient_auth_phone', $cleanPhone);

        return redirect()->route('patient.verify')
            ->with('success', __('messages.otp_sent_success', ['code' => $otp]));
    }

    /**
     * Show OTP Verification Form
     */
    public function showVerifyForm(): \Illuminate\View\View|\Illuminate\Http\RedirectResponse
    {
        $phone = Session::get('patient_auth_phone');
        if (!$phone) {
            return redirect()->route('patient.login');
        }

        $patient = Patient::where('phone', $phone)->first();
        $demoOtp = $patient?->otp_code;

        return view('patient.auth.verify-otp', compact('phone', 'demoOtp'));
    }

    /**
     * Verify OTP and Login
     */
    public function verifyOtp(Request $request)
    {
        $validated = $request->validate([
            'phone' => 'required|string',
            'otp' => 'required|string|size:6',
        ]);

        $patient = Patient::where('phone', $validated['phone'])->first();

        if (!$patient || $patient->otp_code !== $validated['otp'] || Carbon::now()->gt($patient->otp_expires_at)) {
            return redirect()->back()->withInput()->with('error', __('messages.otp_invalid'));
        }

        // Clear OTP and mark phone verified
        $patient->update([
            'otp_code' => null,
            'otp_expires_at' => null,
            'is_phone_verified' => true,
        ]);

        // Log in with patient guard
        Auth::guard('patient')->login($patient, true);
        Session::forget('patient_auth_phone');

        // Sync with CRM in background
        $this->crmSyncService->pushPatientToCrm($patient);

        $redirect = Session::pull('patient_auth_redirect');
        if ($redirect) {
            if (filter_var($redirect, FILTER_VALIDATE_URL) || str_starts_with($redirect, '/')) {
                return redirect()->to($redirect)
                    ->with('success', __('messages.welcome_patient') . ', ' . $patient->name . '! You can now proceed with your booking.');
            }
            if ($redirect === 'book-appointment' || $redirect === 'booking') {
                return redirect()->route('booking.index')
                    ->with('success', __('messages.welcome_patient') . ', ' . $patient->name . '! You can now proceed with your booking.');
            }
        }

        return redirect()->route('patient.dashboard')
            ->with('success', __('messages.welcome_patient') . ', ' . $patient->name);
    }

    /**
     * Patient Logout
     */
    public function logout(Request $request)
    {
        Auth::guard('patient')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('patient.login')
            ->with('success', 'You have been safely logged out.');
    }
}
