<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class books extends Model
{
    function categories()
    {
        return $this->belongsTo(categories::class);
    }
    function reviews()
    {
        return $this->hasMany(reviews::class);
    }
}
