<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EligibleStudent extends Model
{
    protected $fillable = [
        'student_id',
        'last_name',
        'first_name',
        'middle_name',
        'email',
        'course',
        'year',
        'section',
        'college_id',
        'is_registered',
        'registration_date',
    ];

    protected $casts = [
        'is_registered' => 'boolean',
        'registration_date' => 'datetime',
    ];

    public function college()
    {
        return $this->belongsTo(College::class);
    }
}
