<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Course extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'slug', 'short_description', 'image', 'content', 'external_url', 'price', 'discount_price', 'duration', 'level', 'is_featured', 'is_published',
    ];

    public function points(): HasMany
    {
        return $this->hasMany(CoursePoint::class);
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class, 'course_tag');
    }
}
