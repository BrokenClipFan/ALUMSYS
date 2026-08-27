<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CCS Alumni Portal</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background-color: #f7f5f0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #2b2b2b;
        }

        .navbar-custom {
            background-color: #0b192c;
        }

        .card-custom-header {
            background-color: #0b192c;
            color: #ffffff;
        }

        .card-header-amber {
            background-color: #d97706;
            color: #ffffff;
        }

        .card-header-red {
            background-color: #7f1d1d;
            color: #ffffff;
        }

        .btn-gold {
            background-color: #d97706;
            color: #ffffff;
            font-weight: 600;
        }

        .btn-gold:hover {
            background-color: #b45309;
            color: #ffffff;
        }

        .status-banner {
            background-color: #e6f4ea;
            border: 1px solid #a8e0b9;
            border-radius: 0.5rem;
        }
    </style>
</head>

<body>

    <!-- TOP NAVIGATION BAR -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom px-4 py-3 shadow-sm">
        <div class="container-fluid max-width-lg">
            <a class="navbar-brand d-flex align-items-center gap-2" href="#">
                <div class="bg-white rounded-circle p-1 d-flex align-items-center justify-content-center"
                    style="width: 40px; height: 40px;">
                    <i class="fa-solid fa-graduation-cap text-dark fs-5"></i>
                </div>
                <div>
                    <span class="fw-bold d-block lh-1 fs-5">CCS Alumni</span>
                    <small class="text-uppercase text-white-50" style="font-size: 0.65rem; letter-spacing: 1px;">Alumni
                        Portal</small>
                </div>
            </a>

            <div class="d-flex align-items-center gap-3">
                <div class="d-flex align-items-center gap-2 text-white">
                    <div class="bg-warning text-dark fw-bold rounded-circle d-flex align-items-center justify-content-center"
                        style="width: 36px; height: 36px;">
                        {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                    </div>
                    <div class="d-none d-sm-block text-end">
                        <span class="d-block fw-semibold lh-1"
                            style="font-size: 0.9rem;">{{ auth()->user()->name }}</span>
                        <small class="text-white-50" style="font-size: 0.75rem;">{{ auth()->user()->email }}</small>
                    </div>
                </div>
                <form action="{{ route('logout') }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit" class="btn btn-outline-light btn-sm d-flex align-items-center gap-1">
                        <i class="fa-solid fa-right-from-bracket"></i>
                        <span class="d-none d-md-inline">Logout</span>
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <!-- MAIN CONTAINER -->
    <div class="container my-4 my-md-5" style="max-width: 900px;">

        <!-- FLASH NOTIFICATION: SUCCESS -->
        @if (session('status'))
            <div class="alert alert-success alert-dismissible fade show mb-4 d-flex align-items-center gap-2 shadow-sm"
                role="alert">
                <i class="fa-solid fa-circle-check fs-5"></i>
                <div>{{ session('status') }}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <!-- FLASH NOTIFICATION: VALIDATION ERRORS SUMMARY -->
        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show mb-4 shadow-sm" role="alert">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <i class="fa-solid fa-triangle-exclamation fs-5"></i>
                    <strong>Please correct the errors in the form below:</strong>
                </div>
                <ul class="mb-0 ps-4 small">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <!-- HEADER -->
        <div class="text-center mb-4">
            <p class="text-uppercase fw-bold text-danger mb-1" style="font-size: 0.75rem; letter-spacing: 1.5px;">Alumni
                Portal</p>
            <h2 class="fw-bold fs-1">Welcome back, {{ auth()->user()->name }}.</h2>
            <p class="text-muted">Keep your profile updated and complete your alumni tracer information below.</p>
        </div>

        @if ($tracerSurvey)
            <div class="status-banner p-3 p-md-4 mb-4 d-flex align-items-start gap-3">
                <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center flex-shrink-0 mt-1"
                    style="width: 32px; height: 32px;">
                    <i class="fa-solid fa-check"></i>
                </div>
                <div class="flex-grow-1">
                    <h5 class="fw-bold text-success mb-1">Tracer Survey Submitted</h5>
                    <p class="text-secondary mb-0 small">Thank you for completing the survey. You can update your
                        information at any time below.</p>
                </div>
            </div>
        @endif

        <!-- CONSOLIDATED FORM -->
        <form action="{{ route('alumni.update') }}" method="POST">
            @csrf

            <!-- SECTION 1: PERSONAL INFORMATION -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header card-custom-header p-3 d-flex align-items-center gap-2">
                    <i class="fa-solid fa-address-card"></i>
                    <h5 class="mb-0 fw-bold fs-6">Personal Information</h5>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-muted">FIRST NAME *</label>
                            <input type="text" name="first_name"
                                class="form-control @error('first_name') is-invalid @enderror"
                                value="{{ old('first_name', $alumni->first_name ?? '') }}" required>
                            @error('first_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-muted">MIDDLE NAME</label>
                            <input type="text" name="middle_name"
                                class="form-control @error('middle_name') is-invalid @enderror"
                                value="{{ old('middle_name', $alumni->middle_name ?? '') }}">
                            @error('middle_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-muted">LAST NAME *</label>
                            <input type="text" name="last_name"
                                class="form-control @error('last_name') is-invalid @enderror"
                                value="{{ old('last_name', $alumni->last_name ?? '') }}" required>
                            @error('last_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">STUDENT ID *</label>
                            <input type="text" name="student_id"
                                class="form-control @error('student_id') is-invalid @enderror"
                                value="{{ old('student_id', $alumni->student_id ?? '') }}" required
                                placeholder="e.g. 2021-00123">
                            @error('student_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">COURSE *</label>
                            <input type="text" name="course"
                                class="form-control @error('course') is-invalid @enderror"
                                value="{{ old('course', $alumni->course ?? '') }}" required
                                placeholder="e.g. BS Information Technology">
                            @error('course')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">GRADUATION YEAR *</label>
                            <input type="number" name="graduation_year"
                                class="form-control @error('graduation_year') is-invalid @enderror"
                                value="{{ old('graduation_year', $alumni->graduation_year ?? '') }}" required
                                placeholder="2024">
                            @error('graduation_year')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">BIRTHDATE</label>
                            <input type="date" name="birthdate"
                                class="form-control @error('birthdate') is-invalid @enderror"
                                value="{{ old('birthdate', optional($alumni?->birthdate)->format('Y-m-d')) }}">
                            @error('birthdate')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">GENDER</label>
                            <select name="gender" class="form-select @error('gender') is-invalid @enderror">
                                <option value="">Select Gender</option>
                                @foreach (['Male', 'Female', 'Other'] as $option)
                                    <option value="{{ $option }}"
                                        {{ old('gender', $alumni->gender ?? '') === $option ? 'selected' : '' }}>
                                        {{ $option }}</option>
                                @endforeach
                            </select>
                            @error('gender')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">CIVIL STATUS</label>
                            <select name="civil_status"
                                class="form-select @error('civil_status') is-invalid @enderror">
                                <option value="">Select Status</option>
                                @foreach (['Single', 'Married', 'Widowed', 'Separated'] as $option)
                                    <option value="{{ $option }}"
                                        {{ old('civil_status', $alumni->civil_status ?? '') === $option ? 'selected' : '' }}>
                                        {{ $option }}</option>
                                @endforeach
                            </select>
                            @error('civil_status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">PHONE NUMBER</label>
                            <input type="text" name="phone_number"
                                class="form-control @error('phone_number') is-invalid @enderror"
                                value="{{ old('phone_number', $alumni->phone_number ?? '') }}"
                                placeholder="09123456789">
                            @error('phone_number')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">ADDRESS</label>
                            <input type="text" name="address"
                                class="form-control @error('address') is-invalid @enderror"
                                value="{{ old('address', $alumni->address ?? '') }}" placeholder="City, Province">
                            @error('address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- SECTION 2: SKILLS & BIOGRAPHY -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header card-header-amber p-3 d-flex align-items-center gap-2">
                    <i class="fa-solid fa-wand-magic-sparkles"></i>
                    <h5 class="mb-0 fw-bold fs-6">Skills & Overview</h5>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label small fw-bold text-muted">SKILLS</label>
                            <textarea name="skills" class="form-control @error('skills') is-invalid @enderror" rows="2"
                                placeholder="e.g. Laravel, PHP, MySQL, UI Design">{{ old('skills', $alumni->skills ?? '') }}</textarea>
                            @error('skills')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold text-muted">BIOGRAPHY</label>
                            <textarea name="biography" class="form-control @error('biography') is-invalid @enderror" rows="3"
                                placeholder="Tell fellow alumni a bit about your journey since graduating...">{{ old('biography', $alumni->biography ?? '') }}</textarea>
                            @error('biography')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- SECTION 3: TRACER SURVEY - EMPLOYMENT INFORMATION -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header card-custom-header p-3 d-flex align-items-center gap-2">
                    <i class="fa-solid fa-briefcase"></i>
                    <h5 class="mb-0 fw-bold fs-6">Tracer Survey: Employment Information</h5>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">EMPLOYMENT STATUS *</label>
                            <select name="employment_status"
                                class="form-select @error('employment_status') is-invalid @enderror">
                                <option value="">Select Status</option>
                                @foreach (['Employed', 'Self-Employed', 'Unemployed'] as $status)
                                    <option value="{{ $status }}"
                                        {{ old('employment_status', $tracerSurvey->employment_status ?? '') === $status ? 'selected' : '' }}>
                                        {{ $status }}</option>
                                @endforeach
                            </select>
                            @error('employment_status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">COMPANY NAME</label>
                            <input type="text" name="company_name"
                                class="form-control @error('company_name') is-invalid @enderror"
                                value="{{ old('company_name', $tracerSurvey->company_name ?? '') }}"
                                placeholder="e.g. Acme Corporation">
                            @error('company_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">JOB POSITION</label>
                            <input type="text" name="job_position"
                                class="form-control @error('job_position') is-invalid @enderror"
                                value="{{ old('job_position', $tracerSurvey->job_position ?? '') }}"
                                placeholder="e.g. Software Developer">
                            @error('job_position')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">COMPANY ADDRESS</label>
                            <input type="text" name="company_address"
                                class="form-control @error('company_address') is-invalid @enderror"
                                value="{{ old('company_address', $tracerSurvey->company_address ?? '') }}"
                                placeholder="City, Province">
                            @error('company_address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">DATE HIRED</label>
                            <input type="date" name="date_hired"
                                class="form-control @error('date_hired') is-invalid @enderror"
                                value="{{ old('date_hired', optional($tracerSurvey?->date_hired)->format('Y-m-d')) }}">
                            @error('date_hired')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">SALARY RANGE</label>
                            <select name="salary_range"
                                class="form-select @error('salary_range') is-invalid @enderror">
                                <option value="">Select Salary Range</option>
                                @foreach (['₱15,000 - ₱20,000', '₱20,000 - ₱30,000', '₱30,000 - ₱50,000', '₱50,000+'] as $range)
                                    <option value="{{ $range }}"
                                        {{ old('salary_range', $tracerSurvey->salary_range ?? '') === $range ? 'selected' : '' }}>
                                        {{ $range }}</option>
                                @endforeach
                            </select>
                            @error('salary_range')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">IS JOB RELATED TO COURSE?</label>
                            <select name="related_to_course"
                                class="form-select @error('related_to_course') is-invalid @enderror">
                                <option value="">Select Option</option>
                                <option value="1"
                                    {{ old('related_to_course', $tracerSurvey->related_to_course ?? '') == '1' ? 'selected' : '' }}>
                                    Yes</option>
                                <option value="0"
                                    {{ old('related_to_course', $tracerSurvey->related_to_course ?? '') == '0' ? 'selected' : '' }}>
                                    No</option>
                            </select>
                            @error('related_to_course')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- SECTION 4: EMPLOYMENT JOURNEY -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header card-header-red p-3 d-flex align-items-center gap-2">
                    <i class="fa-solid fa-route"></i>
                    <h5 class="mb-0 fw-bold fs-6">Employment Journey</h5>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">WAITING TIME BEFORE FIRST JOB</label>
                            <select name="waiting_time_before_first_job"
                                class="form-select @error('waiting_time_before_first_job') is-invalid @enderror">
                                <option value="">Select Duration</option>
                                @foreach (['1-3 months', '3-6 months', '6-12 months', '1+ year'] as $time)
                                    <option value="{{ $time }}"
                                        {{ old('waiting_time_before_first_job', $tracerSurvey->waiting_time_before_first_job ?? '') === $time ? 'selected' : '' }}>
                                        {{ $time }}</option>
                                @endforeach
                            </select>
                            @error('waiting_time_before_first_job')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">HOW DID YOU GET YOUR FIRST JOB?</label>
                            <select name="first_job_source"
                                class="form-select @error('first_job_source') is-invalid @enderror">
                                <option value="">Select Source</option>
                                @foreach (['School Placement / Job Fair', 'Online Job Portal (LinkedIn, Indeed)', 'Walk-in Application', 'Referral / Recommendation'] as $source)
                                    <option value="{{ $source }}"
                                        {{ old('first_job_source', $tracerSurvey->first_job_source ?? '') === $source ? 'selected' : '' }}>
                                        {{ $source }}</option>
                                @endforeach
                            </select>
                            @error('first_job_source')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- SUBMIT BUTTON -->
            <div class="d-flex justify-content-end mb-5">
                <button type="submit" class="btn btn-gold btn-lg px-5 shadow-sm d-flex align-items-center gap-2">
                    <i class="fa-solid fa-paper-plane"></i> Save & Submit Survey
                </button>
            </div>

        </form>
    </div>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/bootstrap.bundle.min.js"></script>
</body>

</html>
