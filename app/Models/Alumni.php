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
        return $this->belongsTo(User::class);
    }
}
