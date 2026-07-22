<?php

namespace App\Entity;

use App\Repository\EmpruntRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: EmpruntRepository::class)]
class Emprunt
{
    public const STATUT_EN_COURS = 'en_cours';
    public const STATUT_RETOURNE = 'retourne';
    public const STATUT_EN_RETARD = 'en_retard';

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 150)]
    #[Assert\NotBlank(message: "Le nom de l'emprunteur est obligatoire.")]
    private ?string $nomEmprunteur = null;

    #[ORM\Column(length: 180)]
    #[Assert\NotBlank(message: "L'email est obligatoire.")]
    #[Assert\Email(message: "Format d'email invalide.")]
    private ?string $emailEmprunteur = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private ?\DateTimeInterface $dateEmprunt = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private ?\DateTimeInterface $dateRetourPrevue = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $dateRetourEffective = null;

    #[ORM\Column(length: 20)]
    private ?string $statut = self::STATUT_EN_COURS;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $remarques = null;

    #[ORM\ManyToOne(inversedBy: 'emprunts')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Livre $livre = null;

    public function __construct()
    {
        $this->dateEmprunt = new \DateTime();
        $this->dateRetourPrevue = (new \DateTime())->modify('+14 days');
    }

    public function getId(): ?int { return $this->id; }
    public function getNomEmprunteur(): ?string { return $this->nomEmprunteur; }
    public function setNomEmprunteur(string $nom): static { $this->nomEmprunteur = $nom; return $this; }
    public function getEmailEmprunteur(): ?string { return $this->emailEmprunteur; }
    public function setEmailEmprunteur(string $email): static { $this->emailEmprunteur = $email; return $this; }
    public function getDateEmprunt(): ?\DateTimeInterface { return $this->dateEmprunt; }
    public function setDateEmprunt(\DateTimeInterface $date): static { $this->dateEmprunt = $date; return $this; }
    public function getDateRetourPrevue(): ?\DateTimeInterface { return $this->dateRetourPrevue; }
    public function setDateRetourPrevue(\DateTimeInterface $date): static { $this->dateRetourPrevue = $date; return $this; }
    public function getDateRetourEffective(): ?\DateTimeInterface { return $this->dateRetourEffective; }
    public function setDateRetourEffective(?\DateTimeInterface $date): static { $this->dateRetourEffective = $date; return $this; }
    public function getStatut(): ?string { return $this->statut; }
    public function setStatut(string $statut): static { $this->statut = $statut; return $this; }
    public function getRemarques(): ?string { return $this->remarques; }
    public function setRemarques(?string $remarques): static { $this->remarques = $remarques; return $this; }
    public function getLivre(): ?Livre { return $this->livre; }
    public function setLivre(?Livre $livre): static { $this->livre = $livre; return $this; }

    public function estEnRetard(): bool
    {
        if ($this->dateRetourEffective !== null) return false;
        return new \DateTime() > $this->dateRetourPrevue;
    }

    public function marquerCommeRetourne(?\DateTimeInterface $dateEffective = null): static
    {
        $this->dateRetourEffective = $dateEffective ?? new \DateTime();
        $this->statut = self::STATUT_RETOURNE;
        if ($this->livre) {
            $this->livre->incrementerStock();
        }
        return $this;
    }
}