@section('title', 'Accueil')
@extends('base')

@section('content')
        <h1>Modifier une compétence</h1>

        <form action="" method="post" enctype="multipart/form-data">

            <fieldset>
                <?php
                $card = [
                    'src' => asset($competence['photo']),
                    'alt' => $competence['nom'],
                    'href' => route('competence.show', ['id' => $competence['id']])
                ];

                view('components.card', compact('card'));
                ?>

                <label for="photo">Modifier la photo</label>
                <input type="file" name="photo" id="photo">
            </fieldset>

            <fieldset>
                <ul>
                    <li>
                        <label for="nom">Nom</label>
                        <input
                            type="text"
                            name="nom"
                            id="nom"
                            value="<?= htmlspecialchars($competence['nom']) ?>"
                        >
                    </li>

                    <li>
                        <label for="url">Description</label>
                        <input
                            type="text"
                            name="url"
                            id="url"
                            value="<?= htmlspecialchars($competence['url']) ?>"
                        >
                    </li>
                </ul>
            </fieldset>

            <section class="form-buttons">
                <button type="submit" name="modifier">
                    Confirmer la modification
                </button>

                <a href="<?= route('competence.index') ?>" class="btn-cancel">
                    Annuler
                </a>
            </section>

    @endsection