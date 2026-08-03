<?php

namespace App\Controller;

use App\Entity\Classe;
use App\Entity\Level;
use App\Entity\Speciality;
use App\Entity\Student;
use App\Repository\StudentRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Mpdf;

final class StaticDocumentController extends AbstractController
{
    #[Route('/{classeId}/{specialityId}/{levelId}/attendance-certificate', name: 'app_attendance_certificate', methods: ['GET'])]
    public function index(
        int $classeId,
        int $specialityId,
        int $levelId,
        Request $request,
        EntityManagerInterface $entityManager,
        StudentRepository $studentRepository
    ): Response
    {
        if ($this->getUser() == null) {
            return $this->redirectToRoute('app_login');
        }
        $session = $request->getSession();
        $schoolYearId = $session->get('school_year_id');
        $schoolId = $session->get('current_school_id');

        $classe = $entityManager->getRepository(Classe::class)->find($classeId);
        $speciality = $entityManager->getRepository(Speciality::class)->find($specialityId);
        $level = $entityManager->getRepository(Level::class)->find($levelId);

        $students = $studentRepository->findStudentsByClasseSpecialityLevel(
            $classeId, $specialityId, $levelId, $schoolYearId, $schoolId
        );

        // Base context (shared by all certificates)
        $baseContext = [
            'classe'     => $classe,
            'speciality' => $speciality,
            'level'      => $level,
        ];

        // Build HTML for each student and concatenate
        $allCertificatesHtml = '';
        foreach ($students as $student) {
            $studentContext = array_merge($baseContext, ['student' => $student]);
            $allCertificatesHtml .= $this->renderView(
                'static_document/attendance-certificate.html.twig',
                $studentContext
            );
        }

        // Wrap all certificates in a container with print-friendly page breaks
        $fullHtml = sprintf(
            '<!DOCTYPE html>
            <html>
            <head>
                <meta charset="UTF-8">
                <meta name="viewport" content="width=device-width, initial-scale=1.0">
                <title>Certificats de scolarité</title>
                <style>
                    /* Print: each certificate starts on a new page */
                    @media print {
                        .certificate-wrapper {
                            page-break-after: always;
                        }
                        .certificate-wrapper:last-child {
                            page-break-after: auto;
                        }
                    }
                    /* Optional: add a small margin for screen preview */
                    .certificate-wrapper {
                        margin-bottom: 2rem;
                        padding: 1rem;
                        border-bottom: 1px dashed #ccc;
                    }
                    .certificate-wrapper:last-child {
                        border-bottom: none;
                    }
                </style>
            </head>
            <body>
                %s
            </body>
            </html>',
            $allCertificatesHtml
        );

        return new Response($fullHtml);
    }

    #[Route('/{studentId}/{specialityId}/{levelId}/attestation-certificate', name: 'app_attestation_certificate', methods: ['GET'])]
    public function schoolCertificate(Request $request,int $studentId, int $specialityId,int $levelId, EntityManagerInterface $entityManager, StudentRepository $studentRepository): Response
    {

        if ($this->getUser() == null) {
            return $this->redirectToRoute('app_login');
        }
        $session = $request->getSession();
        $schoolYearId = $session->get('school_year_id');
        $schoolId = $session->get('current_school_id');

        $student = $entityManager->getRepository(Student::class)->find($studentId);
        $speciality = $entityManager->getRepository(Speciality::class)->find($specialityId);
        $level = $entityManager->getRepository(Level::class)->find($levelId);

        return $this->render('static_document/school-certificate.html.twig',[
                'student' => $student
            ]
        );

    }

    // individual attendance certificate
    #[Route('/{studentId}/{specialityId}/{levelId}/attestation-certificate', name: 'app_individual_attendandance_certificate', methods: ['GET'])]
    public function individualAttendanceCertificate(Request $request,int $studentId, int $specialityId,int $levelId, EntityManagerInterface $entityManager, StudentRepository $studentRepository): Response
    {

        if ($this->getUser() == null) {
            return $this->redirectToRoute('app_login');
        }
        $session = $request->getSession();
        $schoolYearId = $session->get('school_year_id');
        $schoolId = $session->get('current_school_id');

        $student = $entityManager->getRepository(Student::class)->find($studentId);
        $speciality = $entityManager->getRepository(Speciality::class)->find($specialityId);
        $level = $entityManager->getRepository(Level::class)->find($levelId);

        return $this->render('static_document/attendance-certificate.html.twig',[
                'student' => $student
            ]
        );

    }


}
