<?php

namespace App\Http\Controllers\alumni;

use App\Http\Controllers\Controller;
use App\Models\Alumni;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class AlumniController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $alumni = Auth::user()->alumni;

        return view('alumni.home', compact('alumni'));
    }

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
            'employment_status' => ['required', 'string', 'in:Employed,Self-Employed,Unemployed'],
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

        Alumni::updateOrCreate(
            ['user_id' => $user->id],
            $validated
        );

        return back()->with('status', 'Alumni profile and survey saved successfully!');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
