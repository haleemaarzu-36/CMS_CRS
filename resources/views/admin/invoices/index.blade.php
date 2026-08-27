@extends('layouts.admin')

@section('title', 'Invoices & Billing - Arzu Clinic CRM')

@section('content')
<div class="admin-top-bar">
    <div>
        <h1 style="font-size: 1.8rem; font-weight: 800; color: #0f172a;">Invoices & Financial Ledger</h1>
        <p style="color: #64748b;">Track consultation fees, VAT collections, and front desk settlements.</p>
    </div>
</div>

<div class="admin-kpi-grid">
    <div class="card" style="padding: 20px; margin: 0;">
        <div style="font-size: 0.8rem; color: #64748b; font-weight: 700; text-transform: uppercase;">Total Invoiced</div>
        <div style="font-size: 1.6rem; font-weight: 800; color: #0f172a; margin-top: 4px;">AED {{ number_format($stats['total_invoiced'], 2) }}</div>
    </div>
    <div class="card" style="padding: 20px; margin: 0;">
        <div style="font-size: 0.8rem; color: #64748b; font-weight: 700; text-transform: uppercase;">Total Collected</div>
        <div style="font-size: 1.6rem; font-weight: 800; color: #10b981; margin-top: 4px;">AED {{ number_format($stats['total_collected'], 2) }}</div>
    </div>
    <div class="card" style="padding: 20px; margin: 0;">
        <div style="font-size: 0.8rem; color: #64748b; font-weight: 700; text-transform: uppercase;">Total Outstanding</div>
        <div style="font-size: 1.6rem; font-weight: 800; color: #ef4444; margin-top: 4px;">AED {{ number_format($stats['total_outstanding'], 2) }}</div>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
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
    </div>

    <div style="margin-top: 15px;">
        {{ $invoices->links() }}
    </div>
</div>
@endsection
