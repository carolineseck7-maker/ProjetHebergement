@extends('layout')

@section('contenu')
<header>
    <h1>{{ $formation['titre'] }}</h1>
    <p>{{ $formation['description'] }}</p>
</header>
<main>
    <p><strong>Durée :</strong> {{ $formation['duree'] }}</p>
    <h2>Au programme</h2>
    <ul>
        @foreach ($formation['matieres'] as $matiere)
            <li>{{ $matiere }}</li>
        @endforeach
    </ul>
    <a class="bouton" href="{{ route('accueil') }}#formations">Retour aux formations</a>
</main>
@endsection