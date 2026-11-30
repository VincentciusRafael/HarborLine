<?php

namespace App\Console\Commands;

use App\Models\Opportunity;
use Illuminate\Console\Command;

/**
 * Tidies up status only — correctness never depends on this running on time (spec 8.7 E7).
 * Expiry is always computed from `deadline_at` at query/render time (OpportunityScorer,
 * feed/detail controllers), so a cron that's late by hours or days never makes an expired
 * opportunity look active; this job just keeps the `status` column in sync for the moderation
 * and "my opportunities" views, which do filter by status directly.
 */
class ArchiveExpiredOpportunities extends Command
{
    protected $signature = 'opportunities:archive-expired';

    protected $description = 'Archive published opportunities whose deadline has passed';

    public function handle(): int
    {
        $count = Opportunity::query()
            ->where('status', 'published')
            ->whereNotNull('deadline_at')
            ->where('deadline_at', '<=', now())
            ->update(['status' => 'archived']);

        $this->info("Archived {$count} expired opportunity(ies).");

        return self::SUCCESS;
    }
}
