<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $primaryKey = 'id';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id',
        'name',
        'game_name',
        'slug',
        'price',
        'thumbnail',
        'gallery',
        'description',
        'rank',
        'skin',
        'hero',
        'status',
        'views',
        'whatsapp_clicks',
        'category_id',
    ];

    protected $casts = [
        'gallery' => 'array',
        'price' => 'integer',
        'views' => 'integer',
        'whatsapp_clicks' => 'integer',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
