<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $nom }}</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <header>
        <h1>{{ $nom }}</h1>
        <p>{{ $presentation }}</p>
    </header>

    <main>
        <h2>Nos formations</h2>
        @foreach ($formations as $formation)
            <article>
                <h3>{{ $formation['titre'] }}</h3>
                <p>{{ $formation['description'] }}</p>
            </article>
        @endforeach
    </main>
</body>
</html>