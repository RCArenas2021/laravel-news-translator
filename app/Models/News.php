<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class News extends Model
{
    use HasTranslations;

    protected $fillable = [
        'title',
        'content',
        'author',
        'image',
        'published_at',
    ];

    public $translatable = ['title', 'content'];

    protected $casts = [
        'published_at' => 'datetime',
    ];
}
