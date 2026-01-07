<?php
namespace App\Service\Impl;

use App\DTO\RendezVousSearchDto;
use App\Entity\RendezVous;
use App\Entity\Patient;
use App\Entity\Enum\StatutRV;
use App\Entity\Enum\TypeRV;
use App\Entity\Enum\Specialite;
use App\Entity\Enum\Prestation;
use App\Repository\RendezVousRepository;
use App\Service\RendezVousService;
use Doctrine\ORM\EntityManagerInterface;

class RendezVousServiceImpl implements RendezVousService
{
    public function __construct(
        private readonly RendezVousRepository $repository,
        private readonly EntityManagerInterface $em
    ) {}

    public function creerRendezVous(\DateTime $dateRV, Patient $patient, array $data): RendezVous
    {
        $rv = new RendezVous();
        $rv->setDateRV($dateRV);
        $rv->setPatient($patient);
        $rv->setTypeRV(TypeRV::from($data['type']));

        if ($data['type'] === TypeRV::CONSULTATION->value) {
            $rv->setSpecialite(Specialite::from($data['specialite']));
        } else {
            $rv->setPrestation(Prestation::from($data['prestation']));
        }

        $this->em->persist($rv);
        $this->em->flush();

        return $rv;
    }

    public function validerRendezVous(int $id): void
    {
        $rv = $this->repository->find($id);
        if ($rv) {
            $rv->setStatut(StatutRV::VALIDE);
            $this->em->flush();
        }
    }

    public function annulerRendezVous(int $id): void
    {
        $rv = $this->repository->find($id);
        if ($rv) {
            $rv->setStatut(StatutRV::ANNULE);
            $this->em->flush();
        }
    }

    public function listerRendezVous(RendezVousSearchDto $searchDto): array
    {
        return $this->repository->findByFilters($searchDto);
    }

    public function getStats(): array
    {
        return [
            'total' => $this->repository->count([]),
            'en_attente' => $this->repository->count(['statut' => StatutRV::EN_ATTENTE]),
            'valides' => $this->repository->count(['statut' => StatutRV::VALIDE]),
            'annules' => $this->repository->count(['statut' => StatutRV::ANNULE])
        ];
    }
}