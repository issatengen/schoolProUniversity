<?php

namespace App\Repository;

use App\Entity\Student;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Student>
 */
class StudentRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Student::class);
    }

//    /**
//     * @return Student[] Returns an array of Student objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('s')
//            ->andWhere('s.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('s.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?Student
//    {
//        return $this->createQueryBuilder('s')
//            ->andWhere('s.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
    // Dans StudentRepository.php
    public function countStudent($schoolYearId, $schoolId): int
    {
        $conn = $this->getEntityManager()->getConnection();
        
        $sql = '
            SELECT COUNT(*) as total
            FROM student s
            INNER JOIN classe c ON s.classe_id = c.id
            INNER JOIN school sc ON c.school_id = sc.id
            INNER JOIN school_year sy ON c.shool_year_id = sy.id
            WHERE sy.id = :schoolYearId
            AND sc.id = :schoolId
        ';
        
        $stmt = $conn->prepare($sql);
        $stmt->bindValue('schoolYearId', $schoolYearId);
        $stmt->bindValue('schoolId', $schoolId);
        $result = $stmt->executeQuery();
        
        return $result ? (int) $result->fetchOne() : 0;
    }
}
