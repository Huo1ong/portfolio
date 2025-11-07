<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Portfolio de Quentin')</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
<header>
    <h1 class="fade-in">Portfolio Quentin Guillou</h1>
    <p class="fade-in">Bienvenue sur mon Portfolio</p>
    <img src="images/moi.png" alt="photo" class="fade-in">
    <nav>
        <a href="/">Accueil</a>
        <a href="/projets">Projets</a>
        <a href="/contact">Contact</a>
    </nav>
</header>

<main>
    @yield('content')
</main>

<footer>
    <p>© {{ date('Y') }} Quentin Guillou</p>
</footer>
</body>
</html>
