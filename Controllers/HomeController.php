<?php
namespace App\Controllers;

class HomeController
{
    public function index()
    {
        $page_base = './';
        $page_styles = ['index'];

        return view('home.index', compact(
            'page_base',
            'page_styles'
        ));
    }
}

