<?php

namespace App\Traitement\Interface;

use Symfony\Component\HttpFoundation\JsonResponse;

interface TraitementInterface
{
    public const SUCCES = "SUCCES";
    public const ECHEC = "ECHEC";
    public function traitementActionAjouter(mixed $mixe = null, mixed $objet = null) : JsonResponse;
    public function traitementActionModifier(mixed $mixe = null, bool $select = false) : JsonResponse;
    public function traitementActionSupprimer(mixed $mixe = null) : JsonResponse;
    public function traitementActionLister(mixed $mixe = null) : JsonResponse;
    public function traitementActionCheck(mixed $mixe = null) : JsonResponse;
    public function traitementActionImprimer(mixed $mixe = null) : JsonResponse;
    public function traitementActionFormulaire(mixed $mixe = null) : JsonResponse;
    public function traitementActionAfficher(mixed $mixe = null) : JsonResponse;
}