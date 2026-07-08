<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    protected $primaryKey = 'id';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id',
        'name',
        'avatar_url',
        'rating',
        'review',
        'game_name',
    ];

    protected $casts = [
        'rating' => 'integer',
    ];
}
