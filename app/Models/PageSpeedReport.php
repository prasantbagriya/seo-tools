<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PageSpeedReport extends Model
{
    protected $fillable = ['url', 'strategy', 'performance', 'accessibility', 'best_practices', 'seo', 'metrics', 'field_data'];

    protected function casts(): array
    {
        return ['metrics' => 'array', 'field_data' => 'array'];
    }
}
