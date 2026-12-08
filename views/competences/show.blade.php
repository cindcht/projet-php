@section('title', 'Accueil')
@extends('base')

@section('content')
        <?php
        $card = [
            'src' => asset($competence['photo']),
            'alt' => $competence['nom'],
            'href' => route('competence.show', ['id' => $competence['id']]),
            'figcaption' => $competence['url']
        ];

        view('components.card', compact('card'));
        ?>
   @endsection
   
