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
        $conn = $this->getEntityManager()->getConnection();

        $sql = '
            SELECT d.* 
            FROM deduction d
            JOIN deduction_registration dr ON dr.deduction_id = d.id
            JOIN registration r ON r.id = dr.registration_id
            JOIN student s ON s.id = r.student_id
            JOIN classe c ON c.id = s.classe_id
            JOIN school_year sy ON sy.id = r.school_year_id
            WHERE c.school_id = :schoolId AND sy.id = :schoolYearId
            ORDER BY d.id ASC
        ';

        $stmt = $conn->prepare($sql);
        $stmt->bindValue('schoolId', $schoolId);
        $stmt->bindValue('schoolYearId', $schoolYearId);
        $result = $stmt->executeQuery();

        return $result->fetchAllAssociative();
    }
}
