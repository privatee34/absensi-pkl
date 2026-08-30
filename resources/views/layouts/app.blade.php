<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Sistem Absensi Peserta PKL')</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Google Fonts (Plus Jakarta Sans) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Leaflet JS CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

    <style>
        :root {
            --bs-body-font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            --primary-navy: #1e3a8a;
            --primary-blue: #2563eb;
            --bg-light: #f8fafc;
            --card-radius: 18px;
        }

        body {
            font-family: var(--bs-body-font-family);
            background-color: var(--bg-light);
            color: #1e293b;
            -webkit-tap-highlight-color: transparent;
        }

        .card-custom {
            border: none;
            border-radius: var(--card-radius);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.04);
            background: #ffffff;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .btn-custom-primary {
            background-color: var(--primary-blue);
            color: #ffffff;
            border: none;
            border-radius: 14px;
            padding: 12px 20px;
            font-weight: 600;
            transition: all 0.2s ease;
        }

        .btn-custom-primary:hover, .btn-custom-primary:focus {
            background-color: var(--primary-navy);
            color: #ffffff;
            box-shadow: 0 6px 15px rgba(37, 99, 235, 0.3);
        }

        .badge-status {
            padding: 6px 12px;
            border-radius: 30px;
            font-weight: 600;
            font-size: 0.82rem;
        }

        .toast-container {
            z-index: 1090;
        }

        /* Mobile Bottom Nav Spacer */
        .mb-bottom-nav-spacer {
            padding-bottom: 90px;
        }
    </style>
    @stack('styles')
</head>
<body>

    @yield('content')

    <!-- Bootstrap 5 Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    @include('components.toast')

    @stack('scripts')
</body>
</html>
