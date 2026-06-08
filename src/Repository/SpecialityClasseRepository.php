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
    public function getTotalGeneralFees(): float
    {
        $conn = $this->getEntityManager()->getConnection();
        
        $sql = '
            SELECT COALESCE(SUM(sc.fees * student_count.total), 0) as total
            FROM schoolFees sc
            LEFT JOIN (
                SELECT classe_id, speciality_id, COUNT(*) as total
                FROM student
                GROUP BY classe_id, speciality_id
            ) student_count ON student_count.classe_id = sc.classe_id AND student_count.speciality_id = sc.speciality_id
        ';
        
        $result = $conn->executeQuery($sql)->fetchOne();
        
        return $result ? (float)$result : 0.0;
    }
    // use pure SQL to get get this student's speciality fees according to the speciality level(the class specialityClass is represented in the database by the table schoolfees)
    // this function is called in the PaymentController to get the fees for a student when we view his payment details
    public function getStudentSpecialityFees($specialityId, $levelId): float
    {
        $conn = $this->getEntityManager()->getConnection();
        
        $sql = '
            SELECT sc.fees
            FROM schoolFees sc
            JOIN speciality sp ON sp.id=sc.speciality_id
            JOIN level l ON l.id=sc.level_id 
            WHERE sc.speciality_id=:specialityId
            AND sc.level_id=:levelId
        ';
        
        $stmt = $conn->prepare($sql);
        $stmt->bindValue('specialityId', (int) $specialityId, \PDO::PARAM_INT);
        $stmt->bindValue('levelId', (int) $levelId, \PDO::PARAM_INT);
        $result = $stmt->executeQuery()->fetchOne();
        // Ou pour versions plus anciennes: $stmt->execute()->fetchColumn();
        
        return $result ? (float)$result : 0.0;
    }
    

}
