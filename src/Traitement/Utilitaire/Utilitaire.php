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

}