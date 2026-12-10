@section('title', 'Accueil')
@extends('base')

@section('content')
    <section>
        <h1>{{ htmlspecialchars($projet['nom']) }}</h1>

        @include('components.card', [
            'card' => [
                'src' => asset($projet['photo']),
                'alt' => $projet['nom'],
                'href' => route('projet.show', ['id' => $projet['id']]),
                'figcaption' => $projet['url'],
            ],
        ]);
    </section>

    <a href="{{ route('projet.index') }}">Retour aux projets</a>
@endsection
