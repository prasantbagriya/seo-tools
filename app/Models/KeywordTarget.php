<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KeywordTarget extends Model
{
    protected $fillable = ['keyword', 'target_url', 'target_domain', 'location_name', 'location_code', 'language_code', 'device', 'status'];

    public function snapshots(): HasMany
    {
        return $this->hasMany(RankSnapshot::class);
    }

    public function latestSnapshot(): HasMany
    {
        return $this->snapshots()->latest('checked_at');
    }
}
