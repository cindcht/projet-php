@section('title', 'Accueil')
@extends('base')

@section('content')
        <section>
            <h1><?= htmlspecialchars($projet['nom']) ?></h1>

            <?php
            $card = [
                'src' => asset($projet['photo']),
                'alt' => $projet['nom'],
                'href' => route('projet.show', ['id' => $projet['id']]),
                'figcaption' => $projet['url']
            ];

            view('components.card', compact('card'));
            ?>
        </section>

        <a href="<?= route('projet.index') ?>">Retour aux projets</a>
  @endsection