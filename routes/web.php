<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\AppointmentBookingController;
use App\Http\Controllers\CampaignController;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\Patient\AuthController as PatientAuthController;
use App\Http\Controllers\Patient\DashboardController as PatientDashboardController;
use App\Http\Controllers\Patient\AppointmentController as PatientAppointmentController;
use App\Http\Controllers\Patient\MedicalRecordController as PatientMedicalRecordController;
use App\Http\Controllers\Patient\InvoiceController as PatientInvoiceController;
use App\Http\Controllers\Patient\ProfileController as PatientProfileController;
use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\DoctorController as AdminDoctorController;
use App\Http\Controllers\Admin\ScheduleController as AdminScheduleController;
use App\Http\Controllers\Admin\AppointmentController as AdminAppointmentController;
use App\Http\Controllers\Admin\PatientController as AdminPatientController;
use App\Http\Controllers\Admin\InvoiceController as AdminInvoiceController;
use App\Http\Controllers\Admin\LeadController as AdminLeadController;
use App\Http\Controllers\Admin\ContentController as AdminContentController;
use App\Http\Controllers\Admin\CrmLogController as AdminCrmLogController;

/*
|--------------------------------------------------------------------------
| Public Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/doctors', [DoctorController::class, 'index'])->name('doctors.index');
Route::get('/doctors/{slug}', [DoctorController::class, 'show'])->name('doctors.show');
Route::get('/treatments', [HomeController::class, 'treatments'])->name('treatments.index');
Route::get('/specializations', [HomeController::class, 'specializations'])->name('specializations.index');
Route::get('/branches', [HomeController::class, 'branches'])->name('branches.index');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::get('/faq', [HomeController::class, 'faq'])->name('faq');
Route::get('/blog', [HomeController::class, 'blog'])->name('blog.index');
Route::get('/terms', [HomeController::class, 'terms'])->name('terms');
Route::get('/lang/{lang}', [HomeController::class, 'switchLanguage'])->name('lang.switch');

// Interactive Appointment Booking Engine
Route::get('/book-appointment', [AppointmentBookingController::class, 'index'])->name('booking.index');
Route::post('/book-appointment/submit', [AppointmentBookingController::class, 'store'])->name('booking.store');
Route::get('/booking/confirmation/{appointmentNumber}', [AppointmentBookingController::class, 'confirmation'])->name('booking.confirmation');
Route::post('/booking/waitlist', [AppointmentBookingController::class, 'joinWaitlist'])->name('booking.waitlist');

// Marketing Campaign Landing Pages
Route::prefix('campaigns')->name('campaigns.')->group(function () {
    Route::get('/botox', [CampaignController::class, 'botox'])->name('botox');
    Route::get('/fillers', [CampaignController::class, 'fillers'])->name('fillers');
    Route::get('/skin-rejuvenation', [CampaignController::class, 'skinRejuvenation'])->name('skin_rejuvenation');
    Route::get('/body-contouring', [CampaignController::class, 'bodyContouring'])->name('body_contouring');
    Route::get('/seasonal-promotions', [CampaignController::class, 'seasonalPromotions'])->name('promotions');
});

// Lead Submission
Route::post('/lead/submit', [LeadController::class, 'store'])->name('lead.submit');

/*
|--------------------------------------------------------------------------
| Patient Portal Routes
|--------------------------------------------------------------------------
*/

