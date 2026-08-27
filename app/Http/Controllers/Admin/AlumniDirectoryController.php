<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Alumni;
use App\Models\TracerSurvey;
use Illuminate\Http\Request;

class AlumniDirectoryController extends Controller
{
    /**
     * Display the alumni directory with filters and calculated KPIs.
     */
    public function index(Request $request)
    {
        $query = Alumni::with(['user', 'user.tracerSurvey']);

        // Search Filter (Name, Student ID, or Company Name)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('student_id', 'like', "%{$search}%")
                  ->orWhereHas('user.tracerSurvey', function ($sq) use ($search) {
                      $sq->where('company_name', 'like', "%{$search}%");
                  });
            });
        }

        // Program / Course Filter
        if ($request->filled('program')) {
            $query->where('course', $request->program);
        }

        // Batch / Graduation Year Filter
        if ($request->filled('batch')) {
            $query->where('graduation_year', $request->batch);
        }

        // Fetch paginated results
        $paginatedAlumni = $query->latest()->paginate(10)->withQueryString();

        // Calculate KPI Metrics
        $totalRegistered = Alumni::count();
        $employedCount = TracerSurvey::whereIn('employment_status', ['Employed', 'Self-Employed'])->count();
        $employedPercentage = $totalRegistered > 0 ? round(($employedCount / $totalRegistered) * 100, 1) : 0;
        
        $verifiedCount = Alumni::whereHas('user', function ($q) {
            $q->whereNotNull('email_verified_at');
        })->count();

        $bsitCount = Alumni::where(function ($q) {
            $q->where('course', 'like', '%BSIT%')
              ->orWhere('course', 'like', '%BS Information Technology%');
        })->count();

        // Transform collection to match Blade view key expectations
        $alumniList = $paginatedAlumni->through(function ($alumnus) {
            $fullName = trim("{$alumnus->first_name} {$alumnus->last_name}") ?: ($alumnus->user->name ?? 'N/A');
            $names = explode(' ', $fullName);
            $initials = strtoupper(substr($names[0] ?? 'A', 0, 1) . (isset($names[1]) ? substr($names[1], 0, 1) : ''));

            $survey = $alumnus->user?->tracerSurvey;
            $status = $survey->employment_status ?? 'Seeking Employment';

            $statusBadge = match ($status) {
                'Employed' => 'bg-success',
                'Self-Employed' => 'bg-warning text-dark',
                default => 'bg-danger',
            };

            return [
                'id' => $alumnus->id,
                'name' => $fullName,
                'initials' => $initials ?: 'A',
                'bg_color' => 'bg-primary',
                'email' => $alumnus->user->email ?? 'N/A',
                'student_id' => $alumnus->student_id ?? 'N/A',
                'program' => $alumnus->course ?? 'N/A',
                'batch' => $alumnus->graduation_year ?? 'N/A',
                'status' => $status,
                'status_badge' => $statusBadge,
                'job_title' => $survey->job_position ?? 'N/A',
                'company' => $survey->company_name ?? 'N/A',
                'phone' => $alumnus->phone_number ?? 'N/A',
                'verified' => !is_null($alumnus->user?->email_verified_at),
            ];
        });

        return view('admin.alumni-index', compact(
            'alumniList',
            'paginatedAlumni',
            'totalRegistered',
            'employedPercentage',
            'verifiedCount',
            'bsitCount'
        ));
    }
}