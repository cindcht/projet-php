<?php

namespace App\Controllers;

class ProjetController
{
    public function index()
    {
        // ==============================
        // RÉCUPÉRATION DE LA LISTE
        // ==============================

        $listeProjets = all('projets');

        // ==============================
        // VARIABLES POUR LA VUE
        // ==============================

        $page_base = '../';
        $page_title = 'Projets';
        $page_styles = ['projets'];

        return view('projets.index', compact(
            'listeProjets',
            'page_base',
            'page_title',
            'page_styles'
        ));
    }

    public function create()
    {
        // ==============================
        // TRAITEMENT DU FORMULAIRE
        // ==============================

        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['ajouter'])) {

            // RÉCUPÉRATION DES DONNÉES

            $nom = trim($_POST['nom'] ?? '');
            $description = trim($_POST['description'] ?? '');

            // GÉNÉRATION DU SLUG UNIQUE

            $baseSlug = slug($nom);
            $slug = $baseSlug;
            $i = 1;

            while (where('projets', ['slug' => $slug])) {
                $slug = "{$baseSlug}_{$i}";
                $i++;
            }

            // GESTION DE LA PHOTO

            $relDir = '../';
            $photoDir = 'images/photos/';

            if (!is_dir($relDir . $photoDir)) {
                mkdir($relDir . $photoDir, 0755, true);
            }

            // Si une photo a été uploadée

            if (
                isset($_FILES['photo']) &&
                is_uploaded_file($_FILES['photo']['tmp_name'])
            ) {
                $extension = strtolower(
                    pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION)
                );

                $photo = "{$photoDir}{$slug}.{$extension}";

                move_uploaded_file(
                    $_FILES['photo']['tmp_name'],
                    "{$relDir}{$photo}"
                );

            } else {
                // Photo par défaut

                $photo = "{$photoDir}{$slug}.png";

                copy(
                    "{$relDir}{$photoDir}photo.png",
                    "{$relDir}{$photo}"
                );
            }

            // ENREGISTREMENT EN BASE DE DONNÉES

            insert('projets', compact(
                'nom',
                'description',
                'photo',
                'slug'
            ));

            // REDIRECTION

            return redirect('projets.index');
        }

        // ==============================
        // VARIABLES POUR LA VUE
        // ==============================

        $page_base = '../';
        $page_title = 'Ajouter un projet';
        $page_styles = ['projets'];

        return view('projets.create', compact(
            'page_base',
            'page_title',
            'page_styles'
        ));
    }

    public function delete()
    {
        // ==============================
        // RÉCUPÉRATION DE L'ID
        // ==============================

        $id = (int) getParams('id');

        // ==============================
        // RÉCUPÉRATION DU PROJET
        // ==============================

        $projet = find('projets', $id);

        if (!$projet) {
            return redirect('projets.index');
        }

        // ==============================
        // TRAITEMENT DU FORMULAIREs
        // ==============================

        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['supprimer'])) {

            // Suppression du projet en base de données

            delete('projets', $id);

            // Suppression de la photo

            $relDir = '../';

            if (is_file("{$relDir}{$projet['photo']}")) {
                unlink("{$relDir}{$projet['photo']}");
            }

            return redirect('projets.index');
        }

        // ==============================
        // VARIABLES POUR LA VUE
        // ==============================

        $page_base = '../';
        $page_title = "Supprimer-{$projet['nom']}";
        $page_styles = ['projets'];

        return view('projets.delete', compact(
            'projet',
            'page_base',
            'page_title',
            'page_styles'
        ));
    }

    public function show()
    {
        // ==============================
        // RÉCUPÉRATION DE L'ID
        // ==============================

        $id = (int) getParams('id');

        // ==============================
        // RÉCUPÉRATION DU PROJET
        // ==============================

        $projet = find('projets', $id);

        if (!$projet) {
            return redirect('projets.index');
        }

        // ==============================
        // VARIABLES POUR LA VUE
        // ==============================

        $page_base = '../';
        $page_title = 'Projets';
        $page_styles = ['projets'];

        return view('projets.show', compact(
            'projet',
            'page_base',
            'page_title',
            'page_styles'
        ));
    }

    public function update()
    {
        // ==============================
        // RÉCUPÉRATION DE L'ID
        // ==============================

        $id = (int) getParams('id');

        // ==============================
        // RÉCUPÉRATION DU PROJET
        // ==============================

        $projet = find('projets', $id);

        if (!$projet) {
            return redirect('projets.index');
        }

        // ==============================
        // TRAITEMENT DU FORMULAIRE
        // ==============================

        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['modifier'])) {

            // Sauvegarde de l'ancien slug

            $oldSlug = $projet['slug'];

            // RÉCUPÉRATION DES DONNÉES

            $nom = trim($_POST['nom'] ?? '');
            $description = trim($_POST['description'] ?? '');

            // GÉNÉRATION DU SLUG

            $baseSlug = slug($nom);
            $slug = $baseSlug;
            $i = 1;

            while (where('projets', ['slug' => $slug])) {
                $slug = "{$baseSlug}_{$i}";
                $i++;
            }

            // GESTION DE LA PHOTO

            $relDir = '../';
            $photoDir = 'images/photos/';

            // Par défaut, on conserve la photo existante

            $photo = $projet['photo'];

            if (!is_dir($relDir . $photoDir)) {
                mkdir($relDir . $photoDir, 0755, true);
            }

            $oldPathPhoto = "{$relDir}{$photo}";

            // RENOMMAGE DE LA PHOTO SI LE SLUG A CHANGÉ

            if ($oldSlug !== $slug && is_file($oldPathPhoto)) {

                $extension = pathinfo(
                    $oldPathPhoto,
                    PATHINFO_EXTENSION
                );

                $photo = "{$photoDir}{$slug}.{$extension}";

                rename(
                    $oldPathPhoto,
                    "{$relDir}{$photo}"
                );
            }

            // UPLOAD D'UNE NOUVELLE PHOTO

            if (
                isset($_FILES['photo']) &&
                is_uploaded_file($_FILES['photo']['tmp_name'])
            ) {
                if (is_file("{$relDir}{$photo}")) {
                    unlink("{$relDir}{$photo}");
                }

                $extension = strtolower(
                    pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION)
                );

                $photo = "{$photoDir}{$slug}.{$extension}";

                move_uploaded_file(
                    $_FILES['photo']['tmp_name'],
                    "{$relDir}{$photo}"
                );
            }

            // ==============================
            // MISE À JOUR EN BASE DE DONNÉES
            // ==============================

            update('projets', compact(
                'nom',
                'description',
                'photo',
                'slug',
                'id'
            ));

            // REDIRECTION

            return redirect('projets.index');
        }

        // ==============================
        // VARIABLES POUR LA VUE
        // ==============================

        $page_base = '../';
        $page_title = "Modifier-{$projet['nom']}";
        $page_styles = ['projets'];

        return view('projets.update', compact(
            'projet',
            'page_base',
            'page_title',
            'page_styles'
        ));
    }
}