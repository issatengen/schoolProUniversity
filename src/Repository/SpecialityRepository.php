<?php

namespace App\Repository;

use App\Entity\Speciality;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Speciality>
 */
class SpecialityRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Speciality::class);
    }

//    /**
//     * @return Speciality[] Returns an array of Speciality objects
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

//    public function findOneBySomeField($value): ?Speciality
//    {
//        return $this->createQueryBuilder('s')
//            ->andWhere('s.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }

    public function getSpecialitiesForSchoolAndYear($schoolId, $schoolYearId): array
    {
        return $this->createQueryBuilder('sp')
            ->join('sp.students', 'st')
            ->join('st.classe', 'c')
            ->join('c.school', 's')
            ->join('c.shoolYear', 'sy')  // ← shoolYear (avec la faute)
            ->where('s.id = :schoolId')
            ->andWhere('sy.id = :schoolYearId')
            ->setParameter('schoolId', $schoolId)
            ->setParameter('schoolYearId', $schoolYearId)
            ->getQuery()
            ->getResult();
    }
}
