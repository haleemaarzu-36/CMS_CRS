<?php

namespace App\Console\Commands;

use App\Models\Doctor;
use App\Services\CrmSyncService;
use Illuminate\Console\Command;

class SyncSchedulesCommand extends Command
{
    protected $signature = 'crm:sync-schedules {--doctor_id= : Specific Doctor ID to sync} {--days=14 : Number of days ahead}';
    protected $description = 'Synchronize doctor availability schedules and slots from Clinic CRM (Single Source of Truth)';

    public function handle(CrmSyncService $syncService): int
    {
        $this->info('Starting Doctor Availability Synchronization from CRM...');

        $doctorId = $this->option('doctor_id');
        $days = (int) $this->option('days');
        $fromDate = now()->format('Y-m-d');
        $toDate = now()->addDays($days)->format('Y-m-d');

        $query = Doctor::where('is_available', true);
        if ($doctorId) {
            $query->where('id', $doctorId);
        }

        $doctors = $query->get();

        if ($doctors->isEmpty()) {
            $this->warn('No active doctors found to sync.');
            return 0;
        }

        $totalSynced = 0;
        foreach ($doctors as $doctor) {
            $this->line("Syncing slots for Dr. {$doctor->name_en} ({$doctor->crm_doctor_id})...");
            $count = $syncService->syncDoctorScheduleFromCrm($doctor, $fromDate, $toDate);
            $this->info(" -> Synced {$count} slots.");
            $totalSynced += $count;
        }

        $this->info("Synchronization completed. Total {$totalSynced} slots updated from CRM.");
        return 0;
    }
}
