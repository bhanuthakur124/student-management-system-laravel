<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Course extends Model
{
    protected $fillable = [
        'course_code',
        'course_name',
        'description',
        'duration_years',
        'fees',
        'status',
    ];

    protected $casts = [
        'duration_years' => 'integer',
        'fees' => 'decimal:2',
    ];

    /**
     * Course has many students.
     */
    public function students(): BelongsToMany
    {
        return $this->belongsToMany(
            Student::class,
            'student_course'
        );
    }

    /**
     * Course has many teachers.
     */
    public function teachers(): BelongsToMany
    {
        return $this->belongsToMany(
            User::class,
            'teacher_course',
            'course_id',
            'teacher_id'
        );
    }

    /**
     * Course has many attendance records.
     */
    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }
}