<?php

namespace App\Repository;

use App\Entity\UserSchoolAssignment;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<UserSchoolAssignment>
 */
class UserSchoolAssignmentRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, UserSchoolAssignment::class);
    }

//    /**
//     * @return UserSchoolAssignment[] Returns an array of UserSchoolAssignment objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('u')
//            ->andWhere('u.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('u.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?UserSchoolAssignment
//    {
//        return $this->createQueryBuilder('u')
//            ->andWhere('u.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }

    public function findBySchool($school)
    {
        return $this->createQueryBuilder('usa')
            ->join('usa.role', 'r')
            ->join('usa.user','u')
            ->join('usa.school','s')
            ->where('s.id = :schoolId')
            ->andWhere("r.roleCode NOT IN ('SUPERADMIN', 'ADMIN', 'ETUDIANT', 'STUDENT', 'PROMO')")
            ->setParameter('schoolId', $school->getId())
            ->orderBy('u.userName', 'ASC') // Order by userName in ascending order
            ->getQuery()
            ->getResult();
    }
}
