
<?php

$routes = [];

// $routes[] = [path, name, [controller, action]];
// $routes[] = [path, name, [controller, action]];
// path : url de la ressource. {param} indique l'utilisation d'un paramètre
// name : clé unique de la route
// controller : dossier où se trouve réllement la ressource
// action : nom du fichier de la ressource sans son extension



// ACCUEIL


$routes[] = ['/', 'home.index', ['home', 'index']];


// COMPETENCES


$routes[] = ['/competences', 'competence.index', ['competence', 'index']];

$routes[] = ['/competence/ajouter', 'competence.create', ['competence', 'create']];

$routes[] = ['/competence/afficher-{id}', 'competence.show', ['competence', 'show']];

$routes[] = ['/competence/modifier-{id}', 'competence.update', ['competence', 'update']];

$routes[] = ['/competence/supprimer-{id}', 'competence.delete', ['competence', 'delete']];



// PROJETS


$routes[] = ['/projets', 'projet.index', ['projet', 'index']];

$routes[] = ['/projet/ajouter', 'projet.create', ['projet', 'create']];

$routes[] = ['/projet/afficher-{id}', 'projet.show', ['projet', 'show']];

$routes[] = ['/projet/modifier-{id}', 'projet.update', ['projet', 'update']];

$routes[] = ['/projet/supprimer-{id}', 'projet.delete', ['projet', 'delete']];


// ERREUR 404


$routes[] = ['/erreur', 'error.index', ['error', 'index']];

return $routes;
