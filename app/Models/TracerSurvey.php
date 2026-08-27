<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class TracerSurvey extends Model
{
    protected $fillable = [
        'user_id',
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
            'date_hired' => 'date',
            'related_to_course' => 'boolean',
        ];
    }

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function alumni() {
        return $this->hasOne(Alumni::class, 'user_id');
    }
}
