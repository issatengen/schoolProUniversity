<?php

namespace App\Repository;

use App\Entity\Term;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Term>
 */
class TermRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Term::class);
    }

//    /**
//     * @return Term[] Returns an array of Term objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('t')
//            ->andWhere('t.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('t.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?Term
//    {
//        return $this->createQueryBuilder('t')
//            ->andWhere('t.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }

    public function getTermsForSchoolAndYear($schoolId, $schoolYearId): array
    {
        return $this->createQueryBuilder('t')
            ->addSelect('sy', 'c')
            ->join('t.schoolYear', 'sy')
            ->leftJoin('sy.classes', 'c')  // ← LEFT JOIN pour garder les années sans classes
            ->Join('c.school', 's')    // ← LEFT JOIN pour garder les classes sans écoles
            ->where('s.id = :schoolId OR s.id IS NULL')
            ->andWhere('sy.id = :schoolYearId')
            ->setParameter('schoolId', $schoolId)
            ->setParameter('schoolYearId', $schoolYearId)
            ->getQuery()
            ->getResult();
    }
}
