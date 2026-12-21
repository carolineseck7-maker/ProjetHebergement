<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Institut Teranga</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <nav>
        <strong>Institut Teranga</strong>
        <span>
            <a href="{{ route('accueil') }}">Accueil</a>
            <a href="{{ route('accueil') }}#formations">Formations</a>
        </span>
    </nav>
    @yield('contenu')
    <footer>Institut Teranga, Dakar</footer>
</body>
</html>