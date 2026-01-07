<?php
namespace App\Entity;

use App\Entity\Enum\StatutRV;
use App\Entity\Enum\TypeRV;
use App\Entity\Enum\Specialite;
use App\Entity\Enum\Prestation;
use App\Repository\RendezVousRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: RendezVousRepository::class)]
#[ORM\Table(name: 'rendez_vous')]
class RendezVous
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private ?int $id = null;

    #[ORM\Column(type: 'datetime')]
    private \DateTime $dateRV;

    #[ORM\Column(type: 'string', enumType: StatutRV::class)]
    private StatutRV $statut = StatutRV::EN_ATTENTE;

    #[ORM\Column(type: 'string', enumType: TypeRV::class)]
    private TypeRV $typeRV;

    #[ORM\Column(type: 'string', enumType: Specialite::class, nullable: true)]
    private ?Specialite $specialite = null;

    #[ORM\Column(type: 'string', enumType: Prestation::class, nullable: true)]
    private ?Prestation $prestation = null;

    #[ORM\ManyToOne(targetEntity: Patient::class)]
    #[ORM\JoinColumn(name: 'patient_id', nullable: false)]
    private Patient $patient;

    #[ORM\Column(type: 'datetime_immutable')]
    private \DateTimeImmutable $createdAt;

    public function __construct()
    {
        $this->createdAt = new \DateTimeImmutable();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getDateRV(): \DateTime
    {
        return $this->dateRV;
    }

    public function setDateRV(\DateTime $dateRV): static
    {
        $this->dateRV = $dateRV;
        return $this;
    }

    public function getStatut(): StatutRV
    {
        return $this->statut;
    }

    public function setStatut(StatutRV $statut): static
    {
        $this->statut = $statut;
        return $this;
    }

    public function getTypeRV(): TypeRV
    {
        return $this->typeRV;
    }

    public function setTypeRV(TypeRV $typeRV): static
    {
        $this->typeRV = $typeRV;
        return $this;
    }

    public function getSpecialite(): ?Specialite
    {
        return $this->specialite;
    }

    public function setSpecialite(?Specialite $specialite): static
    {
        $this->specialite = $specialite;
        return $this;
    }

    public function getPrestation(): ?Prestation
    {
        return $this->prestation;
    }

    public function setPrestation(?Prestation $prestation): static
    {
        $this->prestation = $prestation;
        return $this;
    }

    public function getPatient(): Patient
    {
        return $this->patient;
    }

    public function setPatient(Patient $patient): static
    {
        $this->patient = $patient;
        return $this;
    }

    public function getCreatedAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function setCreatedAt(\DateTimeImmutable $createdAt): static
    {
        $this->createdAt = $createdAt;
        return $this;
    }

    public function getDetail(): string
    {
        if ($this->typeRV === TypeRV::CONSULTATION && $this->specialite) {
            return 'Consultation - ' . $this->specialite->value;
        } elseif ($this->typeRV === TypeRV::PRESTATION && $this->prestation) {
            return 'Prestation - ' . $this->prestation->value;
        }
        return '';
    }
}