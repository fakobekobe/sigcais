<?php

namespace App\Traitement\Utilitaire;

use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Symfony\Component\Form\FormInterface;

abstract class Utilitaire
{
    /**
     * Résumé de getErreur :
     * Cette méthode reçoit un objet de type FormInterface et retourne la liste des erreurs
     * de cet objet dans un tableau.
     * @param \Symfony\Component\Form\FormInterface $form
     * @return array[] Tableau des erreurs avec pour clé le nom de chaque champ
     */
    public static function getErreur(FormInterface $form): array
    {
        $erreurs = [];
        foreach ($form->all() as $champ) {
            if (!$champ->isValid()) {
                foreach ($champ->getErrors() as $erreur) {
                    $erreurs[$champ->getName()][] = $erreur->getMessage();
                }
            }
        }
        return $erreurs;
    }

    /**
     * getOptionsSelect permet la création des options d'un select
     * @param mixed $objet La liste des objets qui devrons faire l'objet des options
     * @param string $label Le nom de la propriété manipulé
     * @param mixed $index L'ID de l'option sélectionnée
     * @return string La liste des options
     */
    public static function getOptionsSelect(mixed $objet, string $label, ?int $index = null): string
    {
        $options = "<option value=\"\">--- " . $label . " ---</option>";
        $selected = "";
        foreach ($objet as $o) {
            $selected = "";
            if ($index) if ($index == $o['id'])
                $selected = "selected";
            $value = ucfirst(string: $o['libelle']);
            $options .= "<option value=\"{$o['id']}\" $selected>$value</option>";

        }

        return $options;
    }

    /**
     * getListePages permet le retourner la liste des controlleurs
     * @param mixed $dossier est le chemin du dossier Controller
     * @return string[] la liste des controlleurs sans le surfixe Controlleur
     */
    public static function getListePages(?string $dossier = null): array
    {
        $dossier = $dossier ?: dirname(path: __DIR__, levels: 2) . DIRECTORY_SEPARATOR . 'Controller' . DIRECTORY_SEPARATOR;
        $liste_pages = [];
        $dossiers = glob(pattern: $dossier . '*');

        if ($dossiers) {
            foreach ($dossiers as $file) {
                $files = explode(separator: DIRECTORY_SEPARATOR, string: $file);
                $file_extension = $files[count(value: $files) - 1];
                $nom_fichier = explode(separator: '.', string: $file_extension)[0];
                //$liste_pages[] = $nom_fichier;
                $liste_pages[] = str_replace(search: 'Controller', replace: '', subject: $nom_fichier);
            }
        }

        return $liste_pages;
    }

    public static function chaineFormulaire(array $tableau, string $class, string $nom, string $input_name, string $type, mixed $data = null, ?ServiceEntityRepository $objetRepository = null): string
    {
        $tab = '<div class="row"><div class="col-lg-4 col-sm-12">';
        $i = 1;
        $checked = '';
        $id_gerants = [];
        $id_pages = [];

        $objet = $data;
        
        if ($objet) {
            if ($type == 'gerant') {
                // Cas du gerant
                $gerants = $objetRepository->findBy(criteria: ['groupe' => $objet]);
                foreach ($gerants as $gerant) {
                    $id_gerants[] = $gerant->getUser()->getId();
                }
            } elseif ($type == 'page') {
                // Cas du gerant
                $pages = $objetRepository->findBy(criteria: ['groupe' => $objet[0]->getGroupe()->getId(), 'droit' => $objet[0]->getDroit()->getId()]);
                foreach ($pages as $page) {
                    $id_pages[] = $page->getPage()->getId();
                }
            }

        }
        
        foreach ($tableau as $data) {
            $valeur = htmlspecialchars(string: ucfirst(string: $data->$nom()));
            if ($objet) {
                if ($type == 'groupe') {
                    // Cas du groupe
                    $checked = ($data->getId() == (is_array(value: $objet) ? $objet[0]->getGroupe()->getId() : $objet)) ? 'checked' : '';
                } elseif ($type == 'gerant') {
                    // Cas du gerant
                    $checked = in_array(needle: $data->getId(), haystack: $id_gerants) ? 'checked' : '';
                } elseif ($type == 'droit') {
                    // Cas du droit
                    $checked = ($data->getId() == $objet[0]->getDroit()->getId()) ? 'checked' : '';
                } elseif ($type == 'page') {
                    // Cas du gerant
                    $checked = in_array(needle: $data->getId(), haystack: $id_pages) ? 'checked' : '';
                }

            }

            $reference = $input_name . $data->getId();
            $tab .= "<div class=\"form-group mb-3\">
                <div class=\"custom-control custom-checkbox small\">
                <input type=\"checkbox\" name=\"{$input_name}[]\" id=\"labelgroupe$reference\" class =\"custom-control-input $class\" value=\"{$data->getId()}\" $checked>
                <label for=\"labelgroupe$reference\" class=\"custom-control-label\">$valeur</label></div></div>
                ";

            if (($i % 9 == 0)) {
                $tab .= "</div></div>
                    <hr style=\"box-shadow:3px 3px rgba(0,0,0,0.1);\">
                    <div class=\"row\">
                    <div class=\"col-md-4 col-sm-12\">                    
                    ";
            } elseif (($i % 3 == 0)) {
                $tab .= "</div>
                    <div class=\"col-md-4 col-sm-12\">
                    ";
            }

            $i++;
        }

        $tab .= "</div></div>";
        return $tab;
    }

}