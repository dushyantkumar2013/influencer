<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LaddingPage extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'meta_description',
        'meta_keywords',
        'tags',
        'description',
        'status',
        'robots',
        'image',
    ];
}
