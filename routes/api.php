<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CrmWebhookController;
use App\Http\Controllers\Api\MockCrmController;
use App\Http\Controllers\AppointmentBookingController;
use App\Http\Controllers\CallLogController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// Public API endpoints for frontend ajax
Route::get('/doctors/{doctorId}/available-slots', [AppointmentBookingController::class, 'getAvailableSlots'])->name('api.doctor.slots');
Route::post('/track-call', [CallLogController::class, 'store'])->name('api.call.track');

// Webhook endpoint for inbound updates from the Clinic CRM (Single Source of Truth)
Route::post('/crm/webhook', [CrmWebhookController::class, 'handleWebhook'])->name('api.crm.webhook');

// Mock CRM API Endpoints (Simulates external clinic CRM server for local dev & testing)
Route::prefix('mock-crm')->group(function () {
    Route::get('/doctors', [MockCrmController::class, 'getDoctors']);
    Route::get('/doctors/{crmDoctorId}/schedules', [MockCrmController::class, 'getDoctorSchedules']);
    Route::get('/doctors/{crmDoctorId}/slots', [MockCrmController::class, 'getDoctorSlots']);
    Route::post('/appointments', [MockCrmController::class, 'createAppointment']);
    Route::put('/appointments/{crmAppointmentId}', [MockCrmController::class, 'updateAppointment']);
    Route::post('/patients', [MockCrmController::class, 'syncPatient']);
    Route::get('/patients/{crmPatientId}/records', [MockCrmController::class, 'getPatientRecords']);
    Route::get('/patients/{crmPatientId}/invoices', [MockCrmController::class, 'getPatientInvoices']);
    Route::post('/leads', [MockCrmController::class, 'createLead']);
    Route::post('/simulate-trigger-webhook', [MockCrmController::class, 'triggerWebhookEvent']);
});
