<?php

namespace App\Traitement\Utilitaire;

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
    public static function getErreur(FormInterface $form) : array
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
    public static function getOptionsSelect(mixed $objet, string $label, ?int $index = null) : string
    {
        $options = "<option value=\"\">--- ". $label ." ---</option>";
        $selected = "";
        foreach($objet as $o)
        {
            $selected = "";
            if($index) if($index == $o['id']) $selected = "selected";
            $value = ucfirst(string: $o['libelle']);
            $options .= "<option value=\"{$o['id']}\" $selected>$value</option>";
            
        } 

        return $options;
    }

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

}