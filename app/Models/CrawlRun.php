<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CrawlRun extends Model
{
    protected $fillable = ['domain', 'status', 'total_pages', 'score', 'summary', 'started_at', 'completed_at', 'error'];

    protected function casts(): array
    {
        return ['summary' => 'array', 'started_at' => 'datetime', 'completed_at' => 'datetime'];
    }

    public function pages(): HasMany
    {
        return $this->hasMany(CrawlPage::class);
    }
}
