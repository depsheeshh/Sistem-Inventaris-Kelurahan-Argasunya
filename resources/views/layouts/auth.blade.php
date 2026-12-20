<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title','Login - APLIKASI SARPRAS')</title>
    <link rel="icon" type="image/png" href="{{ asset('img/logo.png') }}">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f0f2f8;
            color: #1e293b;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .auth-wrapper {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
        }
        .auth-card {
            background: #fff;
            border-radius: 14px;
            box-shadow: 0 4px 16px rgba(59,91,219,0.07);
            width: 100%;
            max-width: 420px;
        }
        .auth-card .card-header {
            background: linear-gradient(135deg, #3b5bdb, #4dabf7);
            color: #fff;
            font-weight: 600;
            font-size: 1rem;
            border-radius: 14px 14px 0 0;
        }
        .app-footer {
            background: #fff;
            border-top: 1px solid #e2e8f0;
            padding: 14px;
            text-align: center;
            font-size: 0.78rem;
            color: #64748b;
        }
    </style>
</head>
<body>

<div class="auth-wrapper">
    @yield('content')
</div>

<footer class="app-footer">
    All Rights Reserved | © APLIKASI SARPRAS - 2026
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
