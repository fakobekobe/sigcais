<?php

namespace App\Entity;

use App\Repository\TypeOperationRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;

#[ORM\Entity(repositoryClass: TypeOperationRepository::class)]
#[UniqueEntity(fields: ["categorie", "type"], errorPath:'type', message: 'Ce type est déjà associé à cette catégorie')]
class TypeOperation
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank]
    private ?string $type = null;

    #[ORM\ManyToOne(inversedBy: 'types')]
    #[ORM\JoinColumn(nullable: false)]
    private ?CategorieOperation $categorie = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getType(): ?string
    {
        return $this->type;
    }

    public function setType(string $type): static
    {
        $this->type = $type;

        return $this;
    }

    public function getCategorie(): ?CategorieOperation
    {
        return $this->categorie;
    }

    public function setCategorie(?CategorieOperation $categorie): static
    {
        $this->categorie = $categorie;

        return $this;
    }
}
