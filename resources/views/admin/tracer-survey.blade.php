<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tracer Surveys - CCS Alumni</title>

    <!-- Bootstrap 5 CSS & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            --bg-sidebar: #0f172a;
            --bg-body: #f8f6f0;
        }

        body {
            background-color: var(--bg-body);
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            min-height: 100vh;
        }

        .bg-dark-navy {
            background-color: var(--bg-sidebar) !important;
        }

        .sidebar-nav .nav-link {
            color: rgba(255, 255, 255, 0.75);
            transition: all 0.2s ease-in-out;
            border-radius: 0.375rem;
        }

        .sidebar-nav .nav-link:hover {
            color: #ffffff;
            background-color: rgba(255, 255, 255, 0.1);
        }

        .sidebar-nav .nav-link.active {
            color: #ffffff !important;
            background-color: rgba(255, 255, 255, 0.15) !important;
        }

        .table> :not(caption)>*>* {
            padding: 0.85rem 1rem;
            vertical-align: middle;
        }
    </style>
</head>

<body>
    <div class="d-flex min-vh-100">

        <!-- SIDEBAR NAVIGATION -->
        <aside class="d-flex flex-column flex-shrink-0 p-3 bg-dark-navy text-white sidebar-nav"
            style="width: 260px; min-height: 100vh;">
            <a href="{{ route('admin.dashboard') }}"
                class="d-flex align-items-center mb-3 me-md-auto text-white text-decoration-none px-2">
                <i class="bi bi-mortarboard-fill text-warning fs-3 me-2"></i>
                <div class="lh-sm">
                    <span class="fs-6 fw-bold d-block text-white">CCS Alumni</span>
                    <small class="text-uppercase text-warning fw-semibold"
                        style="font-size: 0.65rem; letter-spacing: 1px;">Admin Panel</small>
                </div>
            </a>

            <hr class="border-secondary opacity-25 my-2">

            <ul class="nav nav-pills flex-column mb-auto gap-1">
                <li class="nav-header text-uppercase text-muted px-3 mt-2 mb-1"
                    style="font-size: 0.7rem; font-weight: 700; letter-spacing: 1px;">Overview</li>
                <li class="nav-item">
                    <a href="{{ route('admin.dashboard') }}"
                        class="nav-link fw-bold d-flex align-items-center gap-3 px-3 py-2">
                        <i class="bi bi-speedometer2 fs-5 text-warning"></i>
                        <span>Dashboard & Analytics</span>
                    </a>
                </li>

                <li class="nav-header text-uppercase text-muted px-3 mt-3 mb-1"
                    style="font-size: 0.7rem; font-weight: 700; letter-spacing: 1px;">Management</li>
                <li class="nav-item">
                    <a href="{{ route('admin.alumni.index') }}"
                        class="nav-link d-flex align-items-center gap-3 px-3 py-2">
                        <i class="bi bi-people-fill fs-5 text-warning"></i>
                        <span>Alumni Directory</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.tracer-surveys.index') }}"
                        class="nav-link active d-flex align-items-center gap-3 px-3 py-2">
                        <i class="bi bi-clipboard-data-fill fs-5 text-warning"></i>
                        <span>Tracer Surveys</span>
                    </a>
                </li>
            </ul>

            <hr class="border-secondary opacity-25 my-3">

            <div class="px-2">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <div class="avatar bg-primary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold"
                        style="width: 36px; height: 36px;">
                        {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 2)) }}
                    </div>
                    <div class="lh-1 text-truncate">
                        <span
                            class="d-block text-white fw-semibold small text-truncate">{{ auth()->user()->name ?? 'Admin User' }}</span>
                        <small class="text-muted"
                            style="font-size: 0.72rem;">{{ auth()->user()->email ?? 'admin@example.com' }}</small>
                    </div>
                </div>

                <ul class="nav nav-pills flex-column gap-1">
                    <li>
                        <a href="{{ route('admin.profile') }}"
                            class="nav-link py-1 px-2 text-white-50 d-flex align-items-center gap-2 small">
                            <i class="bi bi-person-circle"></i> Profile
                        </a>
                    </li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                class="nav-link py-1 px-2 text-danger d-flex align-items-center gap-2 small w-100 bg-transparent border-0">
                                <i class="bi bi-box-arrow-right"></i> Logout
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </aside>

        <!-- MAIN TRACER SURVEY CONTENT -->
        <main class="flex-grow-1 p-4 overflow-auto">
            <div class="container-fluid p-0">

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <span class="text-uppercase text-muted fw-semibold small"
                            style="letter-spacing: 0.5px;">Management</span>
                        <h2 class="fw-bold m-0 text-dark">Graduate Tracer Surveys</h2>
                    </div>
                    <div class="d-flex gap-2">
                        {{-- <a href="{{ route('admin.tracer-surveys.export') }}" --}}
                        <a href="$"
                            class="btn btn-outline-secondary btn-sm d-flex align-items-center gap-2 rounded-2 bg-white shadow-sm">
                            <i class="bi bi-file-earmark-excel-fill text-success"></i> Export Responses (.xlsx)
                        </a>
                    </div>
                </div>

                <!-- KPI Overview Cards -->
                <div class="row g-3 mb-4">
                    <div class="col-md-3">
                        <div class="card border-0 shadow-sm rounded-3 p-3 bg-white">
                            <p class="text-muted text-uppercase mb-1 small fw-semibold">Submissions Received</p>
                            <div class="d-flex align-items-center justify-content-between">
                                <h3 class="fw-bold mb-0 text-dark">{{ $totalSubmissions }} / {{ $totalAlumni }}</h3>
                                <span class="badge bg-success bg-opacity-10 text-success">{{ $submissionRate }}%
                                    Rate</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card border-0 shadow-sm rounded-3 p-3 bg-white">
                            <p class="text-muted text-uppercase mb-1 small fw-semibold">Avg. Job Search Duration</p>
                            <h3 class="fw-bold mb-0 text-primary">1 - 3 Mos</h3>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card border-0 shadow-sm rounded-3 p-3 bg-white">
                            <p class="text-muted text-uppercase mb-1 small fw-semibold">Curriculum Alignment</p>
                            <h3 class="fw-bold mb-0 text-info">{{ $curriculumAlignment }}%</h3>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card border-0 shadow-sm rounded-3 p-3 bg-white">
                            <p class="text-muted text-uppercase mb-1 small fw-semibold">Avg. Initial Salary</p>
                            <h3 class="fw-bold mb-0 text-success">₱25k - ₱35k</h3>
                        </div>
                    </div>
                </div>

                <!-- Filter Bar -->
                <div class="card border-0 shadow-sm rounded-3 p-3 bg-white mb-4">
                    <form method="GET" action="{{ route('admin.tracer-surveys.index') }}"
                        class="row g-2 align-items-center">
                        <div class="col-md-5">
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-light border-end-0 text-muted"><i
                                        class="bi bi-search"></i></span>
                                <input type="text" name="search"
                                    class="form-control form-control-sm bg-light border-start-0"
                                    placeholder="Search respondent name or employer..."
                                    value="{{ request('search') }}">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <select name="program" class="form-select form-select-sm bg-light">
                                <option value="">All Academic Programs</option>
                                <option value="BSIT" {{ request('program') == 'BSIT' ? 'selected' : '' }}>BSIT
                                </option>
                                <option value="BSED" {{ request('program') == 'BSED' ? 'selected' : '' }}>BSED
                                </option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <select name="alignment" class="form-select form-select-sm bg-light">
                                <option value="">All Job Alignment</option>
                                <option value="related" {{ request('alignment') == 'related' ? 'selected' : '' }}>IT
                                    Related</option>
                                <option value="non-related"
                                    {{ request('alignment') == 'non-related' ? 'selected' : '' }}>Non-IT Related
                                </option>
                            </select>
                        </div>
                        <div class="col-md-2 d-flex gap-1">
                            <button type="submit" class="btn btn-dark btn-sm w-100">Filter</button>
                            <a href="{{ route('admin.tracer-surveys.index') }}" class="btn btn-light btn-sm border"
                                title="Reset Filters"><i class="bi bi-arrow-counterclockwise"></i></a>
                        </div>
                    </form>
                </div>

                <!-- Responses Table -->
                <div class="card border-0 shadow-sm rounded-3 bg-white overflow-hidden">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light border-bottom">
                                <tr class="text-uppercase text-muted small fw-semibold" style="font-size: 0.75rem;">
                                    <th>Respondent / Program</th>
                                    <th>Submission Date</th>
                                    <th>Employment Status</th>
                                    <th>First Job Timeframe</th>
                                    <th>Curriculum Relevance</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($surveys as $survey)
                                    @php
                                        $firstName =
                                            $survey->alumni->first_name ?? ($survey->user->name ?? 'Respondent');
                                        $lastName = $survey->alumni->last_name ?? '';
                                        $fullName = trim("{$firstName} {$lastName}");
                                        $initials = strtoupper(substr($firstName, 0, 1) . substr($lastName, 0, 1));
                                    @endphp
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center gap-3">
                                                <div class="avatar bg-primary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold"
                                                    style="width: 38px; height: 38px;">
                                                    {{ $initials ?: 'JS' }}
                                                </div>
                                                <div>
                                                    <h6 class="fw-bold m-0 text-dark">{{ $fullName }}</h6>
                                                    <small class="text-muted" style="font-size: 0.75rem;">
                                                        {{ $survey->alumni->course ?? 'BSIT' }} • Class of
                                                        {{ $survey->alumni->graduation_year ?? '2026' }}
                                                    </small>
                                                </div>
                                            </div>
                                        </td>
                                        <td><span
                                                class="text-secondary small fw-medium">{{ $survey->created_at->format('M d, Y') }}</span>
                                        </td>
                                        <td>
                                            <span class="badge bg-success bg-opacity-10 text-success px-2 py-1">
                                                {{ $survey->employment_status ?? 'Employed' }}
                                            </span>
                                        </td>
                                        <td class="fw-semibold text-dark">
                                            {{ $survey->time_to_first_job ?? '1 - 3 Months' }}</td>
                                        <td>
                                            <div class="d-flex align-items-center gap-1 text-warning">
                                                <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i
                                                    class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i
                                                    class="bi bi-star-fill"></i>
                                                <span class="text-muted ms-1 small">(Very Relevant)</span>
                                            </div>
                                        </td>
                                        <td class="text-end">
                                            <button class="btn btn-light btn-sm border text-primary fw-semibold px-3"
                                                data-bs-toggle="modal"
                                                data-bs-target="#viewSurveyModal{{ $survey->id }}">
                                                <i class="bi bi-file-earmark-text me-1"></i> View Full Response
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-4 text-muted">
                                            No tracer survey responses found matching your criteria.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Footer / Pagination -->
                    <div class="p-3 border-top d-flex align-items-center justify-content-between bg-white">
                        <small class="text-muted">Showing <strong>{{ $surveys->firstItem() ?? 0 }} to
                                {{ $surveys->lastItem() ?? 0 }}</strong> of
                            <strong>{{ $surveys->total() }}</strong> submissions</small>
                        <div>
                            {{ $surveys->links('pagination::bootstrap-5') }}
                        </div>
                    </div>
                </div>

            </div>
        </main>
    </div>

    <!-- DYNAMIC SURVEY RESPONSE DETAIL MODALS -->
    @foreach ($surveys as $survey)
        @php
            $firstName = $survey->alumni->first_name ?? ($survey->user->name ?? 'Respondent');
            $lastName = $survey->alumni->last_name ?? '';
            $fullName = trim("{$firstName} {$lastName}");
            $initials = strtoupper(substr($firstName, 0, 1) . substr($lastName, 0, 1));
        @endphp
        <div class="modal fade" id="viewSurveyModal{{ $survey->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content border-0 shadow">
                    <div class="modal-header bg-dark-navy text-white">
                        <h5 class="modal-title fw-bold fs-6"><i
                                class="bi bi-clipboard-check-fill text-warning me-2"></i>Tracer Survey Full Response
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-4">
                        <!-- Respondent Info Header -->
                        <div
                            class="p-3 bg-light rounded-3 border mb-4 d-flex align-items-center justify-content-between">
                            <div class="d-flex align-items-center gap-3">
                                <div class="avatar bg-primary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold fs-5"
                                    style="width: 48px; height: 48px;">
                                    {{ $initials ?: 'JS' }}
                                </div>
                                <div>
                                    <h5 class="fw-bold m-0">{{ $fullName }}</h5>
                                    <span class="text-muted small">
                                        {{ $survey->alumni->course ?? 'BSIT' }} • Class of
                                        {{ $survey->alumni->graduation_year ?? '2026' }} | ID:
                                        {{ $survey->alumni->student_id ?? 'N/A' }}
                                    </span>
                                </div>
                            </div>
                            <span class="badge bg-success">Submitted:
                                {{ $survey->created_at->format('M d, Y') }}</span>
                        </div>

                        <!-- Survey Answers Grid -->
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="p-3 border rounded-3 bg-white h-100">
                                    <small class="text-uppercase text-muted fw-bold d-block mb-1"
                                        style="font-size: 0.7rem;">1. Current Employment Status</small>
                                    <p class="fw-semibold text-dark m-0">
                                        {{ $survey->employment_status ?? 'Employed Full-time' }}</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="p-3 border rounded-3 bg-white h-100">
                                    <small class="text-uppercase text-muted fw-bold d-block mb-1"
                                        style="font-size: 0.7rem;">2. Present Occupation / Position</small>
                                    <p class="fw-semibold text-dark m-0">{{ $survey->job_position ?? 'N/A' }}</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="p-3 border rounded-3 bg-white h-100">
                                    <small class="text-uppercase text-muted fw-bold d-block mb-1"
                                        style="font-size: 0.7rem;">3. Company / Organization Name</small>
                                    <p class="fw-semibold text-dark m-0">{{ $survey->company_name ?? 'N/A' }}</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="p-3 border rounded-3 bg-white h-100">
                                    <small class="text-uppercase text-muted fw-bold d-block mb-1"
                                        style="font-size: 0.7rem;">4. Monthly Gross Income Range</small>
                                    <p class="fw-semibold text-dark m-0">
                                        {{ $survey->monthly_salary ?? '₱30,000 - ₱45,000' }}</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="p-3 border rounded-3 bg-white h-100">
                                    <small class="text-uppercase text-muted fw-bold d-block mb-1"
                                        style="font-size: 0.7rem;">5. Time to Land First Job</small>
                                    <p class="fw-semibold text-dark m-0">
                                        {{ $survey->time_to_first_job ?? '1 to 3 months' }}</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="p-3 border rounded-3 bg-white h-100">
                                    <small class="text-uppercase text-muted fw-bold d-block mb-1"
                                        style="font-size: 0.7rem;">6. Job Relatedness to College Degree</small>
                                    <p class="fw-semibold text-primary m-0">
                                        <i class="bi bi-check-circle-fill me-1"></i>
                                        {{ ucfirst($survey->job_alignment ?? 'Highly Related') }}
                                    </p>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="p-3 border rounded-3 bg-white">
                                    <small class="text-uppercase text-muted fw-bold d-block mb-1"
                                        style="font-size: 0.7rem;">7. Most Useful Skills Acquired in College</small>
                                    <div class="d-flex flex-wrap gap-1 mt-1">
                                        <span class="badge bg-light text-dark border">Network Configuration</span>
                                        <span class="badge bg-light text-dark border">Database Systems</span>
                                        <span class="badge bg-light text-dark border">Troubleshooting</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="p-3 border rounded-3 bg-white">
                                    <small class="text-uppercase text-muted fw-bold d-block mb-1"
                                        style="font-size: 0.7rem;">8. Feedback / Suggestions for CCS Curriculum</small>
                                    <p class="text-secondary small m-0 italic">
                                        "{{ $survey->feedback ?? 'Including more practical hands-on labs for enterprise networking tools greatly prepared me for my current role.' }}"
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-secondary btn-sm"
                            data-bs-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-primary btn-sm" onclick="window.print()">
                            <i class="bi bi-printer me-1"></i> Print Survey
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endforeach

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
