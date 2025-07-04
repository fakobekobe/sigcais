<?php

namespace App\Entity;

use App\Repository\OperationRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints AS Assert;

#[ORM\Entity(repositoryClass: OperationRepository::class)]
#[ORM\HasLifecycleCallbacks]
class Operation
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: Types::TEXT)]
    #[Assert\NotBlank]
    private ?string $contenu = null;

    #[ORM\Column]
    #[Assert\NotBlank]
    #[Assert\Positive]
    private ?int $montant = null;

    #[ORM\Column(options: ['default' => 'CURRENT_TIMESTAMP'])]
    private ?\DateTime $dateEnre = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    #[Assert\NotBlank]
    private ?TypeOperation $type = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getContenu(): ?string
    {
        return $this->contenu;
    }

    public function setContenu(string $contenu): static
    {
        $this->contenu = $contenu;

        return $this;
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

    public function getDateEnre(): ?\DateTime
    {
        return $this->dateEnre;
    }

    public function setDateEnre(?\DateTime $dateEnre): static
    {
        $this->dateEnre = $dateEnre;

        return $this;
    }

    public function getType(): ?TypeOperation
    {
        return $this->type;
    }

    public function setType(?TypeOperation $type): static
    {
        $this->type = $type;

        return $this;
    }

    public function getDateHTML() : string
    {
        return ($this->getDateEnre())->format(format: "Y-m-d\\TH:i");
    }

    /**
     * Cette méthode doit être public pour fonctionner
     * Elle est appelée avant chaque enregistrement
     */
    #[ORM\PrePersist]
    #[ORM\PreUpdate]
    public function automatisationDesDates() : void
    {
        if($this->getDateEnre() === null)
        {
            $this->setDateEnre(dateEnre: new \DateTime());
        }
    }
}
