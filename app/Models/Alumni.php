<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Alumni extends Model
{
    protected $fillable = [
        'user_id',
        'first_name',
        'middle_name',
        'last_name',
        'student_id',
        'course',
        'graduation_year',
        'birthdate',
        'gender',
        'civil_status',
        'phone_number',
        'address',
        'skills',
        'biography',
        'employment_status',
        'company_name',
        'company_address',
        'job_position',
        'date_hired',
        'salary_range',
        'related_to_course',
        'waiting_time_before_first_job',
        'first_job_source',
    ];

    protected function casts(): array
    {
        return [
            'birthdate' => 'date',
            'date_hired' => 'date',
            'related_to_course' => 'boolean',
            'graduation_year' => 'integer',
        ];
    }

    public function user() {
        $this->belongsTo(User::class);
    }
}
