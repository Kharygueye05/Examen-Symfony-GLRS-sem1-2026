<?php

namespace App\Repository;

use App\Entity\RendezVous;
use App\DTO\RendezVousSearchDto;
use App\Entity\Enum\StatutRV;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<RendezVous>
 */
class RendezVousRepository extends ServiceEntityRepository
{
        public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, RendezVous::class);
    }

    public function save(RendezVous $entity, bool $flush = false): void
    {
        $this->getEntityManager()->persist($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function findByFilters(RendezVousSearchDto $searchDto): array
    {
        $qb = $this->createQueryBuilder('r')
            ->orderBy('r.dateRV', 'DESC');

        if ($searchDto->patient) {
            $qb->andWhere('r.patient = :patient')
               ->setParameter('patient', $searchDto->patient);
        }

        if ($searchDto->statut) {
            $qb->andWhere('r.statut = :statut')
               ->setParameter('statut', $searchDto->statut);
        }

        if ($searchDto->typeRV) {
            $qb->andWhere('r.typeRV = :typeRV')
               ->setParameter('typeRV', $searchDto->typeRV);
        }

        if ($searchDto->dateDebut) {
            $qb->andWhere('r.dateRV >= :dateDebut')
               ->setParameter('dateDebut', new \DateTime($searchDto->dateDebut));
        }

        if ($searchDto->dateFin) {
            $qb->andWhere('r.dateRV <= :dateFin')
               ->setParameter('dateFin', new \DateTime($searchDto->dateFin));
        }

        return $qb->getQuery()->getResult();
    }

    public function getStatsPeriode(\DateTime $debut, \DateTime $fin): array
    {
        $result = $this->createQueryBuilder('r')
            ->select([
                'COUNT(r.id) as total',
                'SUM(CASE WHEN r.statut = :valide THEN 1 ELSE 0 END) as valides',
                'SUM(CASE WHEN r.statut = :annule THEN 1 ELSE 0 END) as annules'
            ])
            ->where('r.dateRV BETWEEN :debut AND :fin')
            ->setParameter('debut', $debut)
            ->setParameter('fin', $fin)
            ->setParameter('valide', StatutRV::VALIDE)
            ->setParameter('annule', StatutRV::ANNULE)
            ->getQuery()
            ->getSingleResult();

        return $result;
    }
}

//    /**
//     * @return RendezVous[] Returns an array of RendezVous objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('r')
//            ->andWhere('r.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('r.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?RendezVous
//    {
//        return $this->createQueryBuilder('r')
//            ->andWhere('r.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }



