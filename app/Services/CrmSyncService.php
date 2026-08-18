<?php

namespace App\Services;

use App\Models\Appointment;
use App\Models\AvailabilitySlot;
use App\Models\Branch;
use App\Models\CrmSyncLog;
use App\Models\Doctor;
use App\Models\DoctorSchedule;
use App\Models\Invoice;
use App\Models\Lead;
use App\Models\MedicalRecord;
use App\Models\Patient;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class CrmSyncService
{
    protected string $baseUrl;
    protected string $apiKey;

    public function __construct()
    {
        $this->baseUrl = config('services.crm.base_url', env('CRM_API_BASE_URL', url('/api/mock-crm')));
        $this->apiKey = config('services.crm.api_key', env('CRM_API_KEY', 'csm_crm_secret_key_2026'));
    }

    /**
     * Push new appointment to CRM (Single Source of Truth)
     */
    public function pushAppointmentToCrm(Appointment $appointment): bool
    {
        $payload = [
            'local_appointment_id' => $appointment->id,
            'appointment_number' => $appointment->appointment_number,
            'crm_patient_id' => $appointment->patient->crm_patient_id ?? null,
            'patient_name' => $appointment->patient->name,
            'patient_phone' => $appointment->patient->phone,
            'patient_email' => $appointment->patient->email,
            'crm_doctor_id' => $appointment->doctor->crm_doctor_id ?? null,
            'doctor_name' => $appointment->doctor->name_en,
            'crm_branch_id' => $appointment->branch->crm_branch_id ?? null,
            'branch_name' => $appointment->branch->name_en,
            'treatment_name' => $appointment->treatment?->name_en,
            'appointment_datetime' => $appointment->appointment_datetime->toIso8601String(),
            'duration_minutes' => $appointment->duration_minutes,
            'status' => $appointment->status,
            'consultation_fee' => $appointment->consultation_fee,
            'payment_status' => $appointment->payment_status,
            'payment_method' => $appointment->payment_method,
            'patient_notes' => $appointment->patient_notes,
        ];

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->apiKey,
                'Accept' => 'application/json',
            ])->timeout(10)->post("{$this->baseUrl}/appointments", $payload);

            $data = $response->json();
            $isSuccess = $response->successful() && ($data['success'] ?? false);

            CrmSyncLog::record(
                entityType: 'appointment',
                entityId: (string) $appointment->id,
                action: 'push_create',
                direction: 'outbound',
                status: $isSuccess ? 'success' : 'failed',
                requestPayload: $payload,
                responsePayload: $data,
                errorMessage: $isSuccess ? null : ($data['message'] ?? 'CRM HTTP Error'),
                httpStatus: $response->status()
            );

            if ($isSuccess && !empty($data['crm_appointment_id'])) {
                $appointment->update([
                    'crm_appointment_id' => $data['crm_appointment_id'],
                    'synced_at' => now(),
                ]);
                return true;
            }

            return false;
        } catch (\Exception $e) {
            Log::error('CRM pushAppointmentToCrm Exception: ' . $e->getMessage());

            CrmSyncLog::record(
                entityType: 'appointment',
                entityId: (string) $appointment->id,
                action: 'push_create',
                direction: 'outbound',
                status: 'failed',
                requestPayload: $payload,
                errorMessage: $e->getMessage(),
                httpStatus: 500
            );

            return false;
        }
    }

    /**
     * Update appointment in CRM (reschedule or cancellation)
     */
    public function updateAppointmentInCrm(Appointment $appointment, string $action): bool
    {
        $payload = [
            'crm_appointment_id' => $appointment->crm_appointment_id,
            'local_appointment_id' => $appointment->id,
            'action' => $action, // reschedule, cancel, status_change
            'status' => $appointment->status,
            'appointment_datetime' => $appointment->appointment_datetime->toIso8601String(),
            'cancellation_reason' => $appointment->cancellation_reason,
            'rescheduled_from' => $appointment->rescheduled_from?->toIso8601String(),
            'notes' => $appointment->patient_notes,
        ];

        try {
            $crmId = $appointment->crm_appointment_id ?: 'local-' . $appointment->id;
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->apiKey,
                'Accept' => 'application/json',
            ])->timeout(10)->put("{$this->baseUrl}/appointments/{$crmId}", $payload);

            $data = $response->json();
            $isSuccess = $response->successful();

            CrmSyncLog::record(
                entityType: 'appointment',
                entityId: (string) $appointment->id,
                action: 'push_update_' . $action,
                direction: 'outbound',
                status: $isSuccess ? 'success' : 'failed',
                requestPayload: $payload,
                responsePayload: $data,
                errorMessage: $isSuccess ? null : ($data['message'] ?? 'CRM update failed'),
                httpStatus: $response->status()
            );

            if ($isSuccess) {
                $appointment->update(['synced_at' => now()]);
                return true;
            }

            return false;
        } catch (\Exception $e) {
            Log::error('CRM updateAppointmentInCrm Exception: ' . $e->getMessage());

            CrmSyncLog::record(
                entityType: 'appointment',
                entityId: (string) $appointment->id,
                action: 'push_update_' . $action,
                direction: 'outbound',
                status: 'failed',
                requestPayload: $payload,
                errorMessage: $e->getMessage(),
                httpStatus: 500
            );

            return false;
        }
    }

    /**
     * Push Patient Profile to CRM
     */
    public function pushPatientToCrm(Patient $patient): bool
    {
        $payload = [
            'local_patient_id' => $patient->id,
            'name' => $patient->name,
            'phone' => $patient->phone,
            'email' => $patient->email,
            'national_id' => $patient->national_id,
            'date_of_birth' => $patient->date_of_birth?->format('Y-m-d'),
            'gender' => $patient->gender,
            'blood_group' => $patient->blood_group,
            'address' => $patient->address,
            'emergency_contact' => $patient->emergency_contact,
        ];

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->apiKey,
                'Accept' => 'application/json',
            ])->timeout(10)->post("{$this->baseUrl}/patients", $payload);

            $data = $response->json();
            $isSuccess = $response->successful() && ($data['success'] ?? false);

            CrmSyncLog::record(
                entityType: 'patient',
                entityId: (string) $patient->id,
                action: 'push_patient',
                direction: 'outbound',
                status: $isSuccess ? 'success' : 'failed',
                requestPayload: $payload,
                responsePayload: $data,
                errorMessage: $isSuccess ? null : ($data['message'] ?? 'CRM Patient Sync failed'),
                httpStatus: $response->status()
            );

            if ($isSuccess && !empty($data['crm_patient_id'])) {
                $patient->update([
                    'crm_patient_id' => $data['crm_patient_id'],
                    'synced_at' => now(),
                ]);
                return true;
            }

            return false;
        } catch (\Exception $e) {
            Log::error('CRM pushPatientToCrm Exception: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Push marketing lead to CRM
     */
    public function pushLeadToCrm(Lead $lead): bool
    {
        $payload = [
            'local_lead_id' => $lead->id,
            'name' => $lead->name,
            'phone' => $lead->phone,
            'email' => $lead->email,
            'service_interested' => $lead->service_interested,
            'campaign_source' => $lead->campaign_source,
            'branch_name' => $lead->branch?->name_en,
            'message' => $lead->message,
            'status' => $lead->status,
        ];

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->apiKey,
                'Accept' => 'application/json',
            ])->timeout(10)->post("{$this->baseUrl}/leads", $payload);

            $data = $response->json();
            $isSuccess = $response->successful();

            CrmSyncLog::record(
                entityType: 'lead',
                entityId: (string) $lead->id,
                action: 'push_lead',
                direction: 'outbound',
                status: $isSuccess ? 'success' : 'failed',
                requestPayload: $payload,
                responsePayload: $data,
                httpStatus: $response->status()
            );

            if ($isSuccess && !empty($data['crm_lead_id'])) {
                $lead->update([
                    'crm_lead_id' => $data['crm_lead_id'],
                    'synced_at' => now(),
                ]);
                return true;
            }

            return false;
        } catch (\Exception $e) {
            Log::error('CRM pushLeadToCrm Exception: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Pull / Synchronize Doctor Schedules and Availability from CRM
     */
    public function syncDoctorScheduleFromCrm(Doctor $doctor, ?string $fromDate = null, ?string $toDate = null): int
    {
        $crmDoctorId = $doctor->crm_doctor_id ?: 'doc-' . $doctor->id;
        $fromDate = $fromDate ?: Carbon::today()->format('Y-m-d');
        $toDate = $toDate ?: Carbon::today()->addDays(14)->format('Y-m-d');

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->apiKey,
                'Accept' => 'application/json',
            ])->timeout(10)->get("{$this->baseUrl}/doctors/{$crmDoctorId}/slots", [
                'from_date' => $fromDate,
                'to_date' => $toDate,
                'branch_id' => $doctor->branch?->crm_branch_id,
            ]);

            if (!$response->successful()) {
                CrmSyncLog::record(
                    entityType: 'doctor_schedule',
                    entityId: (string) $doctor->id,
                    action: 'sync_slots',
                    direction: 'inbound',
                    status: 'failed',
                    errorMessage: 'Failed to fetch slots from CRM: HTTP ' . $response->status(),
                    httpStatus: $response->status()
                );
                return 0;
            }

            $slotsData = $response->json()['slots'] ?? [];
            $syncedCount = 0;

            foreach ($slotsData as $slot) {
                AvailabilitySlot::updateOrCreate(
                    [
                        'doctor_id' => $doctor->id,
                        'slot_date' => $slot['slot_date'],
                        'start_time' => $slot['start_time'],
                    ],
                    [
                        'branch_id' => $doctor->branch_id ?: Branch::first()?->id ?: 1,
                        'end_time' => $slot['end_time'],
                        'is_booked' => $slot['is_booked'] ?? false,
                        'is_emergency' => $slot['is_emergency'] ?? false,
                        'status' => $slot['status'] ?? 'available',
                        'crm_slot_id' => $slot['crm_slot_id'] ?? null,
                        'synced_at' => now(),
                    ]
                );
                $syncedCount++;
            }

            $doctor->update(['synced_at' => now()]);

            CrmSyncLog::record(
                entityType: 'doctor_schedule',
                entityId: (string) $doctor->id,
                action: 'sync_slots',
                direction: 'inbound',
                status: 'success',
                responsePayload: ['synced_slots_count' => $syncedCount],
                httpStatus: 200
            );

            return $syncedCount;
        } catch (\Exception $e) {
            Log::error("syncDoctorScheduleFromCrm Exception for Doctor {$doctor->id}: " . $e->getMessage());

            CrmSyncLog::record(
                entityType: 'doctor_schedule',
                entityId: (string) $doctor->id,
                action: 'sync_slots',
                direction: 'inbound',
                status: 'failed',
                errorMessage: $e->getMessage(),
                httpStatus: 500
            );

            return 0;
        }
    }

    /**
     * Pull Patient Medical Records from CRM
     */
    public function syncPatientMedicalRecordsFromCrm(Patient $patient): int
    {
        $crmPatientId = $patient->crm_patient_id ?: 'pat-' . $patient->id;

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->apiKey,
                'Accept' => 'application/json',
            ])->timeout(10)->get("{$this->baseUrl}/patients/{$crmPatientId}/records");

            if (!$response->successful()) {
                return 0;
            }

            $records = $response->json()['records'] ?? [];
            $count = 0;

            foreach ($records as $item) {
                $doctor = Doctor::where('crm_doctor_id', $item['crm_doctor_id'] ?? null)->first();

                MedicalRecord::updateOrCreate(
                    [
                        'patient_id' => $patient->id,
                        'crm_record_id' => $item['crm_record_id'] ?? 'crm-rec-' . uniqid(),
                    ],
                    [
                        'doctor_id' => $doctor?->id,
                        'record_type' => $item['record_type'] ?? 'prescription',
                        'title' => $item['title'] ?? 'Medical Consultation',
                        'record_date' => $item['record_date'] ?? date('Y-m-d'),
                        'diagnosis' => $item['diagnosis'] ?? null,
                        'prescription_details' => $item['prescription_details'] ?? null,
                        'lab_results' => $item['lab_results'] ?? null,
                        'doctor_notes' => $item['doctor_notes'] ?? null,
                        'file_path' => $item['file_path'] ?? null,
                        'synced_at' => now(),
                    ]
                );
                $count++;
            }

            return $count;
        } catch (\Exception $e) {
            Log::error('syncPatientMedicalRecordsFromCrm Exception: ' . $e->getMessage());
            return 0;
        }
    }

    /**
     * Pull Patient Invoices & Billing from CRM
     */
    public function syncPatientInvoicesFromCrm(Patient $patient): int
    {
        $crmPatientId = $patient->crm_patient_id ?: 'pat-' . $patient->id;

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->apiKey,
                'Accept' => 'application/json',
            ])->timeout(10)->get("{$this->baseUrl}/patients/{$crmPatientId}/invoices");

            if (!$response->successful()) {
                return 0;
            }

            $invoices = $response->json()['invoices'] ?? [];
            $count = 0;

            foreach ($invoices as $inv) {
                Invoice::updateOrCreate(
                    [
                        'patient_id' => $patient->id,
                        'invoice_number' => $inv['invoice_number'],
                    ],
                    [
                        'invoice_date' => $inv['invoice_date'] ?? date('Y-m-d'),
                        'subtotal' => $inv['subtotal'] ?? $inv['total_amount'],
                        'tax' => $inv['tax'] ?? 0,
                        'discount' => $inv['discount'] ?? 0,
                        'total_amount' => $inv['total_amount'],
                        'status' => $inv['status'] ?? 'paid',
                        'payment_method' => $inv['payment_method'] ?? 'card',
                        'paid_at' => !empty($inv['paid_at']) ? Carbon::parse($inv['paid_at']) : null,
                        'items_summary' => $inv['items_summary'] ?? 'Consultation & Treatment',
                        'crm_invoice_id' => $inv['crm_invoice_id'] ?? null,
                        'synced_at' => now(),
                    ]
                );
                $count++;
            }

            return $count;
        } catch (\Exception $e) {
            Log::error('syncPatientInvoicesFromCrm Exception: ' . $e->getMessage());
            return 0;
        }
    }
}
