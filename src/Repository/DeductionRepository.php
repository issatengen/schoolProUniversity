<?php

namespace App\Repository;

use App\Entity\Deduction;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Deduction>
 */
class DeductionRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Deduction::class);
    }

//    /**
//     * @return Deduction[] Returns an array of Deduction objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('d')
//            ->andWhere('d.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('d.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?Deduction
//    {
//        return $this->createQueryBuilder('d')
//            ->andWhere('d.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }

    public function thisSchoolThisYear($schoolId, $schoolYearId): array
    {
        $qb = $this->createQueryBuilder('d')
            ->addSelect('r')  // Inclut les registrations
            ->join('d.registration', 'r')
            ->join('r.student', 's')
            ->join('s.classe', 'c')
            ->join('c.school', 'sc')
            ->join('r.schoolYear', 'sy')
            ->where('sc.id = :schoolId')
            ->andWhere('sy.id = :schoolYearId')
            ->orderBy('d.date', 'DESC')
            ->setParameter('schoolId', $schoolId)
            ->setParameter('schoolYearId', $schoolYearId);

        return $qb->getQuery()->getResult();  // ← Retourne des objets Deduction
    }
}
