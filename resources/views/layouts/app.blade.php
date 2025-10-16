<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thn's Cafe - @yield('title')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #fff8f0;
            font-family: 'Poppins', sans-serif;
        }
        nav.navbar {
            background-color: #5c3d2e;
        }
        nav a.nav-link, .navbar-brand {
            color: #fcebd1 !important;
            font-weight: 500;
        }
        nav a.nav-link:hover {
            color: #ffcf91 !important;
        }
        footer {
            background-color: #5c3d2e;
            color: #fcebd1;
            padding: 20px 0;
            text-align: center;
            margin-top: 50px;
        }
        .card {
            border: none;
            background-color: #fff3e0;
            box-shadow: 0 4px 6px rgba(92, 61, 46, 0.2);
        }
        .btn-primary {
            background-color: #c57b57;
            border: none;
        }
        .btn-primary:hover {
            background-color: #b36a47;
        }
    </style>
</head>
<body>

@include('partials.navbar')

<div class="container mt-5">
    @yield('content')
</div>

<footer>
    <p>© 2025 Thn’s Cafe | Warm Coffee & Cozy Vibes</p>
</footer>

</body>
</html>
