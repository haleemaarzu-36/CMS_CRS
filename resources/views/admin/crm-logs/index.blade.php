@extends('layouts.admin')

@section('title', 'CRM Sync Logs & Health - Arzu Clinic CRM')

@section('content')
<div class="admin-top-bar">
    <div class="admin-top-title">
        <h1>CRM Sync Audit Trail & Health</h1>
        <p>Complete audit log of all inbound webhooks and outbound API transactions with CRM.</p>
    </div>
    <form action="{{ route('admin.crm_logs.retry_all') }}" method="POST">
        @csrf
        <button type="submit" class="btn btn-primary">
            <i class="fa-solid fa-arrows-rotate"></i> Retry All Failed / Unsynced
        </button>
    </form>
</div>

<!-- Stats KPI Grid -->
<div class="admin-kpi-grid">
    <div class="card" style="padding: 18px; margin: 0;">
        <div style="font-size: 0.8rem; color: #64748b; font-weight: 700; text-transform: uppercase;">Total Sync Events</div>
        <div style="font-size: 1.5rem; font-weight: 800; color: #0f172a; margin-top: 4px;">{{ $counts['total'] }}</div>
    </div>
    <div class="card" style="padding: 18px; margin: 0;">
        <div style="font-size: 0.8rem; color: #64748b; font-weight: 700; text-transform: uppercase;">Successful Syncs</div>
        <div style="font-size: 1.5rem; font-weight: 800; color: #10b981; margin-top: 4px;">{{ $counts['success'] }}</div>
    </div>
    <div class="card" style="padding: 18px; margin: 0;">
        <div style="font-size: 0.8rem; color: #64748b; font-weight: 700; text-transform: uppercase;">Failed Syncs</div>
        <div style="font-size: 1.5rem; font-weight: 800; color: #ef4444; margin-top: 4px;">{{ $counts['failed'] }}</div>
    </div>
    <div class="card" style="padding: 18px; margin: 0;">
        <div style="font-size: 0.8rem; color: #64748b; font-weight: 700; text-transform: uppercase;">Inbound / Outbound</div>
        <div style="font-size: 1.5rem; font-weight: 800; color: var(--primary); margin-top: 4px;">{{ $counts['inbound'] }} / {{ $counts['outbound'] }}</div>
    </div>
</div>

<!-- Logs Table -->
<div class="card">
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Timestamp</th>
                    <th>Direction</th>
                    <th>Entity Type & ID</th>
                    <th>Action</th>
                    <th>Status</th>
                    <th>Payload / Error</th>
                </tr>
            </thead>
            <tbody>
                @forelse($logs as $log)
                    <tr>
                        <td style="font-size: 0.8rem; color: #64748b; white-space: nowrap;">
                            {{ $log->created_at->format('d M Y H:i:s') }}
                        </td>
                        <td>
                            <span class="badge {{ $log->direction === 'inbound' ? 'badge-primary' : 'badge-secondary' }}">
                                {{ strtoupper($log->direction) }}
                            </span>
                        </td>
                        <td>
                            <strong>{{ $log->entity_type }}</strong>
                            @if($log->entity_id)
                                <div style="font-size: 0.75rem; color: #64748b;">ID: {{ $log->entity_id }}</div>
                            @endif
                        </td>
                        <td style="font-weight: 600; color: #0f172a;">
                            {{ $log->action }}
                        </td>
                        <td>
                            <span class="badge {{ $log->status === 'success' ? 'badge-success' : 'badge-danger' }}">
                                {{ ucfirst($log->status) }}
                            </span>
                        </td>
                        <td style="max-width: 300px; font-size: 0.75rem; color: #475569; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                            {{ $log->error_message ?: $log->request_payload }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 40px; color: #64748b;">
                            No CRM sync logs recorded yet.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="margin-top: 15px;">
        {{ $logs->links() }}
    </div>
</div>
@endsection
