<?php

namespace App\\Models;

use Illuminate\\Database\\Eloquent\\Model;

class SearchConsoleImport extends Model
{
    protected $fillable = ['file_name', 'rows_count', 'total_clicks', 'total_impressions', 'average_ctr', 'average_position', 'rows'];

    protected function casts(): array
    {
        return ['rows' => 'array', 'average_ctr' => 'decimal:4', 'average_position' => 'decimal:2'];
    }
}
