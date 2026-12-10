@section('title', 'Accueil')
@extends('base')

@section('content')
    <h1>Supprimer le projet</h1>

    <form action="" method="post">
        <section class="form-buttons">
            <button type="submit" name="supprimer">
                Confirmer la suppression
            </button>

            <a href="{{ route('projet.index') }}" class="btn-cancel">
                Annuler
            </a>
        </section>
    </form>

    @include('components.card', [
        'card' => [
            'src' => asset($projet['photo']),
            'alt' => $projet['nom'],
            'href' => route('projet.show', ['id' => $projet['id']]),
        ],
    ]);
@endsection
