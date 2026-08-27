<?php

namespace App\Http\Controllers\Alumni;

use App\Http\Controllers\Controller;
use App\Models\Alumni;
use App\Models\TracerSurvey;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class AlumniController extends Controller
{
    /**
     * Display the alumni home page with profile and tracer survey data.
     */
    public function index()
    {
        $user = Auth::user();
        $alumni = $user->alumni;
        $tracerSurvey = TracerSurvey::where('user_id', $user->id)->first();

        return view('alumni.home', compact('alumni', 'tracerSurvey'));
    }

    /**
     * Store or update alumni personal information and tracer survey.
     */
    public function storeOrUpdate(Request $request)
    {
        $user = $request->user();
        $alumni = $user->alumni;

        $validated = $request->validate([
            // Personal Information
            'first_name' => ['required', 'string', 'max:255'],
            'middle_name' => ['nullable', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'student_id' => [
                'required',
                'string',
                'max:50',
                Rule::unique('alumnis', 'student_id')->ignore($alumni?->id),
            ],
            'course' => ['required', 'string', 'max:255'],
            'graduation_year' => ['required', 'integer', 'digits:4', 'min:1950', 'max:' . (date('Y') + 1)],
            'birthdate' => ['nullable', 'date'],
            'gender' => ['nullable', 'string', 'in:Male,Female,Other'],
            'civil_status' => ['nullable', 'string', 'in:Single,Married,Widowed,Separated'],
            'phone_number' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:500'],

            // Skills & Bio
            'skills' => ['nullable', 'string', 'max:1000'],
            'biography' => ['nullable', 'string', 'max:2000'],

            // Employment Status & Survey
            'employment_status' => ['nullable', 'string', 'in:Employed,Self-Employed,Unemployed'],
            'company_name' => ['nullable', 'required_if:employment_status,Employed', 'string', 'max:255'],
            'company_address' => ['nullable', 'string', 'max:500'],
            'job_position' => ['nullable', 'string', 'max:255'],
            'date_hired' => ['nullable', 'date'],
            'salary_range' => ['nullable', 'string', 'max:100'],
            'related_to_course' => ['nullable', 'boolean'],

            // Employment Journey
            'waiting_time_before_first_job' => ['nullable', 'string', 'max:255'],
            'first_job_source' => ['nullable', 'string', 'max:255'],
        ]);

        // Filter data specifically for Alumni model
        $alumniFields = [
            'first_name', 'middle_name', 'last_name', 'student_id',
            'course', 'graduation_year', 'birthdate', 'gender',
            'civil_status', 'phone_number', 'address', 'skills', 'biography'
        ];
        $alumniData = array_intersect_key($validated, array_flip($alumniFields));

        // Filter data specifically for TracerSurvey model
        $surveyFields = [
            'employment_status', 'company_name', 'company_address',
            'job_position', 'date_hired', 'salary_range',
            'related_to_course', 'waiting_time_before_first_job', 'first_job_source'
        ];
        $surveyData = array_intersect_key($validated, array_flip($surveyFields));

        // Update or insert records into respective tables
        Alumni::updateOrCreate(
            ['user_id' => $user->id],
            $alumniData
        );

        TracerSurvey::updateOrCreate(
            ['user_id' => $user->id],
            $surveyData
        );

        return back()->with('status', 'Alumni profile and survey saved successfully!');
    }
}