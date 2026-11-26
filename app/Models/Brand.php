<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Brand extends Model
{
    protected $fillable = ['name', 'logo', 'active', 'order'];
    protected $casts = ['active' => 'boolean'];
}
