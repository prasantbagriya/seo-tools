<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CrawlPage extends Model
{
    protected $fillable = ['url', 'status_code', 'title', 'description', 'h1_count', 'canonical', 'word_count', 'images_missing_alt', 'issues'];

    protected function casts(): array
    {
        return ['issues' => 'array'];
    }

    public function crawlRun(): BelongsTo
    {
        return $this->belongsTo(CrawlRun::class);
    }
}
