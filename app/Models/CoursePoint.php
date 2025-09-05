<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CoursePoint extends Model
{
    use HasFactory;

    protected $fillable = [
        'course_id', 'order', 'title', 'description', 'link',
    ];

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }
}
