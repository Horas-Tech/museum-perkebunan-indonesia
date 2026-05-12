<?php

namespace App\Console\Commands;

use App\Models\Visitor;
use App\Models\AuditLog;
use Illuminate\Console\Command;

class PruneOldData extends Command
{
    protected $signature = 'app:prune-old-data 
                            {--visitor-days=90 : Days to keep visitor records}
                            {--audit-days=365 : Days to keep audit log records}';

    protected $description = 'Prune old visitor tracking and audit log records to prevent unbounded table growth';

    public function handle(): int
    {
        $visitorDays = (int) $this->option('visitor-days');
        $auditDays = (int) $this->option('audit-days');

        // Prune visitors
        $visitorCount = Visitor::where('visited_date', '<', now()->subDays($visitorDays))->delete();
        $this->info("Deleted {$visitorCount} visitor records older than {$visitorDays} days.");

        // Prune audit logs
        $auditCount = AuditLog::where('created_at', '<', now()->subDays($auditDays))->delete();
        $this->info("Deleted {$auditCount} audit log records older than {$auditDays} days.");

        $this->info('Pruning complete.');
        return Command::SUCCESS;
    }
}
