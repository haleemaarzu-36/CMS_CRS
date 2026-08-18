<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Patient;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class InvoiceController extends Controller
{
    /**
     * Display all invoices & billing receipts
     */
    public function index(Request $request): View
    {
        $status = $request->query('status');
        $query = Invoice::with(['patient', 'appointment.doctor', 'payments']);

        if ($status) {
            $query->where('status', $status);
        }

        $invoices = $query->orderBy('invoice_date', 'desc')->paginate(15);

        $stats = [
            'total_invoiced' => Invoice::sum('total_amount'),
            'total_collected' => Invoice::where('status', 'paid')->sum('total_amount'),
            'total_outstanding' => Invoice::where('status', 'unpaid')->sum('total_amount'),
        ];

        return view('admin.invoices.index', compact('invoices', 'stats', 'status'));
    }

    /**
     * Mark invoice as paid manually at reception
     */
    public function markAsPaid(Request $request, int $id)
    {
        $invoice = Invoice::findOrFail($id);
        $method = $request->input('payment_method', 'cash_counter');

        $invoice->update([
            'status' => 'paid',
            'paid_at' => now(),
            'payment_method' => $method,
        ]);

        Payment::create([
            'invoice_id' => $invoice->id,
            'patient_id' => $invoice->patient_id,
            'payment_reference' => 'RCPT-' . strtoupper(Str::random(8)),
            'amount' => $invoice->total_amount,
            'payment_gateway' => 'clinic_counter',
            'payment_method' => $method,
            'status' => 'success',
        ]);

        if ($invoice->appointment) {
            $invoice->appointment->update(['payment_status' => 'paid']);
        }

        return redirect()->back()->with('success', "Invoice #{$invoice->invoice_number} marked as paid.");
    }
}
