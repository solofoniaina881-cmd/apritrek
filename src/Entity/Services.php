<?php

namespace App\Entity;

use App\Repository\ServicesRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\HttpFoundation\File\File;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Vich\UploaderBundle\Mapping\Attribute as Vich;

#[Vich\Uploadable]
#[ORM\Entity(repositoryClass: ServicesRepository::class)]
class Services
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 15)]
    private ?string $codeService = null;

    #[ORM\Column(length: 100, nullable: true)]
    private ?string $nomServices = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $descriptionServices = null;

    #[ORM\Column]
    private ?int $prixServices = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $imageServices = null;

    #[Vich\UploadableField( 
        mapping: 'service',
        fileNameProperty: 'imageServices'
    )]
    private ?File $imageFile = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2, nullable: true)]
    private ?string $prixService = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $updatedAt = null;

    #[ORM\Column(nullable: true)]
    private ?bool $disponibiliteServices = null;

    #[ORM\Column(nullable: true)]
    private ?array $statusServices = null;

    #[ORM\ManyToOne(inversedBy: 'services')]
    #[ORM\JoinColumn(nullable: true)]
    private ?Users $user = null;

    /**
     * @var Collection<int, Offre>
     */
    #[ORM\OneToMany(targetEntity: Offre::class, mappedBy: 'service')]
    private Collection $offres;

    public function __construct()
    {
        $this->offres = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCodeService(): ?string
    {
        return $this->codeService;
    }

    public function setCodeService(string $codeService): static
    {
        $this->codeService = $codeService;

        return $this;
    }

    public function getNomServices(): ?string
    {
        return $this->nomServices;
    }

    public function setNomServices(?string $nomServices): static
    {
        $this->nomServices = $nomServices;

        return $this;
    }

    public function getDescriptionServices(): ?string
    {
        return $this->descriptionServices;
    }

    public function setDescriptionServices(?string $descriptionServices): static
    {
        $this->descriptionServices = $descriptionServices;

        return $this;
    }

    public function getPrixServices(): ?int
    {
        return $this->prixServices;
    }

    public function setPrixServices(int $prixServices): static
    {
        $this->prixServices = $prixServices;

        return $this;
    }

    public function getImageServices(): ?string
    {
        return $this->imageServices;
    }

    public function setImageServices(?string $imageServices): static
    {
        $this->imageServices = $imageServices;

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

    public function getPrixService(): ?string
    {
        return $this->prixService;
    }

    public function setPrixService(?string $prixService): static
    {
        $this->prixService = $prixService;

        return $this;
    }

    public function getCreatedAt(): ?\DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function setCreatedAt(\DateTimeImmutable $createdAt): static
    {
        $this->createdAt = $createdAt;

        return $this;
    }

    public function getUpdatedAt(): ?\DateTimeImmutable
    {
        return $this->updatedAt;
    }

    public function setUpdatedAt(\DateTimeImmutable $updatedAt): static
    {
        $this->updatedAt = $updatedAt;

        return $this;
    }

    public function isDisponibiliteServices(): ?bool
    {
        return $this->disponibiliteServices;
    }

    public function setDisponibiliteServices(?bool $disponibiliteServices): static
    {
        $this->disponibiliteServices = $disponibiliteServices;

        return $this;
    }

    public function getStatusServices(): ?array
    {
        return $this->statusServices;
    }

    public function setStatusServices(?array $statusServices): static
    {
        $this->statusServices = $statusServices;

        return $this;
    }

    public function getUser(): ?Users
    {
        return $this->user;
    }

    public function setUser(?Users $user): static
    {
        $this->user = $user;

        return $this;
    }

    /**
     * @return Collection<int, Offre>
     */
    public function getOffres(): Collection
    {
        return $this->offres;
    }

    public function addOffre(Offre $offre): static
    {
        if (!$this->offres->contains($offre)) {
            $this->offres->add($offre);
            $offre->setService($this);
        }

        return $this;
    }

    public function removeOffre(Offre $offre): static
    {
        if ($this->offres->removeElement($offre)) {
            // set the owning side to null (unless already changed)
            if ($offre->getService() === $this) {
                $offre->setService(null);
            }
        }

        return $this;
    }
}
