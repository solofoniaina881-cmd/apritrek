<?php

namespace App\Entity;

use App\Repository\UsersRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\HttpFoundation\File\File;
use Symfony\Component\HttpFoundation\File\UploadedFile;

#[Vich\Uploadable]
#[ORM\Entity(repositoryClass: UsersRepository::class)]
#[UniqueEntity(
    fields: ['EmailUser'],
    message: 'There is already an account with this EmailUser'
)]
class Users implements UserInterface, PasswordAuthenticatedUserInterface
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 15)]
    private ?string $codeUser = null;

    #[ORM\Column(length: 100, nullable: true)]
    private ?string $nomUsers = null;

    #[ORM\Column(length: 100, nullable: true)]
    private ?string $prenomUsers = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTime $dateNaiss = null;

    #[ORM\Column(length: 100)]
    private ?string $lieuNaiss = null;

    #[ORM\Column(nullable: true)]
    private ?array $sexeUsers = null;

    #[ORM\Column(length: 100, nullable: true)]
    private ?string $domicileUsers = null;

    #[ORM\Column(length: 50, nullable: true)]
    private ?string $arrondissement = null;

    #[ORM\Column(length: 50, nullable: true)]
    private ?string $professionUsers = null;

    #[ORM\Column(length: 150, nullable: true)]
    private ?string $pereUsers = null;

    #[ORM\Column(length: 150)]
    private ?string $mereUsers = null;

    #[ORM\Column(length: 15, nullable: true)]
    private ?string $cinUsers = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTime $dateCin = null;

    #[ORM\Column(length: 100, nullable: true)]
    private ?string $lieuCin = null;

    #[ORM\Column(nullable: true)]
    private ?bool $duplicataCin = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTime $dateDuplicata = null;

    #[ORM\Column(length: 100, nullable: true)]
    private ?string $lieuDuplicata = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $photoUsers = null;

    #[Vich\UploadableField(mapping: 'users_photos', fileNameProperty: 'photoUsers')]
    private ?File $photoUsersFile = null;


    #[ORM\Column]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $updatedAt = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $emailUser = null;

    #[ORM\Column(length: 15, nullable: true)]
    private ?string $telephonUsers = null;

    #[ORM\Column(length: 255)]
    private ?string $motpasseUsers = null;

    #[ORM\Column(type: 'json')]
    private array $Roles = [];

    /**
     * @var Collection<int, Services>
     */
    #[ORM\OneToMany(targetEntity: Services::class, mappedBy: 'user')]
    private Collection $services;

    public function __construct()
    {
        $this->services = new ArrayCollection();
    }


    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCodeUser(): ?string
    {
        return $this->codeUser;
    }

    public function setCodeUser(string $codeUser): static
    {
        $this->codeUser = $codeUser;

        return $this;
    }

    public function getNomUsers(): ?string
    {
        return $this->nomUsers;
    }

    public function setNomUsers(?string $nomUsers): static
    {
        $this->nomUsers = $nomUsers;

        return $this;
    }

    public function getPrenomUsers(): ?string
    {
        return $this->prenomUsers;
    }

    public function setPrenomUsers(?string $prenomUsers): static
    {
        $this->prenomUsers = $prenomUsers;

        return $this;
    }

    public function getDateNaiss(): ?\DateTime
    {
        return $this->dateNaiss;
    }

    public function setDateNaiss(\DateTime $dateNaiss): static
    {
        $this->dateNaiss = $dateNaiss;

        return $this;
    }

    public function getLieuNaiss(): ?string
    {
        return $this->lieuNaiss;
    }

    public function setLieuNaiss(string $lieuNaiss): static
    {
        $this->lieuNaiss = $lieuNaiss;

        return $this;
    }

    public function getSexeUsers(): ?array
    {
        return $this->sexeUsers;
    }

    public function setSexeUsers(?array $sexeUsers): static
    {
        $this->sexeUsers = $sexeUsers;

        return $this;
    }

    public function getDomicileUsers(): ?string
    {
        return $this->domicileUsers;
    }

    public function setDomicileUsers(?string $domicileUsers): static
    {
        $this->domicileUsers = $domicileUsers;

        return $this;
    }

    public function getArrondissement(): ?string
    {
        return $this->arrondissement;
    }

    public function setArrondissement(?string $arrondissement): static
    {
        $this->arrondissement = $arrondissement;

        return $this;
    }

    public function getProfessionUsers(): ?string
    {
        return $this->professionUsers;
    }

    public function setProfessionUsers(?string $professionUsers): static
    {
        $this->professionUsers = $professionUsers;

        return $this;
    }

    public function getPereUsers(): ?string
    {
        return $this->pereUsers;
    }

    public function setPereUsers(?string $pereUsers): static
    {
        $this->pereUsers = $pereUsers;

        return $this;
    }

    public function getMereUsers(): ?string
    {
        return $this->mereUsers;
    }

    public function setMereUsers(string $mereUsers): static
    {
        $this->mereUsers = $mereUsers;

        return $this;
    }

    public function getCinUsers(): ?string
    {
        return $this->cinUsers;
    }

    public function setCinUsers(?string $cinUsers): static
    {
        $this->cinUsers = $cinUsers;

        return $this;
    }

    public function getDateCin(): ?\DateTime
    {
        return $this->dateCin;
    }

    public function setDateCin(?\DateTime $dateCin): static
    {
        $this->dateCin = $dateCin;

        return $this;
    }

    public function getLieuCin(): ?string
    {
        return $this->lieuCin;
    }

    public function setLieuCin(?string $lieuCin): static
    {
        $this->lieuCin = $lieuCin;

        return $this;
    }

    public function isDuplicataCin(): ?bool
    {
        return $this->duplicataCin;
    }

    public function setDuplicataCin(?bool $duplicataCin): static
    {
        $this->duplicataCin = $duplicataCin;

        return $this;
    }

    public function getDateDuplicata(): ?\DateTime
    {
        return $this->dateDuplicata;
    }

    public function setDateDuplicata(?\DateTime $dateDuplicata): static
    {
        $this->dateDuplicata = $dateDuplicata;

        return $this;
    }

    public function getLieuDuplicata(): ?string
    {
        return $this->lieuDuplicata;
    }

    public function setLieuDuplicata(?string $lieuDuplicata): static
    {
        $this->lieuDuplicata = $lieuDuplicata;

        return $this;
    }

    public function getPhotoUsers(): ?string
    {
        return $this->photoUsers;
    }

    public function setPhotoUsers(?string $photoUsers): static
    {
        $this->photoUsers = $photoUsers;

        return $this;
    }

    public function setPhotoUsersFile(?File $photoUsersFile): static
    {
        $this->photoUsersFile = $photoUsersFile;
        if($photoUsersFile instanceof UploadedFile) {
            $this->updatedAt = new \DateTime();
        }

        return $this;
    }   

    public function getPhotoUsersFile(): ?File
    {   
        return $this->photoUsersFile;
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

    public function getEmailUsers(): ?string
    {
        return $this->emailUsers;
    }

    public function setEmailUsers(?string $emailUsers): static
    {
        $this->emailUsers = $emailUsers;

        return $this;
    }

    public function getTelephonUsers(): ?string
    {
        return $this->telephonUsers;
    }

    public function setTelephonUsers(?string $telephonUsers): static
    {
        $this->telephonUsers = $telephonUsers;

        return $this;
    }

    public function getMotpasseUsers(): ?string
    {
        return $this->motpasseUsers;
    }

    public function setMotpasseUsers(string $motpasseUsers): static
    {
        $this->motpasseUsers = $motpasseUsers;

        return $this;
    }

    public function getRoles(): array
    {

        $roles = $this->Roles;
        $roles[] = 'ROLE_USER';

        return $this->roles;
    }

    public function setRoles(array $roles): static
    {
        $this->roles = $roles;

        return $this;
    }

    /**
     * @return Collection<int, Services>
     */
    public function getServices(): Collection
    {
        return $this->services;
    }

    public function addService(Services $service): static
    {
        if (!$this->services->contains($service)) {
            $this->services->add($service);
            $service->setUser($this);
        }

        return $this;
    }

    public function removeService(Services $service): static
    {
        if ($this->services->removeElement($service)) {
            // set the owning side to null (unless already changed)
            if ($service->getUser() === $this) {
                $service->setUser(null);
            }
        }

        return $this;
    }
    
    public function getUserIdentifier(): string
    {
        return (string) $this->EmailUser;
    }

    public function getPassword(): ?string
    {
        return $this->Motpasse;
    }

    public function eraseCredentials(): void
    {
        // Aucun champ temporaire sensible à effacer.
    }
}
