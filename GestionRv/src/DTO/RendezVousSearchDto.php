<?php
namespace App\DTO;

use App\Entity\Patient;
use App\Entity\Enum\StatutRV;
use App\Entity\Enum\TypeRV;

class RendezVousSearchDto
{
    public ?Patient $patient = null;
    public ?StatutRV $statut = null;
    public ?TypeRV $typeRV = null;
    public ?string $dateDebut = null;
    public ?string $dateFin = null;
}