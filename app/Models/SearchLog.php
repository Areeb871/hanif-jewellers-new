<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SearchLog extends Model
{
    protected $fillable = [
        'query',
        'results_count',
        'had_results',
        'converted',
        'clicked_url',
        'market',
        'locale',
        'source',
        'session_id',
    ];

    protected $casts = [
        'had_results' => 'boolean',
        'converted' => 'boolean',
        'results_count' => 'integer',
    ];
}
