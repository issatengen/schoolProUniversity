<?php

namespace App\Controller;

use App\Entity\Coefficient;
use App\Entity\School;
use App\Entity\SchoolYear;
use App\Entity\Speciality;
use App\Form\CoefficientForm;
use App\Repository\CoefficientRepository;
use App\Service\CurrentUserService;
use App\Repository\SpecialityRepository;
use App\Repository\SubjectRepository;
use Doctrine\ORM\EntityManagerInterface;
use phpDocumentor\Reflection\Types\This;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/coefficient')]
final class CoefficientController extends AbstractController
{
    #[Route(name: 'app_coefficient_index', methods: ['GET'])]
    public function index(Request $request, CoefficientRepository $coefficientRepository, EntityManagerInterface $entityManager ): Response
    {
        $session = $request->getSession();
        $schoolYearId = $session->get('school_year_id');
        $schoolId = $session->get('current_school_id');
        $currentSchoolYear = null;
        if ($schoolYearId) {
            $currentSchoolYear = $entityManager->getRepository(SchoolYear::class)->find($schoolYearId);
            $currentSchool = $entityManager->getRepository(School::class)->find($schoolId);
        }
        return $this->render('coefficient/index.html.twig', [
            'coefficients' => $coefficientRepository->findAll(),
            'current_school_year' => $currentSchoolYear,
            'current_school' => $currentSchool,
        ]);
    }

    #[Route('/new', name: 'app_coefficient_new', methods: ['GET', 'POST'])]
    public function new(
        Request $request,
        EntityManagerInterface $entityManager,
        CurrentUserService $currentUserService,
        SpecialityRepository $specialityRepository,
        SubjectRepository $subjectRepository
    ): Response
    {
        if(!$currentUserService->hasDeanAccess() && !$currentUserService->hasAdminAccess()){
            $this->addFlash('error', 'Accès refusé! contacter un administrateur');
            return  $this->render('app_dashboard');
        }

        $context = $currentUserService->getContext();
        $schoolId = $context['schoolId'];
        $schoolYearId = $context['schoolYearId'];
        $currentSchool = $context['school'];
        $currentSchoolYear = $context['schoolYear'];
        $session = $request->getSession();

        $specialities = $specialityRepository->getSpecialitiesForSchoolAndYear($schoolId, $schoolYearId);
        $subjects = $subjectRepository->findAll();

        $coefficient = new Coefficient();
        $form = $this->createForm(CoefficientForm::class, $coefficient);
        $form->handleRequest($request);

        $specialityLabel = $request->request->get('speciality');
        $subjectLabel = $request->request->get('subject');

        if ($specialityLabel) {
            $speciality = $specialityRepository->findOneBy(['specialityLabel' => $specialityLabel]);
            if ($speciality) {
                $coefficient->setSpeciality($speciality);
            } else {
                $this->addFlash('error', 'Select a speciality!');
                return $this->redirectToRoute('app_coefficient_new');
            }
        }
        if ($subjectLabel) {
            $subject = $subjectRepository->findOneBy(['subjectLabel' => $subjectLabel]);
            if ($subject) {
                $coefficient->setSubject($subject);
            } else {
                $this->addFlash('error', 'Select a subject!');
                return $this->redirectToRoute('app_coefficient_new');
            }
        }

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($coefficient);
            $entityManager->flush();

            $this->addFlash('success', 'Save successfully');

            return $this->redirectToRoute('app_coefficient_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('coefficient/new.html.twig', [
            'coefficient' => $coefficient,
            'specialities' => $specialities,
            'subjects' => $subjects,
            'form' => $form,
            'current_school_year' => $currentSchoolYear,
            'current_school' => $currentSchool,
        ]);
    }

    #[Route('/export', name: 'app_coefficient_export', methods: ['GET'])]
    public function export(
        CoefficientRepository $coefficientRepository,
        Request $request,
        CurrentUserService $currentUserService,
        EntityManagerInterface $entityManager
    ): Response
    {
        if (!$currentUserService->hasAdminAccess() && !$currentUserService->hasDeanAccess()) {
            $this->addFlash('error', 'Accès non autorisé.');
            return $this->redirectToRoute('app_dashboard');
        }

        $coefficients = $coefficientRepository->findAll();
        // the logic to export the expenses to Excel goes here
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        // Set the header row
        $sheet->setCellValue('A1', 'Code');
        $sheet->setCellValue('B1', 'Value');
        $sheet->setCellValue('C1', 'Subject');
        $sheet->setCellValue('D1', 'Speciality');

        // Populate the data rows
        $row = 2;
        foreach ($coefficients as $coefficient) {
            $sheet->setCellValue('A' . $row, $coefficient->getCode());
            $sheet->setCellValue('B' . $row, $coefficient->getValue());
            $sheet->setCellValue('C' . $row, $coefficient->getSubject()->getSubjectLabel());
            $sheet->setCellValue('D' . $row, $coefficient->getSpeciality()->getSpecialityLabel());
            $row++;
        }
        $response = new StreamedResponse(function() use ($spreadsheet) {
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
        });
        $response->headers->set('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        $response->headers->set('Content-Disposition', 'attachment;filename="credits-specialities.xlsx"');
        return $response;
    }

    #[Route('/import', name: 'app_coefficient_import', methods: ['POST'])]
    public function import(
        Request $request,
        EntityManagerInterface $entityManager,
        CurrentUserService $currentUserService,
        CoefficientRepository $coefficientRepository,
        SubjectRepository $subjectRepository
    ): Response
    {
        if ($this->getUser() == null) {
            return $this->redirectToRoute('app_login');
        }
        if (!$currentUserService->hasAdminAccess() && !$currentUserService->hasDeanAccess()) {
            $this->addFlash('error', 'Accès non autorisé.');
            return $this->redirectToRoute('app_dashboard');
        }
        $file = $request->files->get('csv_file');

        // Check if a file was uploaded
        if (!$file) {
            $this->addFlash('error', 'No file uploaded.');
            return $this->redirectToRoute('app_speciality_index');
        }

        // Select all the subjects from the database to make sure we don't have duplicates
        $existingCoefficients = $coefficientRepository->findAll();
        $existingCoefficientsCodes = array_map(function($coefficient) {
            return $coefficient->getCode();
        }, $existingCoefficients);

        // Load the Excel file
        $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($file->getPathname());
        $sheet = $spreadsheet->getActiveSheet();
        $highestRow = $sheet->getHighestRow();

        // Loop through each row of the Excel file
        for ($row = 2; $row <= $highestRow; $row++) {
            $coefficient = new Coefficient();
            $coefficient ->setCode($sheet->getCell('A' . $row)->getValue());
            $coefficient->setValue($sheet->getCell('B' . $row)->getValue());

            $subject = $subjectRepository->findOneBy(['subjectLabel' => $sheet->getCell('C' . $row)->getValue() ]);
            $speciality = $entityManager->getRepository(Speciality::class)->findOneBy(['specialityLabel' => $sheet->getCell('D' .$row)->getValue()]);

            $coefficient->setSubject($subject);
            $coefficient->setSpeciality($speciality);

            // Check if the codecode already exists in the database
            if (in_array($coefficient->getCode(), $existingCoefficients)) {
                $this->addFlash('error', 'Subject with code ' . $coefficient->getCode() . ' already exists. Please check your Excel file and try again.');
                continue; // Skip this subject and continue with the next one
            }
            $entityManager->persist($coefficient);
        }
        $entityManager->flush();
        $this->addFlash('sussess', 'Saved successfully');
        return $this->redirectToRoute('app_coefficient_index');
    }


    #[Route('/{id}', name: 'app_coefficient_show', methods: ['GET'])]
    public function show(
        Request $request,
        Coefficient $coefficient,
        CurrentUserService $currentUserService
    ): Response
    {
        if(!$currentUserService->hasAdminAccess() && !$currentUserService->hasDeanAccess()){
            $this->addFlash('erreo', 'Access denied!');
            return $this->redirectToRoute('app_dashboard');
        }
        $context = $currentUserService->getContext();

        return $this->render('coefficient/show.html.twig', [
            'coefficient' => $coefficient,
            'current_school_year' => $context['schoolYear'],
            'current_school' => $context['school']
        ]);
    }

    #[Route('/{id}/edit', name: 'app_coefficient_edit', methods: ['GET', 'POST'])]
    public function edit(
        Request $request,
        Coefficient $coefficient,
        EntityManagerInterface $entityManager,
        SpecialityRepository $specialityRepository,
        SubjectRepository $subjectRepository
    ): Response
    {
        $session = $request->getSession();
        $schoolYearId = $session->get('school_year_id');
        $schoolId = $session->get('current_school_id');
        $currentSchoolYear = null;
        if ($schoolYearId) {
            $currentSchoolYear = $entityManager->getRepository(SchoolYear::class)->find($schoolYearId);
            $currentSchool = $entityManager->getRepository(School::class)->find($schoolId);
        }
        $form = $this->createForm(CoefficientForm::class, $coefficient);
        $form->handleRequest($request);


        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_coefficient_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('coefficient/edit.html.twig', [
            'coefficient' => $coefficient,
            'specialities' => $specialityRepository,
            'subjects' => $subjectRepository,
            'form' => $form,
            'current_school_year' => $currentSchoolYear,
            'current_school' => $currentSchool,
        ]);
    }

    #[Route('/{id}', name: 'app_coefficient_delete', methods: ['POST'])]
    public function delete(Request $request, Coefficient $coefficient, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete' . $coefficient->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($coefficient);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_coefficient_index', [], Response::HTTP_SEE_OTHER);
    }
}
