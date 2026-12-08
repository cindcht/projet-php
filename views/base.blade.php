<!DOCTYPE html>
<html lang="en">
<head>
    
    <base href="<?= $page_base ?>">
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/stylesheet.css') }}">
    <link rel="stylesheet" href="{{ asset('css/colours.css') }}">
    <title>@yield('title', 'Accueil')</title>
    <?php
    foreach (($page_styles ?? []) as $style) {
        echo "    <link rel='stylesheet' href='css/{$style}.css'>\n";
    }
    ?>
    
</head>
<body>
    <header id="headeranim">Mon Portfolio
        <p>
        <nav>
            <ul>
            <li><a href="<?= route("home.index") ?>">Accueil</a></li>
            <li><a href="<?= route("competence.index") ?>">Compétences</a></li>
            <li><a href="<?= route("projet.index") ?>">Projets</a></li>
            
           </ul>
        </nav>
        </p>
    </header>
    <main>
    
    @yield('content')
         
    </main>
    <footer> Cindy DAUCHART - Mon portfolio </footer>
</body>
</html>