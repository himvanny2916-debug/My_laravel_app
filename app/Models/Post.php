<?php

namespace App\Models;
use App\Models\Comment;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Post extends Model
{
    protected $fillable = [
        'title',
        'body',
        'image',
    ];
    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

}
