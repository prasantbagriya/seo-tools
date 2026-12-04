<?php

namespace App\Console\Commands;

use App\Jobs\CheckKeywordRankJob;
use App\Models\KeywordTarget;
use Illuminate\Console\Command;

class ScheduleKeywordRankChecks extends Command
{
    protected $signature = 'seo:check-ranks';
    protected $description = 'Queue a fresh SERP rank check for every active tracked keyword';

    public function handle(): int
    {
        $queued = 0;
        KeywordTarget::query()->where('status', 'active')->orderBy('id')->chunkById(100, function ($keywords) use (&$queued) {
            foreach ($keywords as $keyword) {
                CheckKeywordRankJob::dispatch($keyword);
                $queued++;
            }
        });

        $this->info("Queued {$queued} keyword rank checks.");
        return self::SUCCESS;
    }
}
