<?php

namespace App\Controller;

use App\Entity\Classe;
use App\Entity\Speciality;
use App\Entity\Student;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Doctrine\ORM\EntityManagerInterface;

final class SchoolIdController extends AbstractController
{
    #[Route('/schoolid/{id}', name: 'app_school_id')]
    public function index($id, EntityManagerInterface $entityManager): Response
    {
        $speciality = $entityManager->getRepository(Speciality::class)->find($id);
        if (!$speciality) {
            throw $this->createNotFoundException('Speciality not found');
        }

        return $this->render('school_id/index.html.twig', [
            'students' => $speciality->getStudents(),
            'classe' => $speciality,
        ]);
    }
    // Single student ID
    #[Route('/schoolid{studentId}', name: 'app_student_id')]
    public function studentId($studentId, EntityManagerInterface $entityManager): Response
    {
        $studentsInfos = $entityManager->getRepository(Student::class)->find($studentId);
        if (!$studentsInfos) {
            throw $this->createNotFoundException('Student not found');
        }
        return $this->render('school_id/student_id.html.twig', [
            'student' => $studentsInfos,
        ]);
    }
}
