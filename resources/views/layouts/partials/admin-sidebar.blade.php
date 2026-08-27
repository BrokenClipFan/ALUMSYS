<aside class="d-flex flex-column flex-shrink-0 p-3 text-white bg-dark-navy style="width: 260px; min-h-screen;">
    <!-- Brand Header -->
    <a href="{{ route('admin.dashboard') }}"
        class="d-flex align-items-center mb-4 me-md-auto text-white text-decoration-none px-2">
        <img src="{{ asset('images/logo.png') }}" alt="Logo" width="36" height="36" class="me-2 rounded-circle">
        <div class="lh-sm">
            <span class="fs-6 fw-bold d-block text-white">CCS Alumni</span>
            <small class="text-uppercase text-warning fw-semibold"
                style="font-size: 0.65rem; letter-spacing: 1px;">Admin Panel</small>
        </div>
    </a>

    <hr class="border-secondary opacity-25 my-2">

    <!-- Navigation Menu -->
    <ul class="nav nav-pills flex-column mb-auto gap-1">

        <!-- SECTION: OVERVIEW -->
        <li class="nav-header text-uppercase text-muted px-3 mt-3 mb-1"
            style="font-size: 0.7rem; font-weight: 700; letter-spacing: 1px;">
            Overview
        </li>
        <li class="nav-item">
            <a href="{{ route('admin.dashboard') }}"
                class="nav-link d-flex align-items-center gap-3 px-3 py-2 text-white {{ request()->routeIs('admin.dashboard*') ? 'active fw-bold' : 'opacity-75' }}">
                <i class="bi bi-speedometer2 fs-5 text-warning"></i>
                <span>Dashboard & Analytics</span>
            </a>
        </li>

        <!-- SECTION: RECORDS & SURVEYS -->
        <li class="nav-header text-uppercase text-muted px-3 mt-3 mb-1"
            style="font-size: 0.7rem; font-weight: 700; letter-spacing: 1px;">
            Management
        </li>
        <li class="nav-item">
            <a href="{{ route('admin.alumni.index') }}"
                class="nav-link d-flex align-items-center gap-3 px-3 py-2 text-white {{ request()->routeIs('admin.alumni*') ? 'active fw-bold' : 'opacity-75' }}">
                <i class="bi bi-people-fill fs-5 text-warning"></i>
                <span>Alumni Directory</span>
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('admin.tracer-surveys.index') }}"
                class="nav-link d-flex align-items-center gap-3 px-3 py-2 text-white {{ request()->routeIs('admin.tracer-surveys*') ? 'active fw-bold' : 'opacity-75' }}">
                <i class="bi bi-clipboard-data-fill fs-5 text-warning"></i>
                <span>Tracer Surveys</span>
            </a>
        </li>
    </ul>

    <hr class="border-secondary opacity-25 my-3">

    <!-- User Profile & Account Actions -->
    <div class="dropdown px-2">
        <div class="d-flex align-items-center gap-3 mb-3">
            <div class="avatar bg-primary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold"
                style="width: 38px; height: 38px;">
                {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 2)) }}
            </div>
            <div class="lh-1 text-truncate">
                <span
                    class="d-block text-white fw-semibold small text-truncate">{{ auth()->user()->name ?? 'Admin User' }}</span>
                <small class="text-muted"
                    style="font-size: 0.75rem;">{{ auth()->user()->email ?? 'admin@example.com' }}</small>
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
