<?php

namespace App\Entity;

use App\Repository\LivreRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: LivreRepository::class)]
#[UniqueEntity(fields: ['isbn'], message: "Un livre avec cet ISBN existe déjà.")]
class Livre
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: "Le titre du livre est obligatoire.")]
    private ?string $titre = null;

    #[ORM\Column(length: 20, unique: true)]
    #[Assert\NotBlank(message: "L'ISBN est obligatoire.")]
    private ?string $isbn = null;

    #[ORM\Column(length: 100, nullable: true)]
    private ?string $editeur = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $datePublication = null;

    #[ORM\Column(nullable: true)]
    private ?int $nbPages = null;

    #[ORM\Column]
    #[Assert\PositiveOrZero(message: "Le stock ne peut pas être négatif.")]
    private ?int $stockTotal = 1;

    #[ORM\Column]
    private ?int $stockDisponible = 1;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $resume = null;

    #[ORM\ManyToOne(inversedBy: 'livres')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Auteur $auteur = null;

    #[ORM\ManyToOne(inversedBy: 'livres')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Categorie $categorie = null;

    #[ORM\OneToMany(targetEntity: Emprunt::class, mappedBy: 'livre')]
    private Collection $emprunts;

    public function __construct()
    {
        $this->emprunts = new ArrayCollection();
    }

    public function getId(): ?int { return $this->id; }
    public function getTitre(): ?string { return $this->titre; }
    public function setTitre(string $titre): static { $this->titre = $titre; return $this; }
    public function getIsbn(): ?string { return $this->isbn; }
    public function setIsbn(string $isbn): static { $this->isbn = $isbn; return $this; }
    public function getEditeur(): ?string { return $this->editeur; }
    public function setEditeur(?string $editeur): static { $this->editeur = $editeur; return $this; }
    public function getDatePublication(): ?\DateTimeInterface { return $this->datePublication; }
    public function setDatePublication(?\DateTimeInterface $date): static { $this->datePublication = $date; return $this; }
    public function getNbPages(): ?int { return $this->nbPages; }
    public function setNbPages(?int $nbPages): static { $this->nbPages = $nbPages; return $this; }
    public function getStockTotal(): ?int { return $this->stockTotal; }
    public function setStockTotal(int $stockTotal): static { $this->stockTotal = $stockTotal; return $this; }
    public function getStockDisponible(): ?int { return $this->stockDisponible; }
    public function setStockDisponible(int $stockDisponible): static { $this->stockDisponible = $stockDisponible; return $this; }
    public function getResume(): ?string { return $this->resume; }
    public function setResume(?string $resume): static { $this->resume = $resume; return $this; }
    public function getAuteur(): ?Auteur { return $this->auteur; }
    public function setAuteur(?Auteur $auteur): static { $this->auteur = $auteur; return $this; }
    public function getCategorie(): ?Categorie { return $this->categorie; }
    public function setCategorie(?Categorie $categorie): static { $this->categorie = $categorie; return $this; }

    public function getEmprunts(): Collection
    {
        return $this->emprunts;
    }

    public function estDisponible(): bool { return $this->stockDisponible > 0; }
    public function decrementerStock(): bool {
        if ($this->stockDisponible > 0) {
            $this->stockDisponible--;
            return true;
        }
        return false;
    }
    public function incrementerStock(): bool {
        if ($this->stockDisponible < $this->stockTotal) {
            $this->stockDisponible++;
            return true;
        }
        return false;
    }
}