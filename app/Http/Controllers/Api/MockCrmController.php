<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class MockCrmController extends Controller
{
    /**
     * Simulate CRM Doctor list
     */
    public function getDoctors(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'source' => 'Clinic Management System (CRM)',
            'doctors' => [
                [
                    'crm_doctor_id' => 'crm-doc-101',
                    'name_en' => 'Dr. Layla Al-Mansoor',
                    'name_ar' => 'د. ليلى المنصور',
                    'specialties' => ['Dermatology', 'Aesthetic Medicine', 'Laser Surgery'],
                    'crm_branch_id' => 'crm-br-dubai-main',
                    'status' => 'active',
                ],
                [
                    'crm_doctor_id' => 'crm-doc-102',
                    'name_en' => 'Dr. Kareem Zaid',
                    'name_ar' => 'د. كريم زيد',
                    'specialties' => ['Plastic Surgery', 'Facial Contouring', 'Anti-Aging'],
                    'crm_branch_id' => 'crm-br-jumeirah',
                    'status' => 'active',
                ],
                [
                    'crm_doctor_id' => 'crm-doc-103',
                    'name_en' => 'Dr. Sarah Mitchell',
                    'name_ar' => 'د. سارة ميتشيل',
                    'specialties' => ['Cosmetic Dermatology', 'Skin Rejuvenation'],
                    'crm_branch_id' => 'crm-br-abu-dhabi',
                    'status' => 'active',
                ],
            ]
        ]);
    }

    /**
     * Simulate CRM Doctor Availability Slots
     */
    public function getDoctorSlots(Request $request, string $crmDoctorId): JsonResponse
    {
        $fromDate = $request->query('from_date', Carbon::today()->format('Y-m-d'));
        $toDate = $request->query('to_date', Carbon::today()->addDays(14)->format('Y-m-d'));

        $slots = [];
        $start = Carbon::parse($fromDate);
        $end = Carbon::parse($toDate);

        $times = ['09:00:00', '09:30:00', '10:00:00', '10:30:00', '11:00:00', '11:30:00', '14:00:00', '14:30:00', '15:00:00', '15:30:00', '16:00:00', '16:30:00', '17:00:00'];

        while ($start->lte($end)) {
            // Skip Sundays for clinic off-day if desired, or generate slots for all days
            if ($start->dayOfWeek !== Carbon::FRIDAY) {
                foreach ($times as $index => $time) {
                    // Make some slots booked for realistic simulation
                    $isBooked = ($start->isToday() && $index < 3) || ($start->day % 3 === 0 && $index === 2);
                    $startTime = Carbon::parse($time);
                    $endTime = $startTime->copy()->addMinutes(30);

                    $slots[] = [
                        'crm_slot_id' => 'slot-' . $crmDoctorId . '-' . $start->format('Ymd') . '-' . str_replace(':', '', $time),
                        'crm_doctor_id' => $crmDoctorId,
                        'slot_date' => $start->format('Y-m-d'),
                        'start_time' => $time,
                        'end_time' => $endTime->format('H:i:s'),
                        'is_booked' => $isBooked,
                        'is_emergency' => ($index === count($times) - 1),
                        'status' => $isBooked ? 'booked' : 'available',
                    ];
                }
            }
            $start->addDay();
        }

        return response()->json([
            'success' => true,
            'source' => 'Clinic Management CRM',
            'crm_doctor_id' => $crmDoctorId,
            'from_date' => $fromDate,
            'to_date' => $toDate,
            'total_slots' => count($slots),
            'slots' => $slots,
        ]);
    }

    /**
     * Simulate CRM Appointment Creation
     */
    public function createAppointment(Request $request): JsonResponse
    {
        $crmAppointmentId = 'CRM-APT-' . strtoupper(Str::random(8));

        return response()->json([
            'success' => true,
            'message' => 'Appointment successfully registered in Clinic Management CRM (Single Source of Truth)',
            'crm_appointment_id' => $crmAppointmentId,
            'status' => 'confirmed',
            'registered_at' => now()->toIso8601String(),
            'crm_sync_timestamp' => now()->timestamp,
        ], 201);
    }

    /**
     * Simulate CRM Appointment Update (Reschedule / Cancel)
     */
    public function updateAppointment(Request $request, string $crmAppointmentId): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => "Appointment {$crmAppointmentId} successfully updated in CRM",
            'crm_appointment_id' => $crmAppointmentId,
            'action' => $request->input('action', 'status_change'),
            'updated_status' => $request->input('status', 'rescheduled'),
            'updated_at' => now()->toIso8601String(),
        ]);
    }

    /**
     * Simulate CRM Patient Registration / Sync
     */
    public function syncPatient(Request $request): JsonResponse
    {
        $crmPatientId = 'CRM-PAT-' . rand(10000, 99999);

        return response()->json([
            'success' => true,
            'message' => 'Patient master record synchronized with CRM',
            'crm_patient_id' => $crmPatientId,
            'phone' => $request->input('phone'),
        ]);
    }

    /**
     * Simulate CRM Medical Records Query
     */
    public function getPatientRecords(string $crmPatientId): JsonResponse
    {
        return response()->json([
            'success' => true,
            'crm_patient_id' => $crmPatientId,
            'records' => [
                [
                    'crm_record_id' => 'CRM-REC-8801',
                    'record_type' => 'prescription',
                    'title' => 'Post-Treatment Skin Care Routine',
                    'record_date' => Carbon::now()->subDays(5)->format('Y-m-d'),
                    'diagnosis' => 'Dermal Hydration & Mild Hyperpigmentation',
                    'prescription_details' => "1. Gentle Hydrating Cleanser (Morning & Night)\n2. Hyaluronic Acid 2% Serum (Twice daily)\n3. Broad Spectrum SPF 50+ Sunscreen (Every 3 hours)\n4. Tretinoin 0.025% Cream (Night only, alternate days)",
                    'doctor_notes' => 'Patient advised to avoid direct sun exposure for 7 days post-treatment. Follow-up in 4 weeks.',
                    'crm_doctor_id' => 'crm-doc-101',
                ],
                [
                    'crm_record_id' => 'CRM-REC-8802',
                    'record_type' => 'lab_report',
                    'title' => 'Comprehensive Skin Allergy & Vitamin D3 Panel',
                    'record_date' => Carbon::now()->subDays(20)->format('Y-m-d'),
                    'diagnosis' => 'Normal profile, Vitamin D slightly suboptimal',
                    'lab_results' => "Serum Vitamin D3: 28.4 ng/mL (Optimal: 30-100 ng/mL)\nTotal IgE: 42 IU/mL (Normal)\nCBC & Platelets: Normal Range",
                    'doctor_notes' => 'Recommended Vitamin D3 50,000 IU supplement once weekly for 8 weeks.',
                    'crm_doctor_id' => 'crm-doc-102',
                ],
            ]
        ]);
    }

    /**
     * Simulate CRM Invoices Query
     */
    public function getPatientInvoices(string $crmPatientId): JsonResponse
    {
        return response()->json([
            'success' => true,
            'crm_patient_id' => $crmPatientId,
            'invoices' => [
                [
                    'crm_invoice_id' => 'CRM-INV-4401',
                    'invoice_number' => 'INV-2026-0044',
                    'invoice_date' => Carbon::now()->subDays(5)->format('Y-m-d'),
                    'subtotal' => 450.00,
                    'tax' => 22.50,
                    'discount' => 50.00,
                    'total_amount' => 422.50,
                    'status' => 'paid',
                    'payment_method' => 'card',
                    'paid_at' => Carbon::now()->subDays(5)->format('Y-m-d H:i:s'),
                    'items_summary' => 'Dermatology Consultation + Hydrafacial Deluxe Session',
                ]
            ]
        ]);
    }

    /**
     * Simulate CRM Lead Ingestion
     */
    public function createLead(Request $request): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => 'Marketing lead successfully queued into CRM Lead Pipeline',
            'crm_lead_id' => 'CRM-LEAD-' . rand(50000, 99999),
            'received_at' => now()->toIso8601String(),
        ]);
    }

    /**
     * Utility endpoint to trigger a simulated webhook to the local website/portal
     */
    public function triggerWebhookEvent(Request $request): JsonResponse
    {
        $event = $request->input('event', 'doctor.schedule.updated');
        $payload = $request->input('payload', [
            'event' => $event,
            'timestamp' => now()->toIso8601String(),
            'data' => [
                'crm_doctor_id' => 'crm-doc-101',
                'notice' => 'Doctor schedule updated from CRM front desk',
            ]
        ]);

        try {
            $response = Http::withHeaders([
                'X-CRM-Signature' => hash_hmac('sha256', json_encode($payload), env('CRM_WEBHOOK_SECRET', 'crm_webhook_signature_secret')),
            ])->post(url('/api/crm/webhook'), $payload);

            return response()->json([
                'success' => true,
                'message' => 'Simulated CRM webhook dispatched',
                'webhook_response' => $response->json(),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
