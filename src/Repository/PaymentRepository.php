<?php

namespace App\Repository;

use App\Entity\Payment;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Payment>
 */
class PaymentRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Payment::class);
    }

//    /**
//     * @return Payment[] Returns an array of Payment objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('p')
//            ->andWhere('p.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('p.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?Payment
//    {
//        return $this->createQueryBuilder('p')
//            ->andWhere('p.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
    public function getpaymentsForSchoolAndYear($schoolId, $schoolYearId): array
    {
        return $this->createQueryBuilder('p')
            ->join('p.registration', 'r')
            ->join('r.student', 's')
            ->join('s.classe', 'c')
            ->join('c.school', 'sc')
            ->join('r.schoolYear', 'sy')
            ->where('sc.id = :schoolId')
            ->andWhere('sy.id = :schoolYearId')
            ->orderBy('p.date', 'DESC')
            ->setParameter('schoolId', $schoolId)
            ->setParameter('schoolYearId', $schoolYearId)
            ->getQuery()
            ->getResult();
    }

    public function getRecentpaymentsForSchoolAndYear($schoolId, $schoolYearId): array
    {
        return $this->createQueryBuilder('p')
            ->join('p.registration', 'r')
            ->join('r.student', 's')
            ->join('s.classe', 'c')
            ->join('c.school', 'sc')
            ->join('r.schoolYear', 'sy')
            ->where('sc.id = :schoolId')
            ->andWhere('sy.id = :schoolYearId')
            ->orderBy('p.date', 'DESC')
            ->setMaxResults(5)  //  Limite à 5 résultats
            ->setParameter('schoolId', $schoolId)
            ->setParameter('schoolYearId', $schoolYearId)
            ->getQuery()
            ->getResult();
    }
}
