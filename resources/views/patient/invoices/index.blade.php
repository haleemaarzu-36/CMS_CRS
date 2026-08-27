@extends('layouts.patient')

@section('title', __('messages.my_invoices') . ' - ' . __('messages.brand_name'))

@section('content')
<div class="portal-top-bar">
    <div class="portal-top-title">
        <h1>{{ __('messages.invoices_title') }}</h1>
        <p style="color: #64748b;">View itemized tax invoices, payment receipts, and settle outstanding balances.</p>
    </div>
</div>

<div class="card">
    @if($invoices->isNotEmpty())
        <div class="table-responsive">
            <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 0.9rem;">
                <thead>
                    <tr style="border-bottom: 1px solid var(--border); color: #64748b; font-size: 0.8rem; text-transform: uppercase;">
                        <th style="padding: 12px 10px;">{{ __('messages.invoice_number') }}</th>
                        <th style="padding: 12px 10px;">{{ __('messages.date') }}</th>
                        <th style="padding: 12px 10px;">Description</th>
                        <th style="padding: 12px 10px;">{{ __('messages.total_amount') }}</th>
                        <th style="padding: 12px 10px;">{{ __('messages.status') }}</th>
                        <th style="padding: 12px 10px; text-align: right;">{{ __('messages.action') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($invoices as $inv)
                        <tr style="border-bottom: 1px solid #f1f5f9;">
                            <td style="padding: 14px 10px; font-weight: 700; color: var(--primary);">
                                #{{ $inv->invoice_number }}
                            </td>
                            <td style="padding: 14px 10px; color: #64748b;">
                                {{ $inv->invoice_date->format('M d, Y') }}
                            </td>
                            <td style="padding: 14px 10px;">
                                {{ $inv->items_summary ?: 'Consultation & Clinical Services' }}
                            </td>
                            <td style="padding: 14px 10px; font-weight: 800; color: #0f172a;">
                                AED {{ number_format($inv->total_amount, 2) }}
                            </td>
                            <td style="padding: 14px 10px;">
                                <span class="badge {{ $inv->status_badge_class }}">
                                    {{ ucfirst($inv->status) }}
                                </span>
                            </td>
                            <td style="padding: 14px 10px; text-align: right;">
                                <a href="{{ route('patient.invoices.show', $inv->id) }}" class="btn btn-outline btn-sm">
                                    <i class="fa-solid fa-file-invoice"></i> View Invoice
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div style="margin-top: 15px;">
            {{ $invoices->links() }}
        </div>
    @else
        <div style="text-align: center; padding: 40px; color: #64748b;">
            <i class="fa-solid fa-receipt" style="font-size: 2.5rem; color: #cbd5e1; margin-bottom: 10px;"></i>
            <p>No invoices on file.</p>
        </div>
    @endif
</div>
@endsection
