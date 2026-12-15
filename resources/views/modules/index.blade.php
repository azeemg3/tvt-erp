<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>{{ config('app.name') }} | Modules</title>
    <link rel="icon" type="image/x-icon" href="{{ URL::asset('public/dist/img/favicon.ico') }}"/>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="{{ URL::asset('public/plugins/fontawesome-free/css/all.min.css') }}">
    <link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700" rel="stylesheet">
    <link rel="stylesheet" href="{{ URL::asset('public/dist/css/adminlte.min.css') }}">
    <link rel="stylesheet" href="{{ URL::asset('public/dist/css/style.css') }}">
    <!-- Dreams ERP theme skin (visual layer only) -->
    <link href="https://fonts.googleapis.com/css2?family=Geist:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ URL::asset('public/dist/css/dreams-theme.css') }}?v=4">
    <style>
        body.module-launcher {
            min-height: 100vh;
            background:
                radial-gradient(1200px 500px at 10% -10%, rgba(15, 118, 110, .10), transparent 60%),
                radial-gradient(900px 400px at 110% 110%, rgba(37, 99, 235, .08), transparent 60%),
                #f8f9fa;
        }
        .module-launcher .launcher-header h2 {
            font-weight: 700;
        }
    </style>
</head>
<body class="hold-transition module-launcher">
    <div class="container py-5">
        <div class="d-flex justify-content-between align-items-center mb-4 launcher-header">
            <div class="d-flex align-items-center">
                <span class="dt-brand-mark mr-3" style="width:44px;height:44px;font-size:1.2rem;">{{ mb_substr($company->name, 0, 1) }}</span>
                <div>
                    <h2 class="mb-0">{{ $company->name }}</h2>
                    <small class="text-muted">Welcome, {{ auth()->user()->name }} &mdash; choose a module to continue</small>
                </div>
            </div>
            <a href="{{ route('logout') }}" class="btn btn-default btn-sm">
                <i class="fas fa-sign-out-alt mr-1"></i> Logout
            </a>
        </div>

        <x-module-grid
            :tiles="$moduleTiles"
            variant="launcher"
            empty-title="No modules assigned"
            empty-message="Your account doesn't have access to any module yet. Please contact your administrator."
        />
    </div>

    <script src="{{ URL::asset('public/plugins/jquery/jquery.min.js') }}"></script>
    <script src="{{ URL::asset('public/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ URL::asset('public/dist/js/adminlte.js') }}"></script>
</body>
</html>
