<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\AvailabilitySlot;
use App\Models\CrmSyncLog;
use App\Models\Doctor;
use App\Models\Invoice;
use App\Models\MedicalRecord;
use App\Models\Patient;
use App\Services\CrmSyncService;
use App\Services\WhatsAppService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class CrmWebhookController extends Controller
{
    protected CrmSyncService $crmSyncService;
    protected WhatsAppService $whatsAppService;

    public function __construct(CrmSyncService $crmSyncService, WhatsAppService $whatsAppService)
    {
        $this->crmSyncService = $crmSyncService;
        $this->whatsAppService = $whatsAppService;
    }

    /**
     * Handle incoming webhooks sent by the Clinic CRM System
     */
    public function handleWebhook(Request $request): JsonResponse
    {
        $payload = $request->all();
        $event = $request->input('event') ?? $request->input('action') ?? 'unknown';

        Log::info("CRM Webhook Received: Event [{$event}]", ['payload' => $payload]);

        CrmSyncLog::record(
            entityType: 'webhook',
            entityId: $payload['data']['crm_appointment_id'] ?? $payload['data']['crm_doctor_id'] ?? null,
            action: $event,
            direction: 'inbound',
            status: 'pending',
            requestPayload: $payload
        );

        try {
            switch ($event) {
                case 'doctor.schedule.updated':
                case 'doctor.availability.changed':
                    $crmDoctorId = $payload['data']['crm_doctor_id'] ?? null;
                    if ($crmDoctorId) {
                        $doctor = Doctor::where('crm_doctor_id', $crmDoctorId)->first();
                        if ($doctor) {
                            $this->crmSyncService->syncDoctorScheduleFromCrm($doctor);
                        }
                    }
                    break;

                case 'appointment.status.changed':
                case 'appointment.status_updated':
                case 'appointment.cancelled':
                case 'appointment.rescheduled':
                    $crmAppointmentId = $payload['data']['crm_appointment_id'] ?? null;
                    $aptNumber = $payload['data']['appointment_number'] ?? null;
                    
                    $appointment = null;
                    if ($crmAppointmentId) {
                        $appointment = Appointment::where('crm_appointment_id', $crmAppointmentId)->first();
                    }
                    if (!$appointment && $aptNumber) {
                        $appointment = Appointment::where('appointment_number', $aptNumber)->first();
                    }

                    if ($appointment) {
                        $newStatus = $payload['data']['status'] ?? 'confirmed';
                        $appointment->status = $newStatus;

                        if (!empty($payload['data']['appointment_datetime'])) {
                            $appointment->rescheduled_from = $appointment->appointment_datetime;
                            $appointment->appointment_datetime = Carbon::parse($payload['data']['appointment_datetime']);
                        }
                        if (!empty($payload['data']['doctor_notes'])) {
                            $appointment->doctor_notes = $payload['data']['doctor_notes'];
                        }
                        if (!empty($payload['data']['cancellation_reason'])) {
                            $appointment->cancellation_reason = $payload['data']['cancellation_reason'];
                        }
                        $appointment->synced_at = now();
                        $appointment->save();

                        // Trigger WhatsApp update if rescheduled
                        if ($newStatus === 'rescheduled') {
                            $this->whatsAppService->sendRescheduleConfirmation($appointment);
                        }
                    }
                    break;

                case 'medical_record.uploaded':
                    $crmPatientId = $payload['data']['crm_patient_id'] ?? null;
                    if ($crmPatientId) {
                        $patient = Patient::where('crm_patient_id', $crmPatientId)->first();
                        if ($patient) {
                            $this->crmSyncService->syncPatientMedicalRecordsFromCrm($patient);
                        }
                    }
                    break;

                case 'invoice.issued':
                case 'invoice.payment_received':
                    $crmPatientId = $payload['data']['crm_patient_id'] ?? null;
                    if ($crmPatientId) {
                        $patient = Patient::where('crm_patient_id', $crmPatientId)->first();
                        if ($patient) {
                            $this->crmSyncService->syncPatientInvoicesFromCrm($patient);
                        }
                    }
                    break;

                default:
                    Log::info("Unhandled CRM Webhook Event: {$event}");
                    break;
            }

            CrmSyncLog::record(
                entityType: 'webhook',
                entityId: $payload['data']['crm_appointment_id'] ?? null,
                action: $event,
                direction: 'inbound',
                status: 'success',
                responsePayload: ['status' => 'processed', 'event' => $event]
            );

            return response()->json([
                'success' => true,
                'message' => 'CRM Webhook successfully processed',
                'event' => $event,
            ]);
        } catch (\Exception $e) {
            Log::error('CRM Webhook Processing Exception: ' . $e->getMessage());

            CrmSyncLog::record(
                entityType: 'webhook',
                entityId: null,
                action: $event,
                direction: 'inbound',
                status: 'failed',
                errorMessage: $e->getMessage()
            );

            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
