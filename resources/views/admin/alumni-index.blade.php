@php
    // Mock Alumni Dataset
    $alumniList = [
        [
            'id' => 1,
            'name' => 'John Ninyo Sismar',
            'initials' => 'JS',
            'bg_color' => 'bg-primary',
            'email' => 'john.sismar@example.com',
            'student_id' => '2022-0012',
            'program' => 'BSIT',
            'batch' => '2026',
            'status' => 'Employed',
            'status_badge' => 'bg-success',
            'job_title' => 'Network Engineer',
            'company' => 'TechCorp Solutions Cebu',
            'phone' => '+63 917 123 4567',
            'verified' => true,
        ],
        [
            'id' => 2,
            'name' => 'Maria Dela Cruz',
            'initials' => 'MD',
            'bg_color' => 'bg-info',
            'email' => 'maria.delacruz@example.com',
            'student_id' => '2022-0045',
            'program' => 'BSIT',
            'batch' => '2025',
            'status' => 'Employed',
            'status_badge' => 'bg-success',
            'job_title' => 'Full-Stack Developer',
            'company' => 'Innovate Tech PH',
            'phone' => '+63 918 987 6543',
            'verified' => true,
        ],
        [
            'id' => 3,
            'name' => 'Mark Anthony Ramos',
            'initials' => 'MR',
            'bg_color' => 'bg-warning',
            'email' => 'mark.ramos@example.com',
            'student_id' => '2021-0102',
            'program' => 'BSED',
            'batch' => '2024',
            'status' => 'Self-Employed',
            'status_badge' => 'bg-warning text-dark',
            'job_title' => 'Freelance IT Consultant',
            'company' => 'Self-Employed',
            'phone' => '+63 922 555 1234',
            'verified' => true,
        ],
        [
            'id' => 4,
            'name' => 'Angela Nicole Santos',
            'initials' => 'AS',
            'bg_color' => 'bg-purple text-white',
            'email' => 'angela.santos@example.com',
            'student_id' => '2022-0089',
            'program' => 'BSIT',
            'batch' => '2025',
            'status' => 'Seeking Employment',
            'status_badge' => 'bg-danger',
            'job_title' => 'N/A',
            'company' => 'N/A',
            'phone' => '+63 905 333 8899',
            'verified' => false,
        ],
    ];
