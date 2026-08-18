@extends('layouts.patient')

@section('title', 'Invoice #' . $invoice->invoice_number . ' - ' . __('messages.brand_name'))

@section('content')
<div style="max-width: 800px; margin: 0 auto;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <a href="{{ route('patient.invoices') }}" class="btn btn-outline btn-sm">
            <i class="fa-solid fa-arrow-{{ app()->getLocale() === 'ar' ? 'right' : 'left' }}"></i> Back to Invoices
        </a>
        <div style="display: flex; gap: 10px;">
            <button onclick="window.print()" class="btn btn-outline btn-sm">
                <i class="fa-solid fa-print"></i> {{ __('messages.print') }} Receipt
            </button>
            @if($invoice->status === 'unpaid')
                <form action="{{ route('patient.invoices.pay', $invoice->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-primary btn-sm">
                        <i class="fa-solid fa-credit-card"></i> Pay Online (AED {{ number_format($invoice->total_amount, 2) }})
                    </button>
                </form>
            @endif
        </div>
    </div>

    <!-- Official Tax Invoice Card -->
    <div class="card" style="padding: 45px; background: #ffffff; border: 2px solid #e2e8f0;">
        
        <!-- Header -->
        <div style="display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 2px solid #0f172a; padding-bottom: 20px; margin-bottom: 30px;">
            <div>
                <div style="font-size: 1.6rem; font-weight: 800; color: var(--primary);">
                    <i class="fa-solid fa-heart-pulse"></i> {{ __('messages.brand_name') }}
                </div>
                <div style="font-size: 0.85rem; color: #64748b;">
                    Official Medical Tax Invoice • TRN: 100349281700003
                </div>
                <div style="font-size: 0.85rem; color: #64748b;">
                    {{ $invoice->appointment?->branch?->name ?? 'Dubai Branch' }}
                </div>
            </div>
            <div style="text-align: right;">
                <h2 style="font-size: 1.4rem; font-weight: 800; color: #0f172a;">TAX INVOICE</h2>
                <div style="font-size: 0.95rem; font-weight: 700; color: var(--primary);">#{{ $invoice->invoice_number }}</div>
                <div style="font-size: 0.85rem; color: #64748b;">Date: {{ $invoice->invoice_date->format('d M Y') }}</div>
                <span class="badge {{ $invoice->status_badge_class }}" style="margin-top: 6px;">
                    {{ strtoupper($invoice->status) }}
                </span>
            </div>
        </div>

        <!-- Billed To -->
        <div style="background: #f8fafc; border-radius: var(--radius-sm); padding: 18px; margin-bottom: 30px; display: grid; grid-template-columns: 1fr 1fr; gap: 20px; font-size: 0.9rem;">
            <div>
                <div style="color: #64748b; font-size: 0.75rem; font-weight: 700; text-transform: uppercase;">Billed To:</div>
                <strong style="font-size: 1.1rem; color: #0f172a;">{{ $invoice->patient->name }}</strong>
                <div style="color: #64748b;">Phone: {{ $invoice->patient->phone }}</div>
                <div style="color: #64748b;">Patient CRM ID: {{ $invoice->patient->crm_patient_id ?? 'CRM-PAT-LOCAL' }}</div>
            </div>

            @if($invoice->appointment)
                <div>
                    <div style="color: #64748b; font-size: 0.75rem; font-weight: 700; text-transform: uppercase;">Appointment Reference:</div>
                    <strong style="color: #0f172a;">Dr. {{ $invoice->appointment->doctor->name }}</strong>
                    <div style="color: #64748b;">Date: {{ $invoice->appointment->appointment_datetime->format('d M Y - h:i A') }}</div>
                    <div style="color: #64748b;">Ref #: {{ $invoice->appointment->appointment_number }}</div>
                </div>
            @endif
        </div>

        <!-- Itemized Table -->
        <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 0.9rem; margin-bottom: 30px;">
            <thead>
                <tr style="border-bottom: 2px solid var(--border); color: #475569; font-size: 0.8rem; text-transform: uppercase;">
                    <th style="padding: 10px 0;">Item Description</th>
                    <th style="padding: 10px 0; text-align: right;">Amount</th>
                </tr>
            </thead>
            <tbody>
                <tr style="border-bottom: 1px solid #f1f5f9;">
                    <td style="padding: 16px 0;">
                        <strong style="color: #0f172a;">{{ $invoice->items_summary ?: 'Specialist Doctor Consultation' }}</strong>
                        <div style="font-size: 0.8rem; color: #64748b;">Clinical evaluation and personalized treatment plan</div>
                    </td>
                    <td style="padding: 16px 0; text-align: right; font-weight: 700;">
                        AED {{ number_format($invoice->subtotal, 2) }}
                    </td>
                </tr>
            </tbody>
        </table>

        <!-- Totals -->
        <div style="display: flex; justify-content: flex-end; margin-bottom: 30px;">
            <div style="width: 280px; font-size: 0.95rem;">
                <div style="display: flex; justify-content: space-between; margin-bottom: 8px; color: #64748b;">
                    <span>Subtotal:</span>
                    <span style="color: #0f172a; font-weight: 600;">AED {{ number_format($invoice->subtotal, 2) }}</span>
                </div>
                <div style="display: flex; justify-content: space-between; margin-bottom: 8px; color: #64748b;">
                    <span>VAT (5%):</span>
                    <span style="color: #0f172a; font-weight: 600;">AED {{ number_format($invoice->tax, 2) }}</span>
                </div>
                @if($invoice->discount > 0)
                    <div style="display: flex; justify-content: space-between; margin-bottom: 8px; color: #10b981;">
                        <span>Discount:</span>
                        <span>- AED {{ number_format($invoice->discount, 2) }}</span>
                    </div>
                @endif
                <div style="display: flex; justify-content: space-between; border-top: 2px solid #0f172a; padding-top: 10px; margin-top: 8px; font-size: 1.25rem; font-weight: 800; color: var(--primary);">
                    <span>Total Amount:</span>
                    <span>AED {{ number_format($invoice->total_amount, 2) }}</span>
                </div>
            </div>
        </div>

        <div style="border-top: 1px solid #f1f5f9; padding-top: 20px; font-size: 0.8rem; color: #94a3b8; text-align: center;">
            Thank you for choosing Arzu Healthcare Clinic. This is a computer-generated tax invoice verified by CRM.
        </div>

    </div>
</div>
@endsection
