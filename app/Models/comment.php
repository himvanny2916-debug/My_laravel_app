<?php

namespace App\Models;
use App\Models\Post;
use Illuminate\Database\Eloquent\Model;

class comment extends Model
{
   protected $fillable = ['post_id', 'text'];
    public function post()
    {
        return $this->belongsTo(Post::class);
    }
}
