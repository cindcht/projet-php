<?php

// permet de gÃ©nÃ©rer un slug Ã  partir d'une chaÃ®ne de caractÃ¨res
// un slug doit Ãªtre url-friendly, c'est Ã  dire sans espaces ni caractÃ¨res spÃ©ciaux
// ex: "Jean Dupont" â†’ "jean-dupont"
function slug(string $string): string
{
    // Supprimer les espaces inutiles
    $string = trim($string);

    // Convertir en minuscules (UTF-8 compatible)
    $string = mb_strtolower($string, 'UTF-8');

    // Remplacer les caractÃ¨res accentuÃ©s
    $string = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $string);

    // Remplacer tout ce qui nâ€™est pas lettre ou chiffre par un tiret
    $string = preg_replace('/[^a-z0-9]+/', '-', $string);

    // Supprimer les tirets multiples
    $string = preg_replace('/-+/', '-', $string);

    // Supprimer les tirets en dÃ©but et fin
    return trim($string, '-');
}

function redirect(string $routeName, array $vars = []): void
{
    // GÃ©nÃ©ration de l'URL Ã  partir du nom de la route
    $url = route($routeName, $vars);
    // Redirection HTTP
    header("Location: " . $url);
    exit;
}

// permet de rechercher la route correspondant Ã  l'url
function getRoute(array $routes, string $url): ?array
{
    foreach ($routes as $route) {

        // RÃ©cupÃ¨re le chemin de la route
        $path = $route[0];

        // Transforme {parametre} en groupe nommÃ©
        // Exemple : {slug} devient (?P<slug>[^/]+)
        $pattern = preg_replace(
            '/\{(\w+)\}/',
            '(?P<$1>[^/]+)',
            $path
        );

        // Ajoute les dÃ©limiteurs de l'expression rÃ©guliÃ¨re
        $pattern = '#^' . $pattern . '$#';

        // VÃ©rifie si l'URL correspond Ã  la route
        if (preg_match($pattern, $url, $matches)) {

            // Conserve uniquement les paramÃ¨tres nommÃ©s
            $params = array_filter(
                $matches,
                'is_string',
                ARRAY_FILTER_USE_KEY
            );

            return [
                'controller' => $route[2][0],
                'action' => $route[2][1],
                'params' => $params
            ];
        }
    }

    // Aucune route trouvÃ©e
    return null;
}

// permet de retourner la valeur d'un paramÃ¨tre
function getParams(string $key): ?string
{
    global $route;
    return $route['params'][$key] ?? null;
}

// permet de gÃ©nÃ©rer l'uri Ã  partir du nom de la route
// route('personne.index') => '/personnes'
// route('personne.show', ['id'=>1]) => '/afficher-personne-1'
function route(string $name, array $params = []): string
{
    global $routes;

    // Recherche la route Ã  partir de son nom
    foreach ($routes as $route) {

        if ($route[1] !== $name) {
            continue;
        }

        // RÃ©cupÃ¨re l'URL de la route
        $url = $route[0];

        // Remplace les paramÃ¨tres de l'URL
        // Exemple : {slug} devient jean-dupont
        foreach ($params as $key => $value) {
            $url = str_replace('{' . $key . '}', $value, $url);
        }

        // RÃ©cupÃ¨re le dossier de l'application
        // Ã  partir du script d'entrÃ©e public/index.php
        $basePath = str_replace(
            '\\',
            '/',
            dirname($_SERVER['SCRIPT_NAME'])
        );

        // Assemble le chemin de base et l'URL de la route
        return rtrim($basePath, '/') . '/' . ltrim($url, '/');
    }

    // Aucune route ne correspond au nom demandÃ©
    return '';
}

// permet d'appeler la vue en fonction de sa clÃ©
// function view(string $name, array $data = []): void
// {
//     global $blade;

//     echo $blade->run($name, $data);
// }

// Permet d'appeler une vue Blade ou PHP
function view(string $name, array $data = []): void
{
    global $blade;

    // Conversion des points en slashs
    $url = str_replace(".", "/", $name);

    // Chemin de base des vues 
    $base = __DIR__ .  "/views/$url";

    // On cherche d'abord une vue Blade
    if (is_file("$base.blade.php")) {
        echo $blade->run($name, $data);
        return;
    }

    // Sinon, on cherche une vue PHP classique
    if (is_file("$base.php")) {
        extract($data, EXTR_SKIP);
        require "$base.php";
        return;
    }

    // Sinon, on cherche un index.php dans le dossier
    if (is_file("$base/index.php")) {
        extract($data, EXTR_SKIP);
        require "$base/index.php";
        return;
    }

    // Aucune vue trouvÃ©e
    echo "La vue $name est introuvable.";
}

function asset($path): string
{
    
    $basePath = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));

    return rtrim($basePath, '/') . '/' . ltrim($path, '/');
}


function path(): string
{
    // RÃ©cupÃ¨re le chemin demandÃ©, sans les paramÃ¨tres GET
    $requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

    // RÃ©cupÃ¨re le dossier de base de l'application
    $basePath = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));

    // Supprime le chemin de base s'il est prÃ©sent
    if (str_starts_with($requestUri, $basePath)) {
        $requestUri = substr($requestUri, strlen($basePath));
    }

    // Normalise le chemin en ajoutant un seul / au dÃ©but
    return '/' . ltrim($requestUri, '/');
}