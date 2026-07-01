<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CommentsLike extends Model
{
    protected $table = 'comment_likes';

    const UPDATED_AT = null;

    protected $fillable = [
        'user_id',
        'comment_id',
        'post_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function post()
    {
        return $this->belongsTo(Post::class);
    }

    public function comment()
    {
        return $this->belongsTo(Comments::class, 'comment_id');
    }
}