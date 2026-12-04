<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RankSnapshot extends Model
{
    protected $fillable = ['keyword_target_id', 'position', 'found_url', 'serp_feature', 'provider', 'checked_at'];

    protected function casts(): array
    {
        return ['checked_at' => 'datetime'];
    }

    public function keywordTarget(): BelongsTo
    {
        return $this->belongsTo(KeywordTarget::class);
    }
}
