<?php

namespace App\Jobs;

use App\Models\KeywordTarget;
use App\Services\SerpRankProvider;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Throwable;

class CheckKeywordRankJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 2;
    public int $timeout = 90;

    public function __construct(public KeywordTarget $keyword) {}

    public function handle(SerpRankProvider $provider): void
    {
        if ($this->keyword->status !== 'active') {
            return;
        }

        $result = $provider->check(
            $this->keyword->keyword,
            $this->keyword->target_domain,
            $this->keyword->location_code,
            $this->keyword->language_code,
            $this->keyword->device
        );

        $this->keyword->snapshots()->create($result + [
            'provider' => $result['provider'] ?? 'unknown',
            'checked_at' => now(),
        ]);
    }

    public function failed(Throwable $exception): void
    {
        report($exception);
    }
}
