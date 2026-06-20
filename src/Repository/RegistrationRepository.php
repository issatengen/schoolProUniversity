<?php

namespace App\Repository;

use App\Entity\Registration;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Registration>
 */
class RegistrationRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Registration::class);
    }

//    /**
//     * @return Registration[] Returns an array of Registration objects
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

//    public function findOneBySomeField($value): ?Registration
//    {
//        return $this->createQueryBuilder('r')
//            ->andWhere('r.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
    public function countRegistrations($schoolYearId, $schoolId): int
    {
        $conn = $this->getEntityManager()->getConnection();
        $sql = '
            SELECT COUNT(*) as total
            FROM registration r
            JOIN school_year sy ON r.school_year_id = sy.id
            JOIN student s ON r.student_id = s.id
            JOIN classe c ON s.classe_id=c.id
            JOIN school sc ON c.school_id=sc.id
            WHERE sy.id = :schoolYearId
            AND sc.id = :schoolId
        ';
        $stmt = $conn->prepare($sql);
        $stmt->bindValue('schoolYearId', $schoolYearId);
        $stmt->bindValue('schoolId', $schoolId);
        $result = $stmt->executeQuery();
        
        return $result ? (int) $result->fetchOne() : 0;
    }

    public function findRegistrationsForSchoolAndYear($schoolId, $schoolYearId): array
    {
        return $this->createQueryBuilder('r')
            ->join('r.student', 's')
            ->join('s.classe', 'c')
            ->join('c.school', 'sc') 
            ->join('r.schoolYear', 'sy')
            ->where('sc.id = :schoolId')
            ->andWhere('sy.id = :schoolYearId')
            ->orderBy('s.studentName', 'ASC')
            ->setParameter('schoolId', $schoolId)
            ->setParameter('schoolYearId', $schoolYearId)
            ->getQuery()
            ->getResult()
        ;

            
    }
}
