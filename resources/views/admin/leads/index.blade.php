@extends('layouts.admin')

@section('title', 'Marketing Leads - Arzu Clinic CRM')

@section('content')
<div class="admin-top-bar">
    <div>
        <h1 style="font-size: 1.8rem; font-weight: 800; color: #0f172a;">Marketing & Campaign Leads</h1>
        <p style="color: #64748b;">Inquiries from Botox, Fillers, Skin Rejuvenation, and General Campaigns synced to CRM.</p>
    </div>
</div>

<div class="card" style="margin-bottom: 25px;">
    <div style="display: flex; gap: 10px; flex-wrap: wrap;">
        <a href="{{ route('admin.leads.index') }}" class="btn {{ !$status ? 'btn-primary' : 'btn-outline' }} btn-sm">
            All ({{ $counts['all'] }})
        </a>
        <a href="{{ route('admin.leads.index', ['status' => 'new']) }}" class="btn {{ $status === 'new' ? 'btn-primary' : 'btn-outline' }} btn-sm">
            New ({{ $counts['new'] }})
        </a>
        <a href="{{ route('admin.leads.index', ['status' => 'contacted']) }}" class="btn {{ $status === 'contacted' ? 'btn-primary' : 'btn-outline' }} btn-sm">
            Contacted ({{ $counts['contacted'] }})
        </a>
        <a href="{{ route('admin.leads.index', ['status' => 'qualified']) }}" class="btn {{ $status === 'qualified' ? 'btn-primary' : 'btn-outline' }} btn-sm">
            Qualified ({{ $counts['qualified'] }})
        </a>
        <a href="{{ route('admin.leads.index', ['status' => 'converted']) }}" class="btn {{ $status === 'converted' ? 'btn-primary' : 'btn-outline' }} btn-sm">
            Converted ({{ $counts['converted'] }})
        </a>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Lead Name & Contact</th>
                    <th>Service Interested</th>
                    <th>Campaign Source</th>
                    <th>Branch</th>
                    <th>Status</th>
                    <th>CRM Ref</th>
                    <th style="text-align: right;">Update Pipeline</th>
                </tr>
            </thead>
            <tbody>
                @forelse($leads as $lead)
                    <tr>
                        <td>
                            <strong style="color: #0f172a;">{{ $lead->name }}</strong>
                            <div style="font-size: 0.8rem; color: #64748b;">
                                <a href="tel:{{ $lead->phone }}"><i class="fa-solid fa-phone"></i> {{ $lead->phone }}</a>
                                @if($lead->email)
                                    • {{ $lead->email }}
                                @endif
                            </div>
                            @if($lead->message)
                                <div style="font-size: 0.75rem; color: #475569; margin-top: 4px; font-style: italic;">
                                    "{{ $lead->message }}"
                                </div>
                            @endif
                        </td>
                        <td>{{ $lead->service_interested ?: 'General Inquiry' }}</td>
                        <td>
                            <span class="badge badge-secondary">{{ $lead->campaign_source }}</span>
                        </td>
                        <td>{{ $lead->branch?->name_en ?? 'All Branches' }}</td>
                        <td>
                            <span class="badge {{ $lead->status === 'new' ? 'badge-warning' : ($lead->status === 'converted' ? 'badge-success' : 'badge-primary') }}">
                                {{ ucfirst($lead->status) }}
                            </span>
                        </td>
                        <td>
                            <span class="badge badge-primary">{{ $lead->crm_lead_id ?: 'SYNC-QUEUED' }}</span>
                        </td>
                        <td style="text-align: right;">
                            <form action="{{ route('admin.leads.update_status', $lead->id) }}" method="POST" style="display: inline-flex; gap: 4px;">
                                @csrf
                                <select name="status" class="form-control" style="padding: 4px 8px; font-size: 0.8rem; width: auto;" onchange="this.form.submit()">
                                    <option value="new" {{ $lead->status === 'new' ? 'selected' : '' }}>New</option>
                                    <option value="contacted" {{ $lead->status === 'contacted' ? 'selected' : '' }}>Contacted</option>
                                    <option value="qualified" {{ $lead->status === 'qualified' ? 'selected' : '' }}>Qualified</option>
                                    <option value="converted" {{ $lead->status === 'converted' ? 'selected' : '' }}>Converted</option>
                                    <option value="lost" {{ $lead->status === 'lost' ? 'selected' : '' }}>Lost</option>
                                </select>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 40px; color: #64748b;">
                            No marketing leads captured yet.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="margin-top: 15px;">
        {{ $leads->links() }}
    </div>
</div>
@endsection
