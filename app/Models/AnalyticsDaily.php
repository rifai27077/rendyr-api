<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AnalyticsDaily extends Model
{
    protected $table = 'analytics_dailies';
    protected $primaryKey = 'date';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'date',
        'page_views',
        'whatsapp_clicks',
    ];

    protected $casts = [
        'page_views' => 'integer',
        'whatsapp_clicks' => 'integer',
    ];
}
