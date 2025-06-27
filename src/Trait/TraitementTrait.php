<?php

namespace App\Trait;

use App\Traitement\Interface\TraitementInterface;

Trait TraitementTrait
{
    private TraitementInterface $traitement;

    public function setTraitement(TraitementInterface $traitement) : void
    {
        $this->traitement = $traitement;
    }

    public function getTraitement() : TraitementInterface
    {
        return $this->traitement;
    }
}