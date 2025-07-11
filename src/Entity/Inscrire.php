<?php

namespace App\Entity;

use App\Repository\InscrireRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints AS Assert;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;

#[ORM\Entity(repositoryClass: InscrireRepository::class)]
#[UniqueEntity(fields: ['anneescolaire', 'eleve'], errorPath: 'eleve', message: "Cet élève est déjà inscrit dans cette année scolaire.")]
#[ORM\HasLifecycleCallbacks]
class Inscrire
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    private ?\DateTime $dateInscription = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    #[Assert\NotBlank]
    private ?AnneeScolaire $anneescolaire = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    #[Assert\NotBlank]
    private ?Classe $classe = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    #[Assert\NotBlank]
    private ?Eleve $eleve = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getDateInscription(): ?\DateTime
    {
        return $this->dateInscription;
    }

    public function setDateInscription(?\DateTime $dateInscription): static
    {
        $this->dateInscription = $dateInscription;

        return $this;
    }

    public function getAnneescolaire(): ?AnneeScolaire
    {
        return $this->anneescolaire;
    }

    public function setAnneescolaire(?AnneeScolaire $anneescolaire): static
    {
        $this->anneescolaire = $anneescolaire;

        return $this;
    }

    public function getClasse(): ?Classe
    {
        return $this->classe;
    }

    public function setClasse(?Classe $classe): static
    {
        $this->classe = $classe;

        return $this;
    }

    public function getEleve(): ?Eleve
    {
        return $this->eleve;
    }

    public function setEleve(?Eleve $eleve): static
    {
        $this->eleve = $eleve;

        return $this;
    }

    public function getDateHTML() : string
    {
        return ($this->getDateInscription())->format(format: "Y-m-d\\TH:i");
    }

    public function getDateAffichage() : string
    {
        return ($this->getDateInscription())->format(format: "d/m/Y à H:i");
    }

    /**
     * Cette méthode doit être public pour fonctionner
     * Elle est appelée avant chaque enregistrement
     */
    #[ORM\PrePersist]
    #[ORM\PreUpdate]
    public function automatisationDesDates() : void
    {
        if($this->getDateInscription() === null)
        {
            $this->setDateInscription(dateInscription: new \DateTime());
        }
    }
}
