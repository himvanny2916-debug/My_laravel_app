<?php

namespace App\Models;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class reviews extends Model
{
    function books()
    {
        return $this->belongsTo(books::class);
    }
    function users()
    {
        return $this->belongsTo(User::class);
    }
}
