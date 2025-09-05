<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ContentInteraction extends Model
{
    use HasFactory;

    protected $fillable = [
        'content_type', 'content_id', 'likes', 'shares', 'comments', 'read_time',
    ];
}
