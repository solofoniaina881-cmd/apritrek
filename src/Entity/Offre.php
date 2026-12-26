<?php

namespace App\Entity;

use App\Repository\OffreRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\HttpFoundation\File\File;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Vich\UploaderBundle\Mapping\Attribute as Vich;

#[ORM\Entity(repositoryClass: OffreRepository::class)]
class Offre
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 15)]
    private ?string $codeOffre = null;

    #[ORM\Column(length: 100)]
    private ?string $nomOffre = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $detailOffre = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTime $dateDebut = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTime $dateFIn = null;

    #[ORM\Column(length: 20, nullable: true)]
    private ?string $dureeOffre = null;

    #[ORM\Column(nullable: true)]
    private ?int $capaciteMax = null;

    #[ORM\Column(nullable: true)]
    private ?int $placeDisponible = null;

    #[ORM\Column(nullable: true)]
    private ?array $statusOffre = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $localisationOffre = null;

    #[ORM\Column(length: 100, nullable: true)]
    private ?string $destinationOffre = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $imageOffre = null;

    #[Vich\UploadableField( 
        mapping: 'offre',
        fileNameProperty: 'imageOffre'
    )]
    private ?File $imageFile = null;

    #[ORM\ManyToOne(inversedBy: 'offres')]
    private ?Services $service = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCodeOffre(): ?string
    {
        return $this->codeOffre;
    }

    public function setCodeOffre(string $codeOffre): static
    {
        $this->codeOffre = $codeOffre;

        return $this;
    }

    public function getNomOffre(): ?string
    {
        return $this->nomOffre;
    }

    public function setNomOffre(string $nomOffre): static
    {
        $this->nomOffre = $nomOffre;

        return $this;
    }

    public function getDetailOffre(): ?string
    {
        return $this->detailOffre;
    }

    public function setDetailOffre(?string $detailOffre): static
    {
        $this->detailOffre = $detailOffre;

        return $this;
    }

    public function getDateDebut(): ?\DateTime
    {
        return $this->dateDebut;
    }

    public function setDateDebut(\DateTime $dateDebut): static
    {
        $this->dateDebut = $dateDebut;

        return $this;
    }

    public function getDateFIn(): ?\DateTime
    {
        return $this->dateFIn;
    }

    public function setDateFIn(\DateTime $dateFIn): static
    {
        $this->dateFIn = $dateFIn;

        return $this;
    }

    public function getDureeOffre(): ?string
    {
        return $this->dureeOffre;
    }

    public function setDureeOffre(?string $dureeOffre): static
    {
        $this->dureeOffre = $dureeOffre;

        return $this;
    }

    public function getCapaciteMax(): ?int
    {
        return $this->capaciteMax;
    }

    public function setCapaciteMax(?int $capaciteMax): static
    {
        $this->capaciteMax = $capaciteMax;

        return $this;
    }

    public function getPlaceDisponible(): ?int
    {
        return $this->placeDisponible;
    }

    public function setPlaceDisponible(?int $placeDisponible): static
    {
        $this->placeDisponible = $placeDisponible;

        return $this;
    }

    public function getStatusOffre(): ?array
    {
        return $this->statusOffre;
    }

    public function setStatusOffre(?array $statusOffre): static
    {
        $this->statusOffre = $statusOffre;

        return $this;
    }

    public function getLocalisationOffre(): ?string
    {
        return $this->localisationOffre;
    }

    public function setLocalisationOffre(?string $localisationOffre): static
    {
        $this->localisationOffre = $localisationOffre;

        return $this;
    }

    public function getDestinationOffre(): ?string
    {
        return $this->destinationOffre;
    }

    public function setDestinationOffre(?string $destinationOffre): static
    {
        $this->destinationOffre = $destinationOffre;

        return $this;
    }

    public function getImageOffre(): ?string
    {
        return $this->imageOffre;
    }

    public function setImageOffre(?string $imageOffre): static
    {
        $this->imageOffre = $imageOffre;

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
            $this->updatedAt = new \DateTime();
        }

        return $this;
    }
    
    public function getService(): ?Services
    {
        return $this->service;
    }

    public function setService(?Services $service): static
    {
        $this->service = $service;

        return $this;
    }
}
