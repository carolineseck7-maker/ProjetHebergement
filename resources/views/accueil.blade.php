@extends('layout')

@section('contenu')
<header>
    <h1>Bienvenue à l'Institut Teranga</h1>
    <p>Une école qui forme aux métiers du numérique.</p>
    <a class="bouton" href="#formations">Découvrir nos formations</a>
</header>
<main>
    <h2 id="formations">Nos formations</h2>
    <div class="grille">
        @foreach ($formations as $slug => $formation)
            <article>
                <h3>{{ $formation['titre'] }}</h3>
                <p>{{ $formation['description'] }}</p>
                <a class="bouton" href="{{ route('formation', $slug) }}">Voir la formation</a>
            </article>
        @endforeach
    </div>
</main>
@endsection