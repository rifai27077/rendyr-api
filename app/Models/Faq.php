<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Faq extends Model
{
    protected $primaryKey = 'id';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id',
        'question',
        'answer',
        'order_num',
    ];

    protected $casts = [
        'order_num' => 'integer',
    ];
}
