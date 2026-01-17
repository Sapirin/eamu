<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $fillable = [
        'faculty_id',
        'course_category_id',
        'title',
        'slug',
        'duration',
        'study_mode',
        'degree',
        'image', 
        'summary',
        'description',
        'entry_requirements',
        'fees',
        'is_published',
    ];

    protected $casts = [
        'entry_requirements' => 'array',
        'fees' => 'array',
    ];

    public function faculty()
    {
        return $this->belongsTo(Faculty::class);
    }

    public function category()
    {
        return $this->belongsTo(CourseCategory::class, 'course_category_id');
    }
}