Route::prefix('patient')->name('patient.')->group(function () {
    // Guest OTP Auth routes
    Route::get('/login', [PatientAuthController::class, 'showLoginForm'])->name('login');
    Route::post('/send-otp', [PatientAuthController::class, 'sendOtp'])->name('send_otp');
    Route::get('/verify', [PatientAuthController::class, 'showVerifyForm'])->name('verify');
    Route::post('/verify-otp', [PatientAuthController::class, 'verifyOtp'])->name('verify_otp');
    Route::post('/logout', [PatientAuthController::class, 'logout'])->name('logout');

    // Authenticated Patient Portal
    Route::middleware('auth.patient')->group(function () {
        Route::get('/dashboard', [PatientDashboardController::class, 'index'])->name('dashboard');
        
        // Appointments
        Route::get('/appointments', [PatientAppointmentController::class, 'index'])->name('appointments');
        Route::post('/appointments/{id}/reschedule', [PatientAppointmentController::class, 'reschedule'])->name('appointments.reschedule');
        Route::post('/appointments/{id}/cancel', [PatientAppointmentController::class, 'cancel'])->name('appointments.cancel');

        // Medical Records & Document Vault
        Route::get('/records', [PatientMedicalRecordController::class, 'index'])->name('records');
        Route::get('/records/{id}', [PatientMedicalRecordController::class, 'show'])->name('records.show');
        Route::post('/records/sync-now', [PatientMedicalRecordController::class, 'syncNow'])->name('records.sync_now');

        // Invoices & Billing
        Route::get('/invoices', [PatientInvoiceController::class, 'index'])->name('invoices');
        Route::get('/invoices/{id}', [PatientInvoiceController::class, 'show'])->name('invoices.show');
        Route::post('/invoices/{id}/pay', [PatientInvoiceController::class, 'pay'])->name('invoices.pay');

        // Profile
        Route::get('/profile', [PatientProfileController::class, 'index'])->name('profile');
        Route::post('/profile/update', [PatientProfileController::class, 'update'])->name('profile.update');
    });
});

/*
|--------------------------------------------------------------------------
| Admin Portal Routes
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->name('admin.')->group(function () {
    // Guest Admin Auth routes
    Route::get('/login', [AdminAuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login/submit', [AdminAuthController::class, 'login'])->name('login.submit');
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

    // Authenticated Admin routes
    Route::middleware('auth.admin')->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        // Doctors Management
        Route::get('/doctors', [AdminDoctorController::class, 'index'])->name('doctors.index');
        Route::get('/doctors/create', [AdminDoctorController::class, 'create'])->name('doctors.create');
        Route::post('/doctors/store', [AdminDoctorController::class, 'store'])->name('doctors.store');
        Route::get('/doctors/{id}/edit', [AdminDoctorController::class, 'edit'])->name('doctors.edit');
        Route::post('/doctors/{id}/update', [AdminDoctorController::class, 'update'])->name('doctors.update');
        Route::post('/doctors/{id}/sync-schedule', [AdminDoctorController::class, 'syncSchedule'])->name('doctors.sync_schedule');

        // Schedule & Availability Management
        Route::get('/schedules', [AdminScheduleController::class, 'index'])->name('schedules.index');
        Route::post('/schedules/store-slot', [AdminScheduleController::class, 'storeSlot'])->name('schedules.store_slot');
        Route::post('/schedules/slots/{id}/toggle', [AdminScheduleController::class, 'toggleSlot'])->name('schedules.toggle_slot');

        // Appointments Master Calendar
        Route::get('/appointments', [AdminAppointmentController::class, 'index'])->name('appointments.index');
        Route::get('/appointments/{id}', [AdminAppointmentController::class, 'show'])->name('appointments.show');
        Route::post('/appointments/{id}/update-status', [AdminAppointmentController::class, 'updateStatus'])->name('appointments.update_status');
        Route::post('/appointments/{id}/push-crm', [AdminAppointmentController::class, 'pushToCrm'])->name('appointments.push_crm');

        // Patients Directory & Records
        Route::get('/patients', [AdminPatientController::class, 'index'])->name('patients.index');
        Route::get('/patients/{id}', [AdminPatientController::class, 'show'])->name('patients.show');
        Route::post('/patients/{id}/records/store', [AdminPatientController::class, 'storeMedicalRecord'])->name('patients.store_record');

        // Invoices & Billing
        Route::get('/invoices', [AdminInvoiceController::class, 'index'])->name('invoices.index');
        Route::post('/invoices/{id}/mark-paid', [AdminInvoiceController::class, 'markAsPaid'])->name('invoices.mark_paid');

        // Leads Pipeline
        Route::get('/leads', [AdminLeadController::class, 'index'])->name('leads.index');
        Route::post('/leads/{id}/update-status', [AdminLeadController::class, 'updateStatus'])->name('leads.update_status');

        // CMS Content Editor
        Route::get('/content', [AdminContentController::class, 'index'])->name('content.index');
        Route::post('/content/{id}/update', [AdminContentController::class, 'update'])->name('content.update');

        // CRM Sync Health & Audit Logs
        Route::get('/crm-logs', [AdminCrmLogController::class, 'index'])->name('crm_logs.index');
        Route::post('/crm-logs/retry-all', [AdminCrmLogController::class, 'retryAll'])->name('crm_logs.retry_all');
    });
});
