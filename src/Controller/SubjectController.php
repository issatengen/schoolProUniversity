<?php

namespace App\Controller;

use App\Entity\Subject;
use App\Form\SubjectForm;
use App\Repository\SubjectRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\StreamedResponse;
use PhpOffice\PhpSpreadsheet\Spreadsheet;      // ✅ corrigé
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;       // ✅ déjà bon
use App\Service\CurrentUserService;

#[Route('/subjects')]
final class SubjectController extends AbstractController
{
    #[Route(name: 'app_subject_index', methods: ['GET'])]
    public function index(SubjectRepository $subjectRepository, CurrentUserService $currentUserService): Response
    {
        if ($this->getUser() == null) {
            return $this->redirectToRoute('app_login');
        }
        if (!$currentUserService->hasAdminAccess() && !$currentUserService->hasAccountantAccess() && !$currentUserService->hasTeacherAccess() && !$currentUserService->hasStudentAccess() && !$currentUserService->hasDeanAccess()) {
            $this->addFlash('error', 'Accès non autorisé.');
            return $this->redirectToRoute('app_dashboard');
        }
        return $this->render('subject/index.html.twig', [
            'subjects' => $subjectRepository->findBy([], ['subjectLabel' => 'ASC']),
        ]);
    }

    #[Route('/new', name: 'app_subject_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        if ($this->getUser() == null) {
            return $this->redirectToRoute('app_login');
        }
        if ($this->getUser() == null) {
            return $this->redirectToRoute('app_login');
        }
        $subject = new Subject();
        $form = $this->createForm(SubjectForm::class, $subject);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($subject);
            if ($entityManager->flush() === false) {
                $this->addFlash('error', 'There was an error creating the subject. Please try again.');
            }
            $this->addFlash('success', 'The subject has been created successfully.');

            return $this->redirectToRoute('app_subject_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('subject/new.html.twig', [
            'subject' => $subject,
            'form' => $form,
        ]);
    }

    // Export to Excel
    #[Route('/export', name: 'app_subject_export', methods: ['GET'])]
    public function export(
        SubjectRepository $subjectRepository,
        CurrentUserService $currentUserService
        ): Response
    {
        if ($this->getUser() == null) {
            return $this->redirectToRoute('app_login');
        }
        if (!$currentUserService->hasAdminAccess() && !$currentUserService->hasAccountantAccess() && !$currentUserService->hasTeacherAccess() && !$currentUserService->hasStudentAccess() && !$currentUserService->hasDeanAccess()) {
            $this->addFlash('error', 'Accès non autorisé.');
            return $this->redirectToRoute('app_dashboard');
        }
        $subjects = $subjectRepository->findAll();
        // Export logic would go here

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        // Set the header row
        $sheet->setCellValue('A1', 'Code');
        $sheet->setCellValue('B1', 'Label');
        $sheet->setCellValue('C1', 'Description');
        $sheet->setCellValue('D1', 'Coefficient');

        // Populate the data rows
        $row = 2;
        foreach ($subjects as $subject) {
            $sheet->setCellValue('A' . $row, $subject->getSubjectCode());
            $sheet->setCellValue('B' . $row, $subject->getSubjectLabel());
            $sheet->setCellValue('C' . $row, $subject->getSubjectDescription());
            $sheet->setCellValue('D' . $row, $subject->getCoefficient());
            $row++;
        }
        $response = new StreamedResponse(function() use ($spreadsheet) {
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
        });
        
        $response->headers->set('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        $response->headers->set('Content-Disposition', 'attachment; filename="subjects.xlsx"');

        return $response;
    }

    // Import from Excel
    #[Route('/import', name: 'app_subject_import', methods: ['POST'])]
    public function import(
        Request $request, 
        EntityManagerInterface $entityManager,
        CurrentUserService $currentUserService
    ): Response
    {
        if ($this->getUser() == null) {
            return $this->redirectToRoute('app_login');
        }
        if (!$currentUserService->hasAdminAccess() && !$currentUserService->hasAccountantAccess() && !$currentUserService->hasStudentAccess() && !$currentUserService->hasDeanAccess()) {
            $this->addFlash('error', 'Accès non autorisé.');
            return $this->redirectToRoute('app_dashboard');
        }
        $file = $request->files->get('csv_file');

        // Check if a file was uploaded
        if (!$file) {
            $this->addFlash('error', 'No file uploaded.');
            return $this->redirectToRoute('app_subject_index');
        }

        // Select all the subjects from the database to make sure we don't have duplicates
        $existingSubjects = $entityManager->getRepository(Subject::class)->findAll();
        $existingSubjectCodes = array_map(function($subject) {
            return $subject->getSubjectCode();
        }, $existingSubjects);

        // Load the Excel file
        $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($file->getPathname());
        $sheet = $spreadsheet->getActiveSheet();
        $highestRow = $sheet->getHighestRow();

        // Loop through each row of the Excel file
        for ($row = 2; $row <= $highestRow; $row++) {
            $subject = new Subject();
            $subject ->setSubjectCode($sheet->getCell('A' . $row)->getValue());
            $subject->setSubjectLabel($sheet->getCell('B' . $row)->getValue());
            $subject->setSubjectDescription($sheet->getCell('C' . $row)->getValue());
            $subject->setCoefficient($sheet->getCell('D' .$row)->getValue());
            // Check if the subject code already exists in the database
            if (in_array($subject->getSubjectCode(), $existingSubjectCodes)) {
                $this->addFlash('error', 'Subject with code ' . $subject->getSubjectCode() . ' already exists. Please check your Excel file and try again.');
                continue; // Skip this subject and continue with the next one
            }
            $entityManager->persist($subject);
        }
        $entityManager->flush();
        return $this->redirectToRoute('app_subject_index');
    }

    #[Route('/{id}', name: 'app_subject_show', methods: ['GET'])]
    public function show(Subject $subject): Response
    {
        if ($this->getUser() == null) {
            return $this->redirectToRoute('app_login');
        }
        return $this->render('subject/show.html.twig', [
            'subject' => $subject,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_subject_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Subject $subject, EntityManagerInterface $entityManager): Response
    {
        if ($this->getUser() == null) {
            return $this->redirectToRoute('app_login');
        }
        $form = $this->createForm(SubjectForm::class, $subject);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();
            if ($entityManager->flush() === null) {
                $this->addFlash('success', 'The subject has been updated successfully.');
            } else {
                $this->addFlash('error', 'There was an error updating the subject. Please try again.');
            }

            return $this->redirectToRoute('app_subject_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('subject/edit.html.twig', [
            'subject' => $subject,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_subject_delete', methods: ['POST'])]
    public function delete(Request $request, Subject $subject, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete' . $subject->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($subject);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_subject_index', [], Response::HTTP_SEE_OTHER);
    }
}