@endphp

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alumni Directory - CCS Alumni</title>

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

        .bg-purple {
            background-color: #6f42c1 !important;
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
                        class="nav-link active d-flex align-items-center gap-3 px-3 py-2">
                        <i class="bi bi-people-fill fs-5 text-warning"></i>
                        <span>Alumni Directory</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.tracer-surveys.index') }}"
                        class="nav-link d-flex align-items-center gap-3 px-3 py-2">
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

        <!-- MAIN ALUMNI DIRECTORY CONTENT -->
        <main class="flex-grow-1 p-4 overflow-auto">
            <div class="container-fluid p-0">

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <span class="text-uppercase text-muted fw-semibold small"
                            style="letter-spacing: 0.5px;">Management</span>
                        <h2 class="fw-bold m-0 text-dark">Alumni Directory</h2>
                    </div>
                    <button
                        class="btn btn-warning fw-semibold btn-sm d-flex align-items-center gap-2 rounded-2 shadow-sm"
                        data-bs-toggle="modal" data-bs-target="#addAlumniModal">
                        <i class="bi bi-person-plus-fill"></i> Add New Alumni
                    </button>
                </div>

                <!-- KPI Metric Cards -->
                <div class="row g-3 mb-4">
                    <div class="col-md-3">
                        <div class="card border-0 shadow-sm rounded-3 p-3 bg-white">
                            <p class="text-muted text-uppercase mb-1 small fw-semibold">Total Registered</p>
                            <h3 class="fw-bold mb-0 text-dark">{{ count($alumniList) }}</h3>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card border-0 shadow-sm rounded-3 p-3 bg-white">
                            <p class="text-muted text-uppercase mb-1 small fw-semibold">Employed Graduates</p>
                            <h3 class="fw-bold mb-0 text-success">75.0%</h3>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card border-0 shadow-sm rounded-3 p-3 bg-white">
                            <p class="text-muted text-uppercase mb-1 small fw-semibold">Verified Accounts</p>
                            <h3 class="fw-bold mb-0 text-primary">3 / 4</h3>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card border-0 shadow-sm rounded-3 p-3 bg-white">
                            <p class="text-muted text-uppercase mb-1 small fw-semibold">BSIT Graduates</p>
                            <h3 class="fw-bold mb-0 text-info">3</h3>
                        </div>
                    </div>
                </div>

                <!-- Search and Filter Bar -->
                <div class="card border-0 shadow-sm rounded-3 p-3 bg-white mb-4">
                    <form method="GET" action="{{ route('admin.alumni.index') }}" class="row g-2 align-items-center">
                        <div class="col-md-5">
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-light border-end-0 text-muted"><i
                                        class="bi bi-search"></i></span>
                                <input type="text" name="search"
                                    class="form-control form-control-sm bg-light border-start-0"
                                    placeholder="Search by name, student ID, or company..."
                                    value="{{ request('search') }}">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <select name="program" class="form-select form-select-sm bg-light">
                                <option value="">All Programs</option>
                                <option value="BSIT">BSIT</option>
                                <option value="BSED">BSED</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <select name="batch" class="form-select form-select-sm bg-light">
                                <option value="">All Batches</option>
                                <option value="2026">Class of 2026</option>
                                <option value="2025">Class of 2025</option>
                                <option value="2024">Class of 2024</option>
                            </select>
                        </div>
                        <div class="col-md-2 d-flex gap-1">
                            <button type="submit" class="btn btn-dark btn-sm w-100">Filter</button>
                            <a href="{{ route('admin.alumni.index') }}" class="btn btn-light btn-sm border"
                                title="Reset Filters"><i class="bi bi-arrow-counterclockwise"></i></a>
                        </div>
                    </form>
                </div>

                <!-- Alumni List Table -->
                <div class="card border-0 shadow-sm rounded-3 bg-white overflow-hidden">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light border-bottom">
                                <tr class="text-uppercase text-muted small fw-semibold" style="font-size: 0.75rem;">
                                    <th>Alumni Member</th>
                                    <th>Student ID</th>
                                    <th>Program & Batch</th>
                                    <th>Current Role / Company</th>
                                    <th>Status</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($alumniList as $alumnus)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center gap-3">
                                                <div class="avatar {{ $alumnus['bg_color'] }} text-white rounded-circle d-flex align-items-center justify-content-center fw-bold"
                                                    style="width: 38px; height: 38px;">
                                                    {{ $alumnus['initials'] }}
                                                </div>
                                                <div>
                                                    <h6 class="fw-bold m-0 text-dark">
                                                        {{ $alumnus['name'] }}
                                                        @if ($alumnus['verified'])
                                                            <i class="bi bi-patch-check-fill text-primary ms-1"
                                                                title="Verified Alumni Account"></i>
                                                        @endif
                                                    </h6>
                                                    <small class="text-muted"
                                                        style="font-size: 0.75rem;">{{ $alumnus['email'] }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="fw-semibold text-dark">{{ $alumnus['student_id'] }}</td>
                                        <td>
                                            <span
                                                class="badge bg-light text-dark border me-1">{{ $alumnus['program'] }}</span>
                                            <span class="small text-muted">Class {{ $alumnus['batch'] }}</span>
                                        </td>
                                        <td>
                                            @if ($alumnus['job_title'] !== 'N/A')
                                                <div class="lh-sm">
                                                    <strong
                                                        class="d-block text-dark small">{{ $alumnus['job_title'] }}</strong>
                                                    <small class="text-muted">{{ $alumnus['company'] }}</small>
                                                </div>
                                            @else
                                                <span class="text-muted small">Not specified</span>
                                            @endif
                                        </td>
                                        <td>
                                            <span
                                                class="badge {{ $alumnus['status_badge'] }} bg-opacity-10 text-dark px-2 py-1">
                                                {{ $alumnus['status'] }}
                                            </span>
                                        </td>
                                        <td class="text-end">
                                            <button
                                                class="btn btn-light btn-sm border text-primary fw-semibold px-2 py-1"
                                                data-bs-toggle="modal"
                                                data-bs-target="#viewProfileModal{{ $alumnus['id'] }}">
                                                <i class="bi bi-eye-fill me-1"></i> Profile
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="p-3 border-top d-flex align-items-center justify-content-between bg-white">
                        <small class="text-muted">Showing <strong>1 to {{ count($alumniList) }}</strong> of
                            <strong>{{ count($alumniList) }}</strong> alumni</small>
                        <nav>
                            <ul class="pagination pagination-sm m-0">
                                <li class="page-item disabled"><a class="page-link" href="#">Previous</a></li>
                                <li class="page-item active"><a class="page-link" href="#">1</a></li>
                                <li class="page-item disabled"><a class="page-link" href="#">Next</a></li>
                            </ul>
                        </nav>
                    </div>
                </div>

            </div>
        </main>
    </div>

    <!-- PROFILE MODALS -->
    @foreach ($alumniList as $alumnus)
        <div class="modal fade" id="viewProfileModal{{ $alumnus['id'] }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow">
                    <div class="modal-header bg-dark-navy text-white">
                        <h5 class="modal-title fw-bold fs-6"><i
                                class="bi bi-person-badge-fill text-warning me-2"></i>Alumni Details</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-4">
                        <div class="text-center mb-4">
                            <div class="avatar {{ $alumnus['bg_color'] }} text-white rounded-circle d-flex align-items-center justify-content-center fw-bold fs-3 mx-auto mb-2"
                                style="width: 64px; height: 64px;">
                                {{ $alumnus['initials'] }}
                            </div>
                            <h5 class="fw-bold mb-0 text-dark">{{ $alumnus['name'] }}</h5>
                            <span class="badge bg-light text-dark border mt-1">{{ $alumnus['program'] }} • Class of
                                {{ $alumnus['batch'] }}</span>
                        </div>

                        <div class="list-group list-group-flush border-top border-bottom mb-3">
                            <div class="list-group-item d-flex justify-content-between py-2 px-0">
                                <span class="text-muted small">Student ID:</span>
                                <span class="fw-semibold small text-dark">{{ $alumnus['student_id'] }}</span>
                            </div>
                            <div class="list-group-item d-flex justify-content-between py-2 px-0">
                                <span class="text-muted small">Email Address:</span>
                                <span class="fw-semibold small text-dark">{{ $alumnus['email'] }}</span>
                            </div>
                            <div class="list-group-item d-flex justify-content-between py-2 px-0">
                                <span class="text-muted small">Contact Number:</span>
                                <span class="fw-semibold small text-dark">{{ $alumnus['phone'] }}</span>
                            </div>
                            <div class="list-group-item d-flex justify-content-between py-2 px-0">
                                <span class="text-muted small">Current Job:</span>
                                <span class="fw-semibold small text-dark">{{ $alumnus['job_title'] }}</span>
                            </div>
                            <div class="list-group-item d-flex justify-content-between py-2 px-0">
                                <span class="text-muted small">Company:</span>
                                <span class="fw-semibold small text-dark">{{ $alumnus['company'] }}</span>
                            </div>
                            <div class="list-group-item d-flex justify-content-between py-2 px-0">
                                <span class="text-muted small">Employment Status:</span>
                                <span
                                    class="badge {{ $alumnus['status_badge'] }} bg-opacity-10 text-dark">{{ $alumnus['status'] }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-secondary btn-sm"
                            data-bs-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-primary btn-sm"><i
                                class="bi bi-pencil-square me-1"></i> Edit Alumni Record</button>
                    </div>
                </div>
            </div>
        </div>
    @endforeach

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
