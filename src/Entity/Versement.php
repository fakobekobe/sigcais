<?php

namespace App\Entity;

use App\Repository\VersementRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: VersementRepository::class)]
#[ORM\HasLifecycleCallbacks]
class Versement
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    #[Assert\NotBlank]
    #[Assert\Positive]
    private ?int $montant = null;

    #[ORM\Column]
    private ?\DateTime $dateVersement = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTime $dateSuppression = null;

    #[ORM\Column]
    private ?bool $supprimer = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?Inscrire $inscrire = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?User $user = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getMontant(): ?int
    {
        return $this->montant;
    }

    public function setMontant(int $montant): static
    {
        $this->montant = $montant;

        return $this;
    }

    public function getDateVersement(): ?\DateTime
    {
        return $this->dateVersement;
    }

    public function setDateVersement(\DateTime $dateVersement): static
    {
        $this->dateVersement = $dateVersement;

        return $this;
    }

    public function getDateSuppression(): ?\DateTime
    {
        return $this->dateSuppression;
    }

    public function setDateSuppression(\DateTime $dateSuppression): static
    {
        $this->dateSuppression = $dateSuppression;

        return $this;
    }

    public function isSupprimer(): ?bool
    {
        return $this->supprimer;
    }

    public function setSupprimer(bool $supprimer): static
    {
        $this->supprimer = $supprimer;

        return $this;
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

    public function getUser(): ?User
    {
        return $this->user;
    }

    public function setUser(?User $user): static
    {
        $this->user = $user;

        return $this;
    }

    /**
     * Cette méthode doit être public pour fonctionner
     * Elle est appelée avant chaque enregistrement
     */
    #[ORM\PrePersist]
    #[ORM\PreUpdate]
    public function automatisationDesDates() : void
    {
        if($this->getDateVersement() === null)
        {
            $this->setDateVersement(dateVersement: new \DateTime());
        }

        if($this->supprimer === true AND $this->getDateSuppression() === null)
        {
            $this->setDateSuppression(dateSuppression: new \DateTime());
        }
    }
}
