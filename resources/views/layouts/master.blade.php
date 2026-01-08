<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Soulayman Tech Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #121212; color: white; font-family: 'Segoe UI', sans-serif; }
        .navbar { border-bottom: 2px solid #8A2BE2; }
        .card { background-color: #1e1e1e; border: 1px solid #333; color: white; transition: transform 0.2s; }
        .card:hover { transform: translateY(-5px); border-color: #8A2BE2; }
        .btn-primary { background-color: #8A2BE2; border: none; }
        .btn-primary:hover { background-color: #7022b9; }
        footer { margin-top: 50px; padding: 20px; text-align: center; border-top: 1px solid #333; color: #777; }
    </style>
</head>
<body>

    <nav class="navbar navbar-dark bg-dark mb-4 p-3">
        <div class="container">
            <a class="navbar-brand fw-bold" href="/">
                <span style="color: #8A2BE2;">Soulayman</span>Store
            </a>
        </div>
    </nav>

    <div class="container">
        @yield('content')
    </div>

    <footer>
        &copy; 2026 Atelier Laravel. All rights reserved.
    </footer>

</body>
</html>