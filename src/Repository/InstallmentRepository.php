<?php

namespace App\Repository;

use App\Entity\Installment;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Installment>
 */
class InstallmentRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Installment::class);
    }

//    /**
//     * @return Installment[] Returns an array of Installment objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('i')
//            ->andWhere('i.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('i.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?Installment
//    {
//        return $this->createQueryBuilder('i')
//            ->andWhere('i.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
    public function getInstallments($specialityId, $schoolId, $schoolYearId): array
    {
        $conn = $this->getEntityManager()->getConnection();
        $sql = '
        SELECT i.label, i.start_date, i.end_date, i.amount 
        FROM installment_speciality_classe isc 
        JOIN installment i ON i.id=isc.installment_id 
        JOIN schoolFees sf ON sf.id=isc.speciality_classe_id
        JOIN classe c ON c.id=sf.classe_id
        JOIN school sc ON sc.id=c.school_id
        JOIN school_Year sy ON sy.id=c.shool_year_id
        WHERE isc.speciality_classe_id = :specialityId
        AND sc.id= :schoolId
        AND sY.id= :schoolYearId
        ORDER BY i.start_date
        ';
        $stmt = $conn->prepare($sql);
        $stmt->bindValue('specialityId', (int) $specialityId, \PDO::PARAM_INT);
        $stmt->bindValue('schoolId', (int) $schoolId, \PDO::PARAM_INT);
        $stmt->bindValue('schoolYearId', (int) $schoolYearId, \PDO::PARAM_INT);
        $result = $stmt->executeQuery();
        return $result->fetchAllAssociative();
    }

    // get all installments for the school and school year
    public function getSchoolInstallments($schoolId, $schoolYearId): array
    {
        $conn = $this->getEntityManager()->getConnection();
        $sql = '
            SELECT i.* 
            FROM installment i 
            JOIN installment_speciality_classe isc ON isc.installment_id = i.id 
            JOIN schoolFees sf ON sf.id = isc.speciality_classe_id 
            JOIN classe c ON c.id = sf.classe_id 
            JOIN school s ON s.id = c.school_id 
            JOIN school_year sy ON sy.id = c.shool_year_id
            WHERE c.school_id = :schoolId AND c.shool_year_id = :schoolYearId
            ORDER BY i.start_date
        ';
        $stmt = $conn->prepare($sql);
        $stmt->bindValue('schoolId', (int) $schoolId, \PDO::PARAM_INT);
        $stmt->bindValue('schoolYearId', (int) $schoolYearId, \PDO::PARAM_INT);
        $result = $stmt->executeQuery();
        return $result->fetchAllAssociative();
    }
}
