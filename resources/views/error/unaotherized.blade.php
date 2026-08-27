<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 - Unauthorized Access | CCS Alumni</title>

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
    </style>
</head>
<body class="d-flex align-items-center justify-content-center min-vh-100 p-3">

    <div class="card border-0 shadow-sm rounded-4 bg-white p-4 p-md-5 text-center" style="max-width: 480px; width: 100%;">
        <div class="mb-4">
            <!-- Icon Badge -->
            <div class="d-inline-flex align-items-center justify-content-center bg-danger bg-opacity-10 text-danger rounded-circle p-4 mb-3" style="width: 90px; height: 90px;">
                <i class="bi bi-shield-lock-fill display-4"></i>
            </div>

            <!-- Error Info -->
            <span class="badge bg-danger bg-opacity-10 text-danger text-uppercase fw-bold px-3 py-1 mb-2" style="font-size: 0.75rem; letter-spacing: 1px;">
                Error 403
            </span>
            <h3 class="fw-bold text-dark m-0">Unauthorized Access</h3>
            <p class="text-muted small mt-2 mb-0">
                You do not have administrative permissions to view or perform actions on this page. If you believe this is an error, contact your system admin.
            </p>
        </div>

        <!-- Action Navigation Buttons -->
        <div class="d-flex flex-column flex-sm-row gap-2 justify-content-center">
            <a href="javascript:history.back()" class="btn btn-outline-secondary btn-sm px-3 py-2 fw-semibold rounded-2">
                <i class="bi bi-arrow-left me-1"></i> Go Back
            </a>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-dark btn-sm px-3 py-2 fw-semibold rounded-2 bg-dark-navy border-0">
                <i class="bi bi-house-door-fill me-1 text-warning"></i> Return to Dashboard
            </a>
        </div>
    </div>

</body>
</html>