<?php
namespace App\Service;

use App\DTO\RendezVousSearchDto;
use App\Entity\RendezVous;
use App\Entity\Patient;

interface RendezVousService
{
    public function creerRendezVous(\DateTime $dateRV, Patient $patient, array $data): RendezVous;
    public function validerRendezVous(int $id): void;
    public function annulerRendezVous(int $id): void;
    public function listerRendezVous(RendezVousSearchDto $searchDto): array;
    public function getStats(): array;
}