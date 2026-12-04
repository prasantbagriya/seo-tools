<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SeoResearchReport extends Model
{
    protected $fillable = ['type','target','competitor','keyword','location_code','language_code','data','provider_cost','provider'];
    protected function casts(): array { return ['data' => 'array', 'provider_cost' => 'decimal:6']; }
}
