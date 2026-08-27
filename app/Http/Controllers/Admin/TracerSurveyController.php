<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Alumni;
use App\Models\TracerSurvey;
use Illuminate\Http\Request;

class TracerSurveyController extends Controller
{
    /**
     * Display a listing of tracer survey responses with KPI analytics and dynamic filters.
     */
    public function index(Request $request)
    {
        $query = TracerSurvey::with(['user', 'alumni']);

        // Search Filter (Respondent Name, Job Position, or Company)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('company_name', 'like', "%{$search}%")
                  ->orWhere('job_position', 'like', "%{$search}%")
                  ->orWhereHas('alumni', function ($sq) use ($search) {
                      $sq->where('first_name', 'like', "%{$search}%")
                        ->orWhere('last_name', 'like', "%{$search}%")
                        ->orWhere('student_id', 'like', "%{$search}%");
                  });
            });
        }

        // Academic Program Filter
        if ($request->filled('program')) {
            $query->whereHas('alumni', function ($q) use ($request) {
                $q->where('course', $request->program);
            });
        }

        // Job Alignment Filter
        if ($request->filled('alignment')) {
            $query->where('related_to_course', $request->alignment);
        }

        // Fetch paginated survey responses
        $surveys = $query->latest()->paginate(10)->withQueryString();

        // Calculate Overview KPIs
        $totalSubmissions = TracerSurvey::count();
        $totalAlumni = Alumni::count();
        $submissionRate = $totalAlumni > 0 ? round(($totalSubmissions / $totalAlumni) * 100, 1) : 0;

        $alignedCount = TracerSurvey::whereIn('related_to_course', ['related', 'highly_related'])->count();
        $curriculumAlignment = $totalSubmissions > 0 ? round(($alignedCount / $totalSubmissions) * 100, 1) : 0;

        return view('admin.tracer-survey', compact(
            'surveys',
            'totalSubmissions',
            'totalAlumni',
            'submissionRate',
            'curriculumAlignment'
        ));
    }

    /**
     * Export tracer survey responses as an Excel spreadsheet.
     */
    public function export()
    {
        // Placeholder for Maatwebsite/Laravel-Excel export response
        return redirect()->back()->with('success', 'Exporting survey response report...');
    }
}