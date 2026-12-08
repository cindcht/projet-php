@section('title', 'Accueil')
@extends('base')

@section('content')
        <section>
            <h1>Mes compétences</h1>

            <ul id="picsprojects">

                @foreach ($listeCompetences as $competence) 

                    <li>

                        <?php
                        $card = [
                            'src' => asset($competence['photo']),
                            'alt' => $competence['nom'],
                            'href' => route('competence.show', ['id' => $competence['id']])
                        ];

                        view('components.card', compact('card'));
                        ?>

                        <a href="<?= route('competence.update', ['id' => $competence['id']]) ?>">
                            Modifier
                        </a>

                        <p>
                            <a href="<?= route('competence.delete', ['id' => $competence['id']]) ?>">
                                Supprimer
                            </a>
                        </p>

                    </li>

               @endforeach

            </ul>
        </section>

        <section>
            <a href="<?= route('competence.create') ?>">
                Ajouter une compétence
            </a>
        </section>

    @endsection