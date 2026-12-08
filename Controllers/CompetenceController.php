<?php
namespace App\Controllers;

class CompetenceController
{
    public function index()
    {
        // Récupération des compétences
        $listeCompetences = all('competences');

        // Variables pour la vue
        $page_base = '../';
        $page_title = 'Compétences';
        $page_styles = ['projets'];

        return view('competences.index', compact(
            'listeCompetences',
            'page_base',
            'page_title',
            'page_styles'
        ));
    }

    public function create()
    {
        // Traitement du formulaire
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['ajouter'])) {

            // Récupération des données
            $nom = trim($_POST['nom'] ?? '');
            $url = trim($_POST['url'] ?? '');

            // Génération du slug unique
            $baseSlug = slug($nom);
            $slug = $baseSlug;
            $i = 1;

            $sql = "SELECT * FROM competences WHERE slug = :slug";
            $stmt = $db->prepare($sql);
            $stmt->execute(['slug' => $slug]);

            while ($stmt->fetch()) {
                $slug = "{$baseSlug}_{$i}";
                $stmt->execute(['slug' => $slug]);
                $i++;
            }

            // Gestion de la photo
            $relDir = '../';
            $photoDir = 'images/photos/';

            if (!is_dir($relDir . $photoDir)) {
                mkdir($relDir . $photoDir, 0755, true);
            }

            // Si une photo est envoyée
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

            // Redirection après succès
            return redirect('competences.index');
        }

        // Variables pour la vue
        $page_base = '../';
        $page_title = 'Ajouter une compétence';
        $page_styles = ['projets'];

        return view('competences.create', compact(
            'page_base',
            'page_title',
            'page_styles'
        ));
    }

    public function delete()
    {
        // Récupération de l'id
        $id = (int)getParams('id');

        // Récupération de la compétence
        $competence = find('competences', $id);

        // Si aucune compétence n'est trouvée
        if (!$competence) {
            return redirect('competence.index');
        }

        // Traitement du formulaire
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['supprimer'])) {

            // Suppression en base de données
            delete('competences', $id);

            // Dossier des photos
            $relDir = '../';

            // Suppression de la photo si elle existe
            if (is_file("{$relDir}{$competence['photo']}")) {
                unlink("{$relDir}{$competence['photo']}");
            }

            // Redirection
            return redirect('competence.index');
        }

        // Variables pour la vue
        $page_base = '../';
        $page_title = "Supprimer-{$competence['nom']}";
        $page_styles = ['projets'];

        return view('competences.delete', compact(
            'competence',
            'page_base',
            'page_title',
            'page_styles'
        ));
    }

    public function show()
    {
        // Récupération de l'id
        $id = (int)getParams('id');

        // Récupération de la compétence
        $competence = find('competences', $id);

        // Si aucune compétence n'est trouvée
        if (!$competence) {
            return redirect('competences.index');
        }

        // Variables pour la vue
        $page_base = '../';
        $page_title = 'Compétences';
        $page_styles = ['projets'];

        return view('competences.show', compact(
            'competence',
            'page_base',
            'page_title',
            'page_styles'
        ));
    }

    public function update()
    {
        // Récupération de l'id
        $id = (int)getParams('id');

        // Récupération de la compétence
        $competence = find('competences', $id);

        // Si aucune compétence n'est trouvée
        if (!$competence) {
            return redirect('competences.index');
        }

        // Traitement du formulaire
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['modifier'])) {

            // Ancien slug
            $oldSlug = $competence['slug'];

            // Récupération des données
            $nom = trim($_POST['nom'] ?? '');
            $url = trim($_POST['url'] ?? '');

            // Génération du slug
            $baseSlug = slug($nom);
            $slug = $baseSlug;
            $i = 1;

            while (where('competences', ['slug' => $slug])) {
                $slug = "{$baseSlug}_{$i}";
                $i++;
            }

            // Gestion de la photo
            $relDir = '../';
            $photoDir = 'images/photos/';

            // Conservation de la photo existante
            $photo = $competence['photo'];

            // Création du dossier si nécessaire
            if (!is_dir($relDir . $photoDir)) {
                mkdir($relDir . $photoDir, 0755, true);
            }

            // Chemin de l'ancienne photo
            $oldPathPhoto = "{$relDir}{$photo}";

            // Renommage de la photo si le slug change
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

            // Upload d'une nouvelle photo
            if (
                isset($_FILES['photo']) &&
                is_uploaded_file($_FILES['photo']['tmp_name'])
            ) {

                // Suppression de l'ancienne photo
                if (is_file("{$relDir}{$photo}")) {
                    unlink("{$relDir}{$photo}");
                }

                // Extension de la nouvelle photo
                $extension = strtolower(
                    pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION)
                );

                // Nouveau nom
                $photo = "{$photoDir}{$slug}.{$extension}";

                // Déplacement de la photo
                move_uploaded_file(
                    $_FILES['photo']['tmp_name'],
                    "{$relDir}{$photo}"
                );
            }

            // Mise à jour en base de données
            update('competences', compact(
                'nom',
                'photo',
                'url',
                'slug',
                'id'
            ));

            // Redirection après succès
            return redirect('competences.index');
        }

        // Variables pour la vue
        $page_base = '../';
        $page_title = "Modifier-{$competence['nom']}";
        $page_styles = ['projets'];

        return view('competences.update', compact(
            'competence',
            'page_base',
            'page_title',
            'page_styles'
        ));
    }
}
