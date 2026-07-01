<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PostImage extends Model
{
    const UPDATED_AT = null;

    protected $fillable = [
        'post_id',
        'file_path',
        'file_type',
    ];
}