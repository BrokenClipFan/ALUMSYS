<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Alumni;
use App\Models\TracerSurvey;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // KPI Metrics (From Alumni Table)
        $totalAlumni = Alumni::count();
        
        $totalCourses = Alumni::whereNotNull('course')
            ->distinct('course')
            ->count('course');

        // Survey Metrics (From TracerSurvey Table)
        $surveySubmitted = TracerSurvey::whereNotNull('employment_status')
            ->distinct('user_id')
            ->count('user_id');

        // Completion Rate Percentage
        $completionRatePercent = $totalAlumni > 0 
            ? round(($surveySubmitted / $totalAlumni) * 100, 1) 
            : 0;
            
        $completionRate = $completionRatePercent . '%';

        // Employment Status Breakdown (From TracerSurvey Table)
        $employed = TracerSurvey::where('employment_status', 'Employed')->count();
        $unemployed = TracerSurvey::where('employment_status', 'Unemployed')->count();
        $selfEmployed = TracerSurvey::where('employment_status', 'Self-Employed')->count();

        // Course Alignment / Job Relevance (From TracerSurvey Table)
        $itRelated = TracerSurvey::where('related_to_course', true)->count();
        $notItRelated = TracerSurvey::where('related_to_course', false)->count();

        // Dynamic Chart Data: Alumni count grouped by course (From Alumni Table)
        $courseDistribution = Alumni::select('course', DB::raw('count(*) as total'))
            ->whereNotNull('course')
            ->groupBy('course')
            ->pluck('total', 'course');

        $courseLabels = $courseDistribution->keys()->toArray();
        $courseCounts = $courseDistribution->values()->toArray();

        return view('admin.dashboard', compact(
            'totalAlumni',
            'totalCourses',
            'surveySubmitted',
            'completionRate',
            'employed',
            'unemployed',
            'selfEmployed',
            'itRelated',
            'notItRelated',
            'courseLabels',
            'courseCounts'
        ));
    }
}