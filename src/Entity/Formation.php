<?php

namespace App\Entity;

use App\Repository\FormationRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\HttpFoundation\File\File;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Vich\UploaderBundle\Mapping\Attribute as Vich;

#[Vich\Uploadable]
#[ORM\Entity(repositoryClass: FormationRepository::class)]
#[ORM\HasLifecycleCallbacks]
class Formation
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 15)]
    private ?string $codeFormation = null;

    #[ORM\Column(length: 50, nullable: true)]
    private ?string $nomFormation = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $descriptionFormation = null;

    #[ORM\Column(length: 20, nullable: true)]
    private ?string $niveauFormation = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTime $dateDebutF = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTime $dateFinF = null;

    #[ORM\Column(length: 20, nullable: true)]
    private ?string $typeFormation = null;

    #[ORM\Column(length: 20, nullable: true)]
    private ?string $dureeFormation = null;

    #[ORM\Column(length: 25, nullable: true)]
    private ?string $domaineFormation = null;

    #[ORM\Column(nullable: true)]
    private ?int $capaciteMaxF = null;

    #[ORM\Column(length: 20, nullable: true)]
    private ?string $lieuFormation = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $imageFormation = null;

    #[Vich\UploadableField(
        mapping: 'formation',
        fileNameProperty: 'imageFormation'
    )]
    private ?File $imageFile = null;

    #[ORM\Column(nullable: true)]
    private ?array $modePaiement = null;

    #[ORM\Column(nullable: true)]
    private ?array $statusFormation = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $updatedAt = null;

    // Relation : une formation possède plusieurs inscriptions.
    /**
     * @var Collection<int, Inscription>
     */
    #[ORM\OneToMany(
        mappedBy: 'formation',
        targetEntity: Inscription::class
    )]
    private Collection $inscriptions;

    public function __construct()
    {
        $this->inscriptions = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCodeFormation(): ?string
    {
        return $this->codeFormation;
    }

    public function setCodeFormation(string $codeFormation): static
    {
        $this->codeFormation = $codeFormation;

        return $this;
    }

    public function getNomFormation(): ?string
    {
        return $this->nomFormation;
    }

    public function setNomFormation(?string $nomFormation): static
    {
        $this->nomFormation = $nomFormation;

        return $this;
    }

    public function getDescriptionFormation(): ?string
    {
        return $this->descriptionFormation;
    }

    public function setDescriptionFormation(?string $descriptionFormation): static
    {
        $this->descriptionFormation = $descriptionFormation;

        return $this;
    }

    public function getNiveauFormation(): ?string
    {
        return $this->niveauFormation;
    }

    public function setNiveauFormation(?string $niveauFormation): static
    {
        $this->niveauFormation = $niveauFormation;

        return $this;
    }

    public function getDateDebutF(): ?\DateTime
    {
        return $this->dateDebutF;
    }

    public function setDateDebutF(?\DateTime $dateDebutF): static
    {
        $this->dateDebutF = $dateDebutF;

        return $this;
    }

    public function getDateFinF(): ?\DateTime
    {
        return $this->dateFinF;
    }

    public function setDateFinF(?\DateTime $dateFinF): static
    {
        $this->dateFinF = $dateFinF;

        return $this;
    }

    public function getTypeFormation(): ?string
    {
        return $this->typeFormation;
    }

    public function setTypeFormation(?string $typeFormation): static
    {
        $this->typeFormation = $typeFormation;

        return $this;
    }

    public function getDureeFormation(): ?string
    {
        return $this->dureeFormation;
    }

    public function setDureeFormation(?string $dureeFormation): static
    {
        $this->dureeFormation = $dureeFormation;

        return $this;
    }

    public function getDomaineFormation(): ?string
    {
        return $this->domaineFormation;
    }

    public function setDomaineFormation(?string $domaineFormation): static
    {
        $this->domaineFormation = $domaineFormation;

        return $this;
    }

    public function getCapaciteMaxF(): ?int
    {
        return $this->capaciteMaxF;
    }

    public function setCapaciteMaxF(?int $capaciteMaxF): static
    {
        $this->capaciteMaxF = $capaciteMaxF;

        return $this;
    }

    public function getLieuFormation(): ?string
    {
        return $this->lieuFormation;
    }

    public function setLieuFormation(?string $lieuFormation): static
    {
        $this->lieuFormation = $lieuFormation;

        return $this;
    }

    public function getImageFormation(): ?string
    {
        return $this->imageFormation;
    }

    public function setImageFormation(?string $imageFormation): static
    {
        $this->imageFormation = $imageFormation;

        return $this;
    }

        public function getImageFile(): ?File
    {
        return $this->imageFile;
    }

    public function setImageFile(?File $imageFile): static
    {
        $this->imageFile = $imageFile;

        if ($imageFile instanceof UploadedFile) {
            $this->updatedAt = new \DateTimeImmutable();
        }

        return $this;
    }

    public function getModePaiement(): ?array
    {
        return $this->modePaiement;
    }

    public function setModePaiement(?array $modePaiement): static
    {
        $this->modePaiement = $modePaiement;

        return $this;
    }

    public function getStatusFormation(): ?array
    {
        return $this->statusFormation;
    }

    public function setStatusFormation(?array $statusFormation): static
    {
        $this->statusFormation = $statusFormation;

        return $this;
    }

    public function getCreatedAt(): ?\DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function setCreatedAt(?\DateTimeImmutable $createdAt): static
    {
        $this->createdAt = $createdAt;

        return $this;
    }

    public function getUpdatedAt(): ?\DateTimeImmutable
    {
        return $this->updatedAt;
    }

    public function setUpdatedAt(?\DateTimeImmutable $updatedAt): static
    {
        $this->updatedAt = $updatedAt;

        return $this;
    }

   #[ORM\PrePersist]
    public function setCreatedAtAutomatically(): void
    {
        if ($this->createdAt === null) {
            $this->createdAt = new \DateTimeImmutable();
        }
    }

    // Relation avec Inscription

    /**
     * @return Collection<int, Inscription>
     */
    public function getInscriptions(): Collection
    {
        return $this->inscriptions;
    }

    public function addInscription(Inscription $inscription): static
    {
        if (!$this->inscriptions->contains($inscription)) {
            $this->inscriptions->add($inscription);
            $inscription->setFormation($this);
        }

        return $this;
    }

    public function removeInscription(Inscription $inscription): static
    {
        if ($this->inscriptions->removeElement($inscription)) {
            if ($inscription->getFormation() === $this) {
                $inscription->setFormation(null);
            }
        }

        return $this;
    }

    // Affichage du nom dans les listes Symfony
    public function __toString(): string
    {
        return $this->nomFormation ?? 'Formation';
    }
}
