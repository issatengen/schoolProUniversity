<?php

namespace App\Repository;

use App\Entity\User;
use App\Entity\School;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\Security\Core\Exception\UnsupportedUserException;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\PasswordUpgraderInterface;

/**
 * @extends ServiceEntityRepository<User>
 */
class UserRepository extends ServiceEntityRepository implements PasswordUpgraderInterface
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, User::class);
    }

    /**
     * Used to upgrade (rehash) the user's password automatically over time.
     */
    public function upgradePassword(PasswordAuthenticatedUserInterface $user, string $newHashedPassword): void
    {
        if (!$user instanceof User) {
            throw new UnsupportedUserException(sprintf('Instances of "%s" are not supported.', $user::class));
        }

        $user->setPassword($newHashedPassword);
        $this->getEntityManager()->persist($user);
        $this->getEntityManager()->flush();
    }

//    /**
//     * @return User[] Returns an array of User objects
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

//    public function findOneBySomeField($value): ?User
//    {
//        return $this->createQueryBuilder('u')
//            ->andWhere('u.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }

    public function findBySchool(School $school)
    {
        return $this->createQueryBuilder('u')
            ->innerJoin('u.school', 's')
            ->join('u.userSchoolAssignments', 'usa')
            ->join('usa.role', 'r')
            ->where('s.id = :schoolId')
            ->andWhere("r.roleCode NOT IN ('SUPERADMIN', 'ADMIN', 'ETUDIANT', 'STUDENT', 'PROMO')")
            ->setParameter('schoolId', $school->getId())
            ->orderBy('u.userName', 'ASC') // Order by userName in ascending order
            ->getQuery()
            ->getResult();
    }
    // Find the user that has the role "Principal" and belongs to the same school as the given user
    public function findPrincipalBySchool(School $school)
    {
        $conn = $this->getEntityManager()->getConnection();
        $sql = '
            SELECT * FROM user
            JOIN user_role ON user.id = user_role.user_id
            JOIN role ON user_role.role_id = role.id
            WHERE role.role_label = "PRINCIPAL"
            AND user.school_id = :schoolId
        ';
        $stmt = $conn->prepare($sql);
        $stmt->execute([
            ':schoolId' => $school->getId()
        ]);
        $result = $stmt->fetchAll();
        return $result; 
    }

    // src/Repository/UserRepository.php
    public function getRolesForSchool($userId, $schoolId): array
    {
        $qb = $this->createQueryBuilder('u')
            ->select('r.roleCode')
            ->join('u.userSchoolAssignments', 'usa')
            ->join('usa.role', 'r')
            ->where('u.id = :userId')
            ->andWhere('usa.school = :schoolId')
            ->setParameter('userId', $userId)
            ->setParameter('schoolId', $schoolId);

        $results = $qb->getQuery()->getResult();
        
        // Extraire les roleCode en tableau simple
        return array_column($results, 'roleCode');
    }
}
