<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TP Laravel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <header class="bg-dark text-white py-3">
        <div class="container">
            <h1 class="h4 m-0">TP Laravel</h1>
        </div>
    </header>

    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container">
            <div class="navbar-nav">
                <a class="nav-link" href="{{ route('home') }}">Accueil</a>
                <a class="nav-link" href="{{ route('products.index') }}">Produits</a>
                <a class="nav-link" href="{{ route('about') }}">À propos</a>
                <a class="nav-link" href="{{ route('contact') }}">Contact</a>
            </div>
        </div>
    </nav>

    <main class="container py-4">
        @yield('content')
    </main>

    <footer class="bg-dark text-white text-center py-3 mt-4">
        <p class="m-0">&copy; 2026 TP Laravel</p>
    </footer>
</body>
</html>
