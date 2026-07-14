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
        $conn = $this->getEntityManager()->getConnection();

        $sql = '
            SELECT DISTINCT t.*
            FROM term t
            INNER JOIN school_year sy ON sy.id = t.school_year_id
            INNER JOIN classe c ON c.shool_year_id = sy.id
            INNER JOIN school sc ON sc.id = c.school_id
            WHERE sc.id = :schoolId
            AND sy.id = :schoolYearId
            ORDER BY t.id ASC
        ';
        
        $stmt = $conn->prepare($sql);
        $stmt->bindValue('schoolId', $schoolId, \PDO::PARAM_INT);
        $stmt->bindValue('schoolYearId', $schoolYearId, \PDO::PARAM_INT);
        $result = $stmt->executeQuery();
        
        return $result->fetchAllAssociative();
    }
}
