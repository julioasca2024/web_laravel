<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    protected $table = 'gallery';
    protected $fillable = ['title', 'image', 'category', 'active', 'order'];
    protected $casts = ['active' => 'boolean'];
}
