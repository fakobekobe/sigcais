<?php

namespace App\Entity;

use App\Repository\CategorieOperationRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;

#[ORM\Entity(repositoryClass: CategorieOperationRepository::class)]
#[UniqueEntity(fields: 'categorie')]
class CategorieOperation
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255, unique: true)]
    #[Assert\NotBlank]
    private ?string $categorie = null;

    /**
     * @var Collection<int, TypeOperation>
     */
    #[ORM\OneToMany(targetEntity: TypeOperation::class, mappedBy: 'categorie', orphanRemoval: true)]
    private Collection $types;

    public function __construct()
    {
        $this->types = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCategorie(): ?string
    {
        return $this->categorie;
    }

    public function setCategorie(string $categorie): static
    {
        $this->categorie = $categorie;

        return $this;
    }

    /**
     * @return Collection<int, TypeOperation>
     */
    public function getTypes(): Collection
    {
        return $this->types;
    }

    public function addType(TypeOperation $type): static
    {
        if (!$this->types->contains(element: $type)) {
            $this->types->add(element: $type);
            $type->setCategorie(categorie: $this);
        }

        return $this;
    }

    public function removeType(TypeOperation $type): static
    {
        if ($this->types->removeElement(element: $type)) {
            // set the owning side to null (unless already changed)
            if ($type->getCategorie() === $this) {
                $type->setCategorie(categorie: null);
            }
        }

        return $this;
    }
}
