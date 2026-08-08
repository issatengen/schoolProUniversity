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
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/speciality')]
final class SpecialityController extends AbstractController
{

    #[Route(name: 'app_speciality_index', methods: ['GET'])]
    public function index(Request $request, EntityManagerInterface $entityManager, SpecialityRepository $specialityRepository): Response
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
        $specialities = $specialityRepository->getSpecialitiesForSchoolAndYear($schoolId, $schoolYearId);

        return $this->render('speciality/index.html.twig', [ 
            'specialities' => $specialities,
            'currentSchoolYear' => $currentSchoolYear,
            'current_school' => $currentSchool,
        ]);
    }

    #[Route('/new', name: 'app_speciality_new', methods: ['GET', 'POST'])]
    public function new(
        Request $request,
        EntityManagerInterface $entityManager,
        #[Autowire('Doc/timesTable')] string $location,
    ): Response
    {
        $speciality = new Speciality();
        
        $session = $request->getSession();
        $schoolId = $session->get('current_school_id');
        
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
        ]);
    }

    // ✅ EDIT : doit être AVANT la route show
    #[Route('/{id}/edit', name: 'app_speciality_edit', methods: ['GET', 'POST'])]
    public function edit(
        Request $request,
        Speciality $speciality,
        EntityManagerInterface $entityManager,
        #[Autowire('Doc/timesTable')] string $location,
    ): Response
    {
        if ($this->getUser() == null) {
            return $this->redirectToRoute('app_login');
        } 
        
        $form = $this->createForm(SpecialityForm::class, $speciality);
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
        ]);
    }

    // ✅ SHOW : doit être APRÈS edit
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