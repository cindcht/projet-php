
@section('title', 'Accueil')
@extends('base')

@section('content')
        <h1>Ajouter une compétence</h1>

        <form action="" method="post" enctype="multipart/form-data">

            <fieldset>
                <legend>Compétence</legend>

                <ul>
                    <li>
                        <label for="nom">Nom</label>
                        <input type="text" name="nom" id="nom">
                    </li>

                    <li>
                        <label for="description">Description</label>
                        <input type="text" name="description" id="description">
                    </li>
                </ul>
            </fieldset>

            <fieldset>
                <legend>Photo</legend>

                <ul>
                    <li>
                        <label for="photo">Photo</label>
                        <input type="file" name="photo" id="photo">
                    </li>
                </ul>
            </fieldset>

            <section class="form-buttons">
                <button type="submit" name="ajouter">Ajouter</button>

                <a href="<?= route('competence.index') ?>" class="btn-cancel">
                    Annuler
                </a>
            </section>

        </form>
    @endsection
