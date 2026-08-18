<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\User;
use App\Models\Patient;
use App\Models\Doctor;
use App\Models\Branch;
use App\Models\Appointment;
use App\Models\Invoice;
use App\Models\MedicalRecord;
use App\Models\Lead;
use App\Models\AvailabilitySlot;
use Carbon\Carbon;

class ClinicSystemTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    /**
     * Test public home page and multilingual localization.
     */
    public function test_public_home_page_loads_in_english_and_arabic(): void
    {
        $responseEn = $this->get('/');
        $responseEn->assertStatus(200);
        $responseEn->assertSee('Arzu Clinic');

        // Test language switch to Arabic
        $responseAr = $this->get('/lang/ar');
        $responseAr->assertRedirect();
        
        $responseArHome = $this->withSession(['locale' => 'ar'])->get('/');
        $responseArHome->assertStatus(200);
        $responseArHome->assertSee('عيادة آرزو');
    }

    /**
     * Test public doctors directory and doctor profile.
     */
    public function test_public_doctors_directory_and_show(): void
    {
        $response = $this->get('/doctors');
        $response->assertStatus(200);
        $response->assertSee('Specialists');

        $doctor = Doctor::first();
        $this->assertNotNull($doctor);

        $responseDoc = $this->get('/doctors/' . $doctor->slug);
        $responseDoc->assertStatus(200);
        $responseDoc->assertSee($doctor->name_en);
    }

    /**
     * Test marketing campaign pages and lead capture.
     */
    public function test_campaign_pages_and_lead_submission(): void
    {
        $responseBotox = $this->get('/campaigns/botox');
        $responseBotox->assertStatus(200);
        $responseBotox->assertSee('Botox');

        $responseLead = $this->post('/lead/submit', [
            'name' => 'Sara Test Lead',
            'phone' => '+971500001122',
            'email' => 'sara@example.com',
            'campaign_source' => 'campaign_botox',
            'service_interested' => 'Botox Anti-Wrinkle Treatment',
            'message' => 'Interested in weekend promotional booking',
        ]);

        $responseLead->assertRedirect();
        $responseLead->assertSessionHas('success');

        $this->assertDatabaseHas('leads', [
            'phone' => '+971500001122',
            'name' => 'Sara Test Lead',
        ]);
    }

    /**
     * Test appointment booking wizard and real-time CRM slot availability.
     */
    public function test_appointment_booking_flow(): void
    {
        $doctor = Doctor::first();
        $this->assertNotNull($doctor);

        // Check available slots API
        $responseSlots = $this->getJson("/api/doctors/{$doctor->id}/available-slots?date=" . Carbon::today()->format('Y-m-d'));
        $responseSlots->assertStatus(200);
        $responseSlots->assertJsonStructure(['success', 'doctor', 'date', 'slots']);

        // Submit new appointment
        $bookingData = [
            'doctor_id' => $doctor->id,
            'branch_id' => $doctor->branch_id,
            'patient_name' => 'Omar Test Patient',
            'patient_phone' => '+971509998877',
            'patient_email' => 'omar.test@example.com',
            'slot_date' => Carbon::today()->addDays(3)->format('Y-m-d'),
            'slot_time' => '11:00:00',
            'patient_notes' => 'Consultation for skin glow treatment',
            'payment_method' => 'clinic_counter',
        ];

        $responseBooking = $this->post('/book-appointment/submit', $bookingData);
        $responseBooking->assertRedirect();

        $this->assertDatabaseHas('patients', [
            'phone' => '+971509998877',
            'name' => 'Omar Test Patient',
        ]);

        $this->assertDatabaseHas('appointments', [
            'doctor_id' => $doctor->id,
            'patient_notes' => 'Consultation for skin glow treatment',
        ]);
    }

    /**
     * Test patient OTP authentication and patient portal dashboard access.
     */
    public function test_patient_otp_authentication_and_portal(): void
    {
        $patient = Patient::first();
        $this->assertNotNull($patient);

        // Send OTP
        $responseSendOtp = $this->post('/patient/send-otp', ['phone' => $patient->phone]);
        $responseSendOtp->assertRedirect('/patient/verify');

        // Verify OTP
        $patient->refresh();
        $otp = $patient->otp_code ?: '123456';

        $responseVerify = $this->post('/patient/verify-otp', [
            'phone' => $patient->phone,
            'otp' => $otp,
        ]);
        $responseVerify->assertRedirect('/patient/dashboard');

        // Access patient dashboard
        $responseDashboard = $this->actingAs($patient, 'patient')->get('/patient/dashboard');
        $responseDashboard->assertStatus(200);
        $responseDashboard->assertSee($patient->name);

        // Access medical records
        $responseRecords = $this->actingAs($patient, 'patient')->get('/patient/records');
        $responseRecords->assertStatus(200);

        // Access invoices
        $responseInvoices = $this->actingAs($patient, 'patient')->get('/patient/invoices');
        $responseInvoices->assertStatus(200);
    }

    /**
     * Test Admin Login and Admin Panel Dashboard & Controls.
     */
    public function test_admin_portal_access_and_operations(): void
    {
        $admin = User::first();
        $this->assertNotNull($admin);

        // Admin login
        $responseLogin = $this->post('/admin/login/submit', [
            'email' => 'admin@arzuclinic.com',
            'password' => 'admin123456',
        ]);
        $responseLogin->assertRedirect('/admin/dashboard');

        // Admin dashboard
        $responseDashboard = $this->actingAs($admin)->get('/admin/dashboard');
        $responseDashboard->assertStatus(200);
        $responseDashboard->assertSee('Clinical Operations');

        // Admin doctors roster
        $responseDoctors = $this->actingAs($admin)->get('/admin/doctors');
        $responseDoctors->assertStatus(200);

        // Admin appointments master
        $responseAppointments = $this->actingAs($admin)->get('/admin/appointments');
        $responseAppointments->assertStatus(200);

        // Admin patients directory
        $responsePatients = $this->actingAs($admin)->get('/admin/patients');
        $responsePatients->assertStatus(200);

        // Admin CRM audit logs
        $responseCrmLogs = $this->actingAs($admin)->get('/admin/crm-logs');
        $responseCrmLogs->assertStatus(200);
    }

    /**
     * Test CRM Inbound Webhook event processing.
     */
    public function test_crm_inbound_webhook_handling(): void
    {
        $appointment = Appointment::first();
        $this->assertNotNull($appointment);

        $payload = [
            'event' => 'appointment.status_updated',
            'timestamp' => now()->toISOString(),
            'data' => [
                'crm_appointment_id' => $appointment->crm_appointment_id ?: 'CRM-APT-7001',
                'appointment_number' => $appointment->appointment_number,
                'status' => 'completed',
                'doctor_notes' => 'CRM sync test: Consultation completed successfully.',
            ],
        ];

        $response = $this->postJson('/api/crm/webhook', $payload);
        $response->assertStatus(200);
        $response->assertJson(['success' => true]);

        $appointment->refresh();
        $this->assertEquals('completed', $appointment->status);
        $this->assertEquals('CRM sync test: Consultation completed successfully.', $appointment->doctor_notes);
    }
}
