<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Payment;
use App\Services\CrmSyncService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\View\View;

class InvoiceController extends Controller
{
    protected CrmSyncService $crmSyncService;

    public function __construct(CrmSyncService $crmSyncService)
    {
        $this->crmSyncService = $crmSyncService;
    }

    /**
     * Display Patient Invoices & Receipts
     */
    public function index(): View
    {
        $patient = Auth::guard('patient')->user();

        $invoices = Invoice::where('patient_id', $patient->id)
            ->with(['appointment.doctor', 'payments'])
            ->orderBy('invoice_date', 'desc')
            ->paginate(10);

        return view('patient.invoices.index', compact('invoices'));
    }

    /**
     * View Invoice details & printable tax invoice
     */
    public function show(int $id): View
    {
        $patient = Auth::guard('patient')->user();
        $invoice = Invoice::where('id', $id)
            ->where('patient_id', $patient->id)
            ->with(['appointment.doctor.branch', 'appointment.treatment', 'patient', 'payments'])
            ->firstOrFail();

        return view('patient.invoices.show', compact('invoice'));
    }

    /**
     * Pay unpaid invoice online simulator
     */
    public function pay(Request $request, int $id)
    {
        $patient = Auth::guard('patient')->user();
        $invoice = Invoice::where('id', $id)
            ->where('patient_id', $patient->id)
            ->firstOrFail();

        if ($invoice->status === 'paid') {
            return redirect()->back()->with('info', 'This invoice is already paid.');
        }

        $paymentMethod = $request->input('payment_method', 'card_online');

        Payment::create([
            'invoice_id' => $invoice->id,
            'patient_id' => $patient->id,
            'payment_reference' => 'PAY-' . strtoupper(Str::random(10)),
            'amount' => $invoice->total_amount,
            'payment_gateway' => 'online_simulator',
            'payment_method' => $paymentMethod,
            'status' => 'success',
        ]);

        $invoice->update([
            'status' => 'paid',
            'paid_at' => now(),
            'payment_method' => $paymentMethod,
        ]);

        if ($invoice->appointment) {
            $invoice->appointment->update(['payment_status' => 'paid']);
            $this->crmSyncService->updateAppointmentInCrm($invoice->appointment, 'payment_received');
        }

        return redirect()->route('patient.invoices.show', $invoice->id)
            ->with('success', __('messages.payment_successful'));
    }
}
