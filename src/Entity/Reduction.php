<?php

namespace App\Entity;

use App\Repository\ReductionRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ReductionRepository::class)]
class Reduction
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?Inscrire $inscrire = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?MontantReduction $montantReduction = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getInscrire(): ?Inscrire
    {
        return $this->inscrire;
    }

    public function setInscrire(?Inscrire $inscrire): static
    {
        $this->inscrire = $inscrire;

        return $this;
    }

    public function getMontantReduction(): ?MontantReduction
    {
        return $this->montantReduction;
    }

    public function setMontantReduction(?MontantReduction $montantReduction): static
    {
        $this->montantReduction = $montantReduction;

        return $this;
    }
}
