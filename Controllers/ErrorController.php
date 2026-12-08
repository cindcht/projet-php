<?php
namespace App\Controllers;

class ErrorController
{
    public function index()
    {
        // Variables pour la vue
        $page_base = './';
        $page_title = 'Erreur 404';
        $page_styles = ['index'];

        // Affichage de la vue
        return view('home.index', compact(
            'page_base',
            'page_title',
            'page_styles'
        ));
    }
}