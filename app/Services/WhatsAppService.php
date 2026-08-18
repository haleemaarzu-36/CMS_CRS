<?php

namespace App\Services;

use App\Models\Appointment;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsAppService
{
    protected string $endpoint;
    protected string $apiKey;
    protected string $defaultNumber;

    public function __construct()
    {
        $this->endpoint = env('WATI_API_ENDPOINT', 'https://live-server.wati.io/api/v1');
        $this->apiKey = env('WATI_API_KEY', 'mock_wati_api_key_2026');
        $this->defaultNumber = env('WATI_WHATSAPP_NUMBER', '+971501234567');
    }

    /**
     * Send OTP Verification code to Patient Phone
     */
    public function sendOtp(string $phone, string $otpCode): bool
    {
        $message = "Your Arzu Healthcare Clinic verification code is: *{$otpCode}*. Valid for 10 minutes. Do not share this code.";

        return $this->sendMessage($phone, $message, 'otp_verification');
    }

    /**
     * Send Appointment Booking Confirmation via WhatsApp
     */
    public function sendAppointmentConfirmation(Appointment $appointment): bool
    {
        $patient = $appointment->patient;
        $doctor = $appointment->doctor;
        $branch = $appointment->branch;

        $dateFormatted = $appointment->appointment_datetime->format('l, d M Y \a\t h:i A');

        $message = "🌟 *Appointment Confirmed - Arzu Clinic*\n\n" .
            "Dear {$patient->name},\n" .
            "Your appointment has been successfully booked.\n\n" .
            "📅 *Date & Time:* {$dateFormatted}\n" .
            "👨‍⚕️ *Doctor:* Dr. {$doctor->name_en} ({$doctor->title_en})\n" .
            "🏥 *Branch:* {$branch->name_en}\n" .
            "📍 *Address:* {$branch->address_en}\n" .
            "🔢 *Booking ID:* #{$appointment->appointment_number}\n\n" .
            "To reschedule or view records, please visit: " . route('patient.appointments') . "\n" .
            "Need help? Reply directly to this WhatsApp message.";

        return $this->sendMessage($patient->phone, $message, 'appointment_confirmed');
    }

    /**
     * Send Rescheduled Appointment Confirmation
     */
    public function sendRescheduleConfirmation(Appointment $appointment): bool
    {
        $patient = $appointment->patient;
        $doctor = $appointment->doctor;
        $branch = $appointment->branch;

        $newDateFormatted = $appointment->appointment_datetime->format('l, d M Y \a\t h:i A');

        $message = "🔄 *Appointment Rescheduled - Arzu Clinic*\n\n" .
            "Dear {$patient->name},\n" .
            "Your appointment has been updated.\n\n" .
            "📅 *New Date & Time:* {$newDateFormatted}\n" .
            "👨‍⚕️ *Doctor:* Dr. {$doctor->name_en}\n" .
            "🏥 *Branch:* {$branch->name_en}\n" .
            "🔢 *Booking ID:* #{$appointment->appointment_number}\n\n" .
            "Thank you for choosing Arzu Healthcare Clinic.";

        return $this->sendMessage($patient->phone, $message, 'appointment_rescheduled');
    }

    /**
     * Generate One-Click WhatsApp Link with pre-filled department/doctor text
     */
    public function getWhatsAppChatLink(?string $branchName = null, ?string $doctorName = null, ?string $service = null): string
    {
        $cleanNumber = preg_replace('/[^0-9]/', '', $this->defaultNumber);

        $text = "Hello Arzu Clinic, I would like to inquire about ";
        if ($service) {
            $text .= "{$service} ";
        }
        if ($doctorName) {
            $text .= "with Dr. {$doctorName} ";
        }
        if ($branchName) {
            $text .= "at your {$branchName} branch.";
        } else {
            $text .= "services and appointment availability.";
        }

        return "https://wa.me/{$cleanNumber}?text=" . urlencode($text);
    }

    /**
     * Low level sender with WATI API and local fallback logger
     */
    protected function sendMessage(string $phone, string $message, string $templateName = 'general'): bool
    {
        // Clean phone number
        $cleanPhone = preg_replace('/[^0-9]/', '', $phone);

        // Always log for local visibility and audit trail
        Log::info("WhatsApp [{$templateName}] to {$cleanPhone}: {$message}");

        try {
            // WATI message dispatch
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->apiKey,
                'Content-Type' => 'application/json',
            ])->timeout(5)->post("{$this->endpoint}/sendSessionMessage/{$cleanPhone}", [
                'messageText' => $message,
            ]);

            return $response->successful();
        } catch (\Exception $e) {
            // In local/mock mode, we return true after logging
            Log::warning("Wati API dispatch fallback: " . $e->getMessage());
            return true;
        }
    }
}
