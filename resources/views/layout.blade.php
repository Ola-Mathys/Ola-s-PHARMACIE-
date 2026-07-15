<!DOCTYPE html>
<html>
<head>
    <title>Mon site Laravel</title>
</head>
<body>

    <nav>
        <a href="/">Accueil</a> |
        <a href="/about">À propos</a> |
        <a href="/contact">Contact</a>
    </nav>

    <hr>

    @yield('content')

</body>
</html>