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

}