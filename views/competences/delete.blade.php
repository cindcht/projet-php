@section('title', 'Accueil')
@extends('base')

@section('content')
        <h1>Supprimer la compétence</h1>

       <form action="<?= route('competence.delete', ['id' => $competence['id']]) ?>" method="post">

    <button type="submit" name="supprimer">
        Confirmer la suppression
    </button>

    <a href="<?= route('competence.index') ?>">
        Annuler
    </a>

</form>

        <?php
        $card = [
            'src' => asset($competence['photo']),
            'alt' => $competence['nom'],
            'href' => route('competence.show', ['id' => $competence['id']])
        ];

        view('components.card', compact('card'));
        ?>

   @endsection