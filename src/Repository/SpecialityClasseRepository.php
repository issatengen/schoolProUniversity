<?php

namespace App\Repository;

use App\Entity\SpecialityClasse;
use App\Entity\Classe;
use App\Entity\Speciality;
use App\Entity\Student;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<SpecialityClasse>
 */
class SpecialityClasseRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, SpecialityClasse::class);
    }

//    /**
//     * @return SpecialityClasse[] Returns an array of SpecialityClasse objects
//     */

    // Dans SpecialityClasseRepository.php
    public function getTotalGeneralFeesForSchoolAndSchoolYear($schoolId, $schoolYearId): float
    {
        $conn = $this->getEntityManager()->getConnection();
        
        $sql = '
            SELECT COALESCE(SUM(sc.fees * student_count.total), 0) as total
            FROM schoolFees sc
            JOIN classe c ON c.id = sc.classe_id
            JOIN school s ON s.id = c.school_id
            JOIN school_year sy ON sy.id = c.shool_year_id
            LEFT JOIN (
                SELECT st.classe_id, st.speciality_id, COUNT(*) as total
                FROM student st
                GROUP BY st.classe_id, st.speciality_id
            ) student_count ON student_count.classe_id = sc.classe_id AND student_count.speciality_id = sc.speciality_id
            WHERE s.id = :schoolId AND sy.id = :schoolYearId
        ';
        
        $stmt = $conn->prepare($sql);
        $stmt->bindValue('schoolId', (int) $schoolId, \PDO::PARAM_INT);
        $stmt->bindValue('schoolYearId', (int) $schoolYearId, \PDO::PARAM_INT);
        $result = $stmt->executeQuery();
        
        return (float) $result->fetchOne();
    }
    // this function is called in the PaymentController to get the fees for a student when we view his payment details
    public function getStudentSpecialityFees($specialityId, $levelId, $school, $schoolYear): float
    {
        $conn = $this->getEntityManager()->getConnection();
        
        $sql = '
            SELECT sc.fees
            FROM schoolFees sc
            JOIN speciality sp ON sp.id=sc.speciality_id
            JOIN classe c ON c.id=sc.classe_id
            JOIN school s ON s.id = c.school_id
            JOIN school_year sy ON sy.id=c.shool_year_id
            JOIN level l ON l.id=sc.level_id 
            WHERE sc.speciality_id=:specialityId
            AND sc.level_id=:levelId
            AND s.id = :school
            AND sy.id = :schoolYear
        ';
        
        $stmt = $conn->prepare($sql);
        $stmt->bindValue('specialityId', (int) $specialityId, \PDO::PARAM_INT);
        $stmt->bindValue('levelId', (int) $levelId, \PDO::PARAM_INT);
        $stmt->bindValue('school', (int) $school, \PDO::PARAM_INT);
        $stmt->bindValue('schoolYear', (int) $schoolYear, \PDO::PARAM_INT);
        $result = $stmt->executeQuery()->fetchOne();
        
        return $result ? (float)$result : 0.0;
    }

    // public function getForSchoolAndSchoolYear($schoolId, $schoolYearId): array
    // {
    //     $query = $this->getEntityManager()->createQuery('
    //         SELECT sf
    //         FROM App\Entity\SpecialityClasse sf
    //         JOIN sf.classe c
    //         JOIN c.school sc
    //         JOIN c.shoolYear sy
    //         WHERE sc.id = :schoolId AND sy.id = :schoolYearId
    //     ')
    //     ->setParameter('schoolId', $schoolId)
    //     ->setParameter('schoolYearId', $schoolYearId);

    //     return $query->getResult();

    // }
    
}
