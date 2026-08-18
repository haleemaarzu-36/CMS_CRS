<?php

namespace App\Console\Commands;

use App\Models\Appointment;
use App\Models\CrmSyncLog;
use App\Models\Lead;
use App\Services\CrmSyncService;
use Illuminate\Console\Command;

class RetryCrmSyncCommand extends Command
{
    protected $signature = 'crm:retry-syncs';
    protected $description = 'Retry failed CRM sync entries';

    public function handle(CrmSyncService $syncService): int
    {
        $this->info('Checking for unsynced or failed entities...');

        // 1. Appointments not synced
        $pendingAppointments = Appointment::whereNull('crm_appointment_id')->get();
        $this->line("Found {$pendingAppointments->count()} unsynced appointments.");

        foreach ($pendingAppointments as $appointment) {
            $this->line("Syncing appointment #{$appointment->appointment_number}...");
            $syncService->pushAppointmentToCrm($appointment);
        }

        // 2. Leads not synced
        $pendingLeads = Lead::whereNull('crm_lead_id')->get();
        $this->line("Found {$pendingLeads->count()} unsynced leads.");

        foreach ($pendingLeads as $lead) {
            $this->line("Syncing lead {$lead->name} ({$lead->phone})...");
            $syncService->pushLeadToCrm($lead);
        }

        $this->info('Retry process completed.');
        return 0;
    }
}
