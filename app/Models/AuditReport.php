<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditReport extends Model
{
    protected $fillable = ['url', 'host', 'score', 'status', 'summary', 'issues', 'metrics'];

    protected function casts(): array
    {
        return ['summary' => 'array', 'issues' => 'array', 'metrics' => 'array'];
    }
}
