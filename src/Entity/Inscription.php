<?php

namespace App\Entity;

use App\Repository\InscriptionRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\HttpFoundation\File\File;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Vich\UploaderBundle\Mapping\Attribute as Vich;

#[Vich\Uploadable]
#[ORM\Entity(repositoryClass: InscriptionRepository::class)]
class Inscription
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 15)]
    private ?string $codeInscription = null;

    #[ORM\Column(length: 100)]
    private ?string $nomParticipant = null;

    #[ORM\Column(length: 100, nullable: true)]
    private ?string $prenomParticipant = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $emailParticipant = null;

    #[ORM\Column(length: 15, nullable: true)]
    private ?string $telephonParticipant = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTime $dateInscription = null;

    #[ORM\Column(nullable: true)]
    private ?array $statusInscription = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2, nullable: true)]
    private ?string $fraisFormation = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2)]
    private ?string $motantPayer = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2)]
    private ?string $restePayer = null;

    #[ORM\Column(length: 20, nullable: true)]
    private ?string $modePaiement = null;

    #[ORM\Column(length: 20, nullable: true)]
    private ?string $referencePaiement = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $observation = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $imageParticipant = null;

    #[Vich\UploadableField( 
        mapping: 'participant',
        fileNameProperty: 'imageParticipant'
    )]
    private ?File $imageFile = null;

    // Une inscription appartient à une seule formation.
    #[ORM\ManyToOne(
        targetEntity: Formation::class,
        inversedBy: 'inscriptions'
    )]
    #[ORM\JoinColumn(nullable: true, onDelete: 'SET NULL')]
    private ?Formation $formation = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCodeInscription(): ?string
    {
        return $this->codeInscription;
    }

    public function setCodeInscription(string $codeInscription): static
    {
        $this->codeInscription = $codeInscription;

        return $this;
    }

    public function getNomParticipant(): ?string
    {
        return $this->nomParticipant;
    }

    public function setNomParticipant(string $nomParticipant): static
    {
        $this->nomParticipant = $nomParticipant;

        return $this;
    }

    public function getPrenomParticipant(): ?string
    {
        return $this->prenomParticipant;
    }

    public function setPrenomParticipant(?string $prenomParticipant): static
    {
        $this->prenomParticipant = $prenomParticipant;

        return $this;
    }

    public function getEmailParticipant(): ?string
    {
        return $this->emailParticipant;
    }

    public function setEmailParticipant(?string $emailParticipant): static
    {
        $this->emailParticipant = $emailParticipant;

        return $this;
    }

    public function getTelephonParticipant(): ?string
    {
        return $this->telephonParticipant;
    }

    public function setTelephonParticipant(?string $telephonParticipant): static
    {
        $this->telephonParticipant = $telephonParticipant;

        return $this;
    }

    public function getDateInscription(): ?\DateTime
    {
        return $this->dateInscription;
    }

    public function setDateInscription(\DateTime $dateInscription): static
    {
        $this->dateInscription = $dateInscription;

        return $this;
    }

    public function getStatusInscription(): ?array
    {
        return $this->statusInscription;
    }

    public function setStatusInscription(?array $statusInscription): static
    {
        $this->statusInscription = $statusInscription;

        return $this;
    }

    public function getFraisFormation(): ?string
    {
        return $this->fraisFormation;
    }

    public function setFraisFormation(?string $fraisFormation): static
    {
        $this->fraisFormation = $fraisFormation;

        return $this;
    }

    public function getMotantPayer(): ?string
    {
        return $this->motantPayer;
    }

    public function setMotantPayer(string $motantPayer): static
    {
        $this->motantPayer = $motantPayer;

        return $this;
    }

    public function getRestePayer(): ?string
    {
        return $this->restePayer;
    }

    public function setRestePayer(string $restePayer): static
    {
        $this->restePayer = $restePayer;

        return $this;
    }

    public function getModePaiement(): ?string
    {
        return $this->modePaiement;
    }

    public function setModePaiement(?string $modePaiement): static
    {
        $this->modePaiement = $modePaiement;

        return $this;
    }

    public function getReferencePaiement(): ?string
    {
        return $this->referencePaiement;
    }

    public function setReferencePaiement(?string $referencePaiement): static
    {
        $this->referencePaiement = $referencePaiement;

        return $this;
    }

    public function getObservation(): ?string
    {
        return $this->observation;
    }

    public function setObservation(?string $observation): static
    {
        $this->observation = $observation;

        return $this;
    }

    public function getImageParticipant(): ?string
    {
        return $this->imageParticipant;
    }

    public function setImageParticipant(?string $imageParticipant): static
    {
        $this->imageParticipant = $imageParticipant;
    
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
    
    /**
     * Calcule automatiquement le reste à payer
     * et actualise le statut du paiement.
     */
    public function actualiserStatutPaiement(): self
    {
        $frais = (float) ($this->getFraisFormation() ?? 0);
        $paye = (float) ($this->getMotantPayer() ?? 0);

        // Vérification des montants
        if (!is_finite($frais) || !is_finite($paye)) {
            throw new \InvalidArgumentException(
                'Les montants doivent être des nombres valides.'
            );
        }

        if ($frais < 0 || $paye < 0 || $paye > $frais) {
            throw new \InvalidArgumentException(
                'Le montant payé doit être compris entre 0 et les frais de formation.'
            );
        }

        // Calcul du reste à payer
        $reste = max(0, $frais - $paye);

        $this->setRestePayer(number_format($reste, 2, '.', ''));

        // Détermination du statut de paiement
        if ($paye == 0.0) {
            $this->setStatusPaiement('Non payé');
        } elseif ($paye < $frais) {
            $this->setStatusPaiement('Partiellement payé');
        } else {
            $this->setStatusPaiement('Payé');
        }

        return $this;   
    }
}
