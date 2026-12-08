@section('title', 'Accueil')
@extends('base')

@section('content')
        <h1>Supprimer le projet</h1>

        <form action="" method="post">
            <section class="form-buttons">
                <button type="submit" name="supprimer">
                    Confirmer la suppression
                </button>

                <a href="<?= route('projet.index') ?>" class="btn-cancel">
                    Annuler
                </a>
            </section>
        </form>

        <?php
        $card = [
            'src' => $projet['photo'],
            'alt' => $projet['nom'],
            'href' => route('projet.show', ['id' => $projet['id']])
        ];

        view('components.card', compact('card'));
        ?>
   @endsection