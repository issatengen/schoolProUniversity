<?php

namespace App\Controller;

use App\Entity\Speciality;
use App\Entity\Classe;
use App\Entity\School;
use App\Entity\SchoolYear;
use App\Entity\Term;
use App\Entity\Student;
use App\Entity\Level;
use App\Form\SpecialityForm;
use App\Repository\SpecialityRepository;
use App\Repository\TermRepository;
use Doctrine\ORM\EntityManagerInterface;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Symfony\Component\Routing\Attribute\Route;
use App\Service\CurrentUserService;

#[Route('/speciality')]
final class SpecialityController extends AbstractController
{

    #[Route(name: 'app_speciality_index', methods: ['GET'])]
    public function index(
        Request $request,
        EntityManagerInterface $entityManager,
        SpecialityRepository $specialityRepository,
        CurrentUserService $currentUserService
    ): Response
    {
        if ($this->getUser() == null) {
            return $this->redirectToRoute('app_login');
        }

        if (!$currentUserService->hasAdminAccess() && !$currentUserService->hasDeanAccess()) {
            $this->addFlash('error', 'Accès non autorisé.');
            return $this->redirectToRoute('app_dashboard');
        }
        $context = $currentUserService->getContext();
        $school = $context['school'];
        $currentSchoolYear = $context['schoolYear'];
        $schoolId = $context['schoolId'];
        $schoolYearId = $context['schoolYearId'];
        $specialities = $specialityRepository->getSpecialitiesForSchoolAndYear($schoolId, $schoolYearId);

        return $this->render('speciality/index.html.twig', [ 
            'specialities' => $specialities,
            'currentSchoolYear' => $currentSchoolYear,
            'current_school' => $school,
        ]);
    }

    #[Route('/new', name: 'app_speciality_new', methods: ['GET', 'POST'])]
    public function new(
        Request $request,
        EntityManagerInterface $entityManager,
        #[Autowire('Doc/timesTable')] string $location,
        CurrentUserService $currentUserService
    ): Response
    {
        if (!$currentUserService->hasAdminAccess() && !$currentUserService->hasDeanAccess()) {
            $this->addFlash('error', 'Accès non autorisé.');
            return $this->redirectToRoute('app_dashboard');
        }
        $context = $currentUserService->getContext();
        $schoolId = $context['schoolId'];


        $speciality = new Speciality();
        
        $form = $this->createForm(SpecialityForm::class, $speciality, [
            'school_id' => $schoolId
        ]);
        
        $form->handleRequest($request);

        $agenda = $form->get('agenda')->getData();
        if($agenda){
            $newAgenda = uniqid('agen_lgx_', true) .'.'. $agenda->guessExtension();
            $agenda->move($location, $newAgenda);
            $speciality->setAgenda($newAgenda);
        }

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($speciality);
            $entityManager->flush();

            $this->addFlash('success','Specialité créée avec succès');

            return $this->redirectToRoute('app_speciality_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('speciality/new.html.twig', [
            'speciality' => $speciality,
            'form' => $form,
            'current_school' => $context['school']
        ]);
    }

    #[Route('/export', name: 'app_export_specialities', methods: ['GET'])]
    public function export(SpecialityRepository $specialityRepository, Request $request, CurrentUserService $currentUserService, EntityManagerInterface $entityManager): Response
    {
        if (!$currentUserService->hasAdminAccess() && !$currentUserService->hasDeanAccess()) {
            $this->addFlash('error', 'Accès non autorisé.');
            return $this->redirectToRoute('app_dashboard');
        }

        $context = $currentUserService->getContext();
        $schoolId = $context['schoolId'];
        $schoolYearId = $context['schoolYearId'];

        $specialities = $specialityRepository->getSpecialitiesForSchoolAndYear($schoolId, $schoolYearId);
        // the logic to export the expenses to Excel goes here
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        // Set the header row
        $sheet->setCellValue('A1', 'Code');
        $sheet->setCellValue('B1', 'Label');
        $sheet->setCellValue('C1', 'Platform link');
        $sheet->setCellValue('D1', 'Level');

        // Populate the data rows
        $row = 2;
        foreach ($specialities as $specialitie) {
            $sheet->setCellValue('A' . $row, $specialitie->getSpecialityCode());
            $sheet->setCellValue('B' . $row, $specialitie->getSpecialityLabel());
            $sheet->setCellValue('C' . $row, $specialitie->getCourseLink());
            $sheet->setCellValue('D' . $row, $specialitie->getLevel()->getCode());
            $row++;
        }
        $response = new StreamedResponse(function() use ($spreadsheet) {
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
        });
        $response->headers->set('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        $response->headers->set('Content-Disposition', 'attachment;filename="Specialities.xlsx"');
        return $response;
    }

    #[Route('/import', name: 'app_speciality_import', methods: ['POST'])]
//    public function import(
//        Request $request,
//        EntityManagerInterface $entityManager,
//        CurrentUserService $currentUserService
//    ): Response
//    {
//        if ($this->getUser() == null) {
//            return $this->redirectToRoute('app_login');
//        }
//        if (!$currentUserService->hasAdminAccess() && !$currentUserService->hasDeanAccess()) {
//            $this->addFlash('error', 'Accès non autorisé.');
//            return $this->redirectToRoute('app_dashboard');
//        }
//        $file = $request->files->get('csv_file');
//
//        // Check if a file was uploaded
//        if (!$file) {
//            $this->addFlash('error', 'No file uploaded.');
//            return $this->redirectToRoute('app_speciality_index');
//        }
//
//        // Select all the subjects from the database to make sure we don't have duplicates
//        $existingSpecialities = $entityManager->getRepository(Speciality::class)->findAll();
//        $existingSpecialitiesCodes = array_map(function($speciality) {
//            return $speciality->getSpecialityCode();
//        }, $existingSpecialities);
//
//        // Load the Excel file
//        $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($file->getPathname());
//        $sheet = $spreadsheet->getActiveSheet();
//        $highestRow = $sheet->getHighestRow();
//
//        // Loop through each row of the Excel file
//        for ($row = 2; $row <= $highestRow; $row++) {
//            $speciality = new Speciality();
//            $speciality ->setSpecialityCode($sheet->getCell('A' . $row)->getValue());
//            $speciality->setSpecialityLabel($sheet->getCell('B' . $row)->getValue());
//            $speciality->setCourseLink($sheet->getCell('C' . $row)->getValue());
//            $levelCode = $sheet->getCell('D' . $row)->getValue();
//            $level = $entityManager->getRepository(Level::class)->find($levelCode);
//            $speciality->setLevel($level);
//            // Check if the subject code already exists in the database
//            if (in_array($speciality->getSubjectCode(), $existingSpecialitiesCodes)) {
//                $this->addFlash('error', 'Subject with code ' . $speciality->getSpecialityCode() . ' already exists. Please check your Excel file and try again.');
//                continue; // Skip this subject and continue with the next one
//            }
//            $entityManager->persist($speciality);
//        }
//        $entityManager->flush();
//        return $this->redirectToRoute('app_speciality_index');
//    }

    #[Route('/{id}/edit', name: 'app_speciality_edit', methods: ['GET', 'POST'])]
    public function edit(
        Request $request,
        Speciality $speciality,
        EntityManagerInterface $entityManager,
        #[Autowire('Doc/timesTable')] string $location,
        CurrentUserService $currentUserService
    ): Response
    {
        if ($this->getUser() == null) {
            return $this->redirectToRoute('app_login');
        }
        if (!$currentUserService->hasAdminAccess() && !$currentUserService->hasDeanAccess()) {
            $this->addFlash('error', 'Accès non autorisé.');
            return $this->redirectToRoute('app_dashboard');
        }
        $context = $currentUserService->getContext();
        $schoolId = $context['schoolId'];

        $form = $this->createForm(SpecialityForm::class, $speciality, [
            'school_id' => $schoolId
        ]);
        $form->handleRequest($request);

        $agenda = $form->get('agenda')->getData();
        if($agenda){
            $oldAgenda = $speciality->getAgenda();
            if($oldAgenda){
                $oldPath = $location . '/' . $oldAgenda;
                if(file_exists($oldPath)){
                    unlink($oldPath);
                }
            }
            $newAgenda = uniqid('agen_lgx_', true) .'.'. $agenda->guessExtension();
            $agenda->move($location, $newAgenda);
            $speciality->setAgenda($newAgenda);
        }

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();
            $this->addFlash('success','Specialité modifiée avec succès');

            return $this->redirectToRoute('app_speciality_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('speciality/edit.html.twig', [
            'speciality' => $speciality,
            'form' => $form,
            'current_school' => $context['school']
        ]);
    }

    #[Route('/{id}/{levelId}', name: 'app_speciality_show', methods: ['GET'])]
    public function show(
        $id, 
        $levelId, 
        Speciality $speciality, 
        EntityManagerInterface $entityManager,
        Request $request,
        TermRepository $termRepository
    ): Response
    {
        if ($this->getUser() == null) {
            return $this->redirectToRoute('app_login');
        }

        $session = $request->getSession();
        $schoolYearId = $session->get('school_year_id');
        $schoolId = $session->get('current_school_id');
        $currentSchoolYear = null; 
        if ($schoolYearId) {
            $currentSchoolYear = $entityManager->getRepository(SchoolYear::class)->find($schoolYearId);
            $currentSchool = $entityManager->getRepository(School::class)->find($schoolId);
        }

        $specialityId = $entityManager->getRepository(Speciality::class)->find($id);
        $level = $entityManager->getRepository(Level::class)->find($levelId);
        $class = $entityManager->getRepository(Speciality::class)->find($id)->getClass();
        if (!$specialityId) {
            $this->addFlash('error', 'The class you are trying to access does not exist.');
            return $this->redirectToRoute('app_classe_index', [], Response::HTTP_SEE_OTHER);
        }
        $students = $entityManager->getRepository(Student::class)->findBy(['speciality' => $specialityId], ['studentName' => 'ASC']);
        if (count($students) === 0) {
            $this->addFlash('info', 'No students are enrolled in this class yet.');
        }
        $terms = $termRepository->getTermsForSchoolAndYear($schoolId, $schoolYearId);

        return $this->render('speciality/show.html.twig', [
            'speciality' => $speciality,
            'students' => $students,
            'terms' => $terms,
            'class' => $class,
            'levelId' => $levelId,
            'currentSchoolYear' => $currentSchoolYear,
        ]);
    }

    #[Route('/{id}', name: 'app_speciality_delete', methods: ['POST'])]
    public function delete(Request $request, Speciality $speciality, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete' . $speciality->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($speciality);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_speciality_index', [], Response::HTTP_SEE_OTHER);
    }
}