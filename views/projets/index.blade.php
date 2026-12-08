@section('title', 'Accueil')
@extends('base')

@section('content')
        <section>
            <h1>Mes créations / projets</h1>

            <p>Cliquez sur l'image pour avoir la description.</p>

            <ul id="picsprojects">

                 @foreach ($listeProjets as $projet) 

                    <li>
                        <?php
                        $card = [
                            'src' => asset($projet['photo']),
                            'alt' => $projet['nom'],
                            'href' => route('projet.show', ['id' => $projet['id']])
                        ];

                        view('components.card', compact('card'));
                        ?>

                        <a href="<?= route('projet.update', ['id' => $projet['id']]) ?>">
                            Modifier
                        </a>

                        <p>
                            <a href="<?= route('projet.delete', ['id' => $projet['id']]) ?>">
                                Supprimer
                            </a>
                        </p>
                    </li>

                 @endforeach

            </ul>
        </section>

        <section>
            <a href="<?= route('projet.create') ?>">Ajouter un projet</a>
        </section>
  @endsection
