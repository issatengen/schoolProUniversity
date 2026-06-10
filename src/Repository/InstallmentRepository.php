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
      public function getInstallments($specialityId): array
      {
          $conn = $this->getEntityManager()->getConnection();
          $sql = '
            SELECT i.label, i.start_date, i.end_date, i.amount 
            FROM installment_speciality_classe isc 
            JOIN installment i ON i.id=isc.installment_id 
            WHERE isc.speciality_classe_id = :specialityId
            ORDER BY i.start_date
          ';
          $stmt = $conn->prepare($sql);
          $stmt->bindValue('specialityId', (int) $specialityId, \PDO::PARAM_INT);
          $result = $stmt->executeQuery();
          return $result->fetchAllAssociative();
      }
}
