@extends('layouts.admin')

@section('title', 'Invoices & Billing - Arzu Clinic CRM')

@section('content')
<div class="admin-top-bar">
    <div>
        <h1 style="font-size: 1.8rem; font-weight: 800; color: #0f172a;">Invoices & Financial Ledger</h1>
        <p style="color: #64748b;">Track consultation fees, VAT collections, and front desk settlements.</p>
    </div>
</div>

<div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 25px;">
    <div class="card" style="padding: 20px; margin: 0;">
        <div style="font-size: 0.8rem; color: #64748b;">Total Invoiced</div>
        <div style="font-size: 1.6rem; font-weight: 800; color: #0f172a;">AED {{ number_format($stats['total_invoiced'], 2) }}</div>
    </div>
    <div class="card" style="padding: 20px; margin: 0;">
        <div style="font-size: 0.8rem; color: #64748b;">Total Collected</div>
        <div style="font-size: 1.6rem; font-weight: 800; color: #10b981;">AED {{ number_format($stats['total_collected'], 2) }}</div>
    </div>
    <div class="card" style="padding: 20px; margin: 0;">
        <div style="font-size: 0.8rem; color: #64748b;">Total Outstanding</div>
        <div style="font-size: 1.6rem; font-weight: 800; color: #ef4444;">AED {{ number_format($stats['total_outstanding'], 2) }}</div>
    </div>
</div>

<div class="card">
    <table class="data-table">
        <thead>
            <tr>
                <th>Invoice #</th>
                <th>Date</th>
                <th>Patient</th>
                <th>Doctor</th>
                <th>Amount (AED)</th>
                <th>Status</th>
                <th style="text-align: right;">Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($invoices as $inv)
                <tr>
                    <td style="font-weight: 700; color: var(--primary);">#{{ $inv->invoice_number }}</td>
                    <td>{{ $inv->invoice_date->format('d M Y') }}</td>
                    <td>
                        <strong>{{ $inv->patient->name }}</strong>
                        <div style="font-size: 0.75rem; color: #64748b;">{{ $inv->patient->phone }}</div>
                    </td>
                    <td>Dr. {{ $inv->appointment?->doctor?->name_en ?? 'Specialist' }}</td>
                    <td style="font-weight: 800; color: #0f172a;">AED {{ number_format($inv->total_amount, 2) }}</td>
                    <td>
                        <span class="badge {{ $inv->status_badge_class }}">{{ ucfirst($inv->status) }}</span>
                    </td>
                    <td style="text-align: right;">
                        @if($inv->status === 'unpaid')
                            <form action="{{ route('admin.invoices.mark_paid', $inv->id) }}" method="POST" style="display: inline;">
                                @csrf
                                <button type="submit" class="btn btn-success btn-sm">
                                    <i class="fa-solid fa-check"></i> Mark Paid
                                </button>
                            </form>
                        @else
                            <span style="font-size: 0.8rem; color: #10b981;"><i class="fa-solid fa-circle-check"></i> Settled</span>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div style="margin-top: 20px;">
        {{ $invoices->links() }}
    </div>
</div>
@endsection
