<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteCrawl extends Model
{
    protected $fillable = [
        'start_url', 'host', 'status', 'pages_crawled', 'broken_links',
        'missing_titles', 'missing_descriptions', 'results', 'started_at', 'completed_at', 'error',
    ];

    protected function casts(): array
    {
        return ['results' => 'array', 'started_at' => 'datetime', 'completed_at' => 'datetime'];
    }
}
