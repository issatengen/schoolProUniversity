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

}
