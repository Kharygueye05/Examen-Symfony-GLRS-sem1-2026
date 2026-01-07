<?php
namespace App\DTO;

use App\Entity\RendezVous;
use App\Entity\Enum\StatutRV;

class RendezVousListDto
{
    public int $id;
    public string $dateRV;
    public string $patientNom;
    public string $typeRV;
    public string $detail;
    public string $statut;
    public string $statutColor;

    public static function fromEntity(RendezVous $entity): RendezVousListDto
    {
        $dto = new RendezVousListDto();
        $dto->id = $entity->getId();
        $dto->dateRV = $entity->getDateRV()->format('d/m/Y H:i');
        $dto->patientNom = $entity->getPatient()->getNomComplet();
        $dto->typeRV = $entity->getTypeRV()->value;
        $dto->detail = $entity->getDetail();
        $dto->statut = $entity->getStatut()->value;
        $dto->statutColor = self::getStatutColor($entity->getStatut());
        return $dto;
    }

    public static function fromEntities(array $entities): array
    {
        return array_map(function(RendezVous $entity) {
            return self::fromEntity($entity);
        }, $entities);
    }

    private static function getStatutColor(StatutRV $statut): string
    {
        return match($statut) {
            StatutRV::EN_ATTENTE => 'warning',
            StatutRV::VALIDE => 'success',
            StatutRV::ANNULE => 'danger'
        };
    }
}