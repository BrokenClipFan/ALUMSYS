<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard & Analytics - CCS Alumni</title>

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
    </style>
</head>

<body>
    <div class="d-flex min-vh-100">

        <!-- SIDEBAR NAVIGATION -->
        <aside class="d-flex flex-column flex-shrink-0 p-3 bg-dark-navy text-white sidebar-nav"
            style="width: 260px; min-height: 100vh;">
            <!-- Brand -->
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

            <!-- Links -->
            <ul class="nav nav-pills flex-column mb-auto gap-1">
                <li class="nav-header text-uppercase text-muted px-3 mt-2 mb-1"
                    style="font-size: 0.7rem; font-weight: 700; letter-spacing: 1px;">
                    Overview
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.dashboard') }}"
                        class="nav-link active fw-bold d-flex align-items-center gap-3 px-3 py-2">
                        <i class="bi bi-speedometer2 fs-5 text-warning"></i>
                        <span>Dashboard & Analytics</span>
                    </a>
                </li>

                <li class="nav-header text-uppercase text-muted px-3 mt-3 mb-1"
                    style="font-size: 0.7rem; font-weight: 700; letter-spacing: 1px;">
                    Management
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.alumni.index') }}"
                        class="nav-link d-flex align-items-center gap-3 px-3 py-2">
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

            <!-- Profile & Logout -->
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

        <!-- MAIN DASHBOARD CONTENT -->
        <main class="flex-grow-1 p-4 overflow-auto">
            <div class="container-fluid p-0">

                <!-- Header -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <span class="text-uppercase text-muted fw-semibold small"
                            style="letter-spacing: 0.5px;">Overview</span>
                        <h2 class="fw-bold m-0 text-dark">Dashboard & Analytics</h2>
                    </div>
                    <div class="text-end">
                        <small class="text-muted d-block">Status: <span
                                class="badge bg-success opacity-75">Active</span></small>
                        <small class="text-muted">{{ now()->format('M d, Y • h:i A') }}</small>
                    </div>
                </div>

                <!-- KPI Cards -->
                <div class="row g-3 mb-4">
                    <div class="col-xl-3 col-md-6">
                        <div class="card border-0 shadow-sm rounded-3 p-3 bg-white h-100">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <p class="text-muted text-uppercase mb-1 fw-semibold small">Total Alumni</p>
                                    <h2 class="fw-bold mb-0 text-dark">{{ $totalAlumni ?? 0 }}</h2>
                                </div>
                                <div class="rounded-3 p-3 bg-primary bg-opacity-10 text-primary">
                                    <i class="bi bi-people-fill fs-3"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6">
                        <div class="card border-0 shadow-sm rounded-3 p-3 bg-white h-100">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <p class="text-muted text-uppercase mb-1 fw-semibold small">Total Courses</p>
                                    <h2 class="fw-bold mb-0 text-dark">{{ $totalCourses ?? 0 }}</h2>
                                </div>
                                <div class="rounded-3 p-3 bg-info bg-opacity-10 text-info">
                                    <i class="bi bi-book-fill fs-3"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6">
                        <div class="card border-0 shadow-sm rounded-3 p-3 bg-white h-100">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <p class="text-muted text-uppercase mb-1 fw-semibold small">Survey Submitted</p>
                                    <h2 class="fw-bold mb-0 text-dark">{{ $surveySubmitted ?? 0 }}</h2>
                                </div>
                                <div class="rounded-3 p-3 bg-success bg-opacity-10 text-success">
                                    <i class="bi bi-file-earmark-check-fill fs-3"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6">
                        <div class="card border-0 shadow-sm rounded-3 p-3 bg-white h-100">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <p class="text-muted text-uppercase mb-1 fw-semibold small">Completion Rate</p>
                                    <h2 class="fw-bold mb-0 text-dark">{{ $completionRate ?? '0%' }}</h2>
                                </div>
                                <div class="rounded-3 p-3 bg-warning bg-opacity-10 text-warning">
                                    <i class="bi bi-pie-chart-fill fs-3"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Employment Breakdown Cards -->
                <div class="row g-3 mb-4">
                    <div class="col-md-3">
                        <div
                            class="card border-0 shadow-sm rounded-3 p-3 bg-white border-start border-4 border-success">
                            <p class="text-muted text-uppercase mb-1 small fw-semibold">Employed</p>
                            <h3 class="fw-bold mb-0 text-success">{{ $employed ?? 0 }}</h3>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card border-0 shadow-sm rounded-3 p-3 bg-white border-start border-4 border-danger">
                            <p class="text-muted text-uppercase mb-1 small fw-semibold">Unemployed</p>
                            <h3 class="fw-bold mb-0 text-danger">{{ $unemployed ?? 0 }}</h3>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div
                            class="card border-0 shadow-sm rounded-3 p-3 bg-white border-start border-4 border-warning">
                            <p class="text-muted text-uppercase mb-1 small fw-semibold">Self-Employed</p>
                            <h3 class="fw-bold mb-0 text-warning">{{ $selfEmployed ?? 0 }}</h3>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div
                            class="card border-0 shadow-sm rounded-3 p-3 bg-white border-start border-4 border-primary">
                            <p class="text-muted text-uppercase mb-1 small fw-semibold">IT Related Field</p>
                            <h3 class="fw-bold mb-0 text-primary">{{ $itRelated ?? 0 }}</h3>
                        </div>
                    </div>
                </div>

                <!-- Charts Row -->
                <div class="row g-4">
                    <!-- Alumni Per Course -->
                    <div class="col-lg-7">
                        <div class="card border-0 shadow-sm rounded-3 p-4 bg-white h-100">
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <h5 class="fw-bold m-0"><i
                                        class="bi bi-bar-chart-line-fill text-primary me-2"></i>Alumni Per Course</h5>
                                <span class="badge bg-light text-dark border">By Program</span>
                            </div>
                            <div style="position: relative; height: 260px;">
                                <canvas id="courseChart"></canvas>
                            </div>
                        </div>
                    </div>

                    <!-- Pie Charts -->
                    <div class="col-lg-5">
                        <div class="row g-3">
                            <div class="col-12">
                                <div class="card border-0 shadow-sm rounded-3 p-3 bg-white">
                                    <h6 class="fw-bold mb-2"><i
                                            class="bi bi-pie-chart-fill text-success me-2"></i>Employment Status</h6>
                                    <div style="height: 120px;" class="d-flex justify-content-center">
                                        <canvas id="employmentPieChart"></canvas>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="card border-0 shadow-sm rounded-3 p-3 bg-white">
                                    <h6 class="fw-bold mb-2"><i class="bi bi-briefcase-fill text-info me-2"></i>Job
                                        Alignment (IT Related)</h6>
                                    <div style="height: 120px;" class="d-flex justify-content-center">
                                        <canvas id="itRelatedPieChart"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </main>
    </div>

    <!-- Bootstrap 5 JS & Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // Bar Chart: Course Distribution
            new Chart(document.getElementById('courseChart'), {
                type: 'bar',
                data: {
                    labels: @json($courseLabels ?? []),
                    datasets: [{
                        label: 'Number of Alumni',
                        data: @json($courseCounts ?? []),
                        backgroundColor: '#82CA9D',
                        borderRadius: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                precision: 0
                            }
                        }
                    }
                }
            });

            // Doughnut Chart: Employment Status
            new Chart(document.getElementById('employmentPieChart'), {
                type: 'doughnut',
                data: {
                    labels: ['Employed', 'Unemployed', 'Self-Employed'],
                    datasets: [{
                        data: [
                            {{ $employed ?? 0 }},
                            {{ $unemployed ?? 0 }},
                            {{ $selfEmployed ?? 0 }}
                        ],
                        backgroundColor: ['#198754', '#dc3545', '#ffc107']
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false
                }
            });

            // Doughnut Chart: IT Related Jobs
            new Chart(document.getElementById('itRelatedPieChart'), {
                type: 'doughnut',
                data: {
                    labels: ['IT Related', 'Not IT Related'],
                    datasets: [{
                        data: [
                            {{ $itRelated ?? 0 }},
                            {{ $notItRelated ?? 0 }}
                        ],
                        backgroundColor: ['#0d6efd', '#6c757d']
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false
                }
            });
        });
    </script>
</body>

</html>
