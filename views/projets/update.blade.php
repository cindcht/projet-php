@section('title', 'Accueil')
@extends('base')

@section('content')
        <h1>Modifier le projet</h1>

        <form action="" method="post" enctype="multipart/form-data">
            <fieldset>
                <?php
                $card = [
                    'src' => asset($projet['photo']),
                    'alt' => $projet['nom'],
                    'href' => route('projet.show', ['id' => $projet['id']])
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
                            value="<?= htmlspecialchars($projet['nom']) ?>"
                        >
                    </li>

                    <li>
                        <label for="description">Description</label>
                        <input
                            type="text"
                            name="description"
                            id="description"
                            value="<?= htmlspecialchars($projet['url']) ?>"
                        >
                    </li>
                </ul>
            </fieldset>

            <section class="form-buttons">
                <button type="submit" name="modifier">
                    Confirmer la modification
                </button>

                <a href="<?= route('projet.index') ?>" class="btn-cancel">
                    Annuler
                </a>
            </section>
        </form>
    @endsection 
