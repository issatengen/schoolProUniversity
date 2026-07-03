<?php

namespace App\Controller;

use App\Entity\SpecialityClasse;
use App\Entity\SchoolYear;
use App\Entity\School;
use App\Form\SpecialityClasseForm;
use App\Repository\SpecialityClasseRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/speciality/classe')]
final class SpecialityClasseController extends AbstractController
{
    #[Route(name: 'app_speciality_classe_index', methods: ['GET'])]
    public function index(Request $request, EntityManagerInterface $entityManager, SpecialityClasseRepository $specialityClasseRepository): Response
    {
        if ($request) {
            $session = $request->getSession();
            $schoolId = $session->get('current_school_id');
            $currentSchool = $entityManager->getRepository(School::class)->find($schoolId);
            $currentSchoolYearLabel = $session->get('school_year_label', 'N/A');
            $schoolYearId = $session->get('school_year_id'); 
            if ($schoolYearId) {
                $currentSchoolYear = $entityManager->getRepository(SchoolYear::class)->find($schoolYearId);
            }
            $fees = $specialityClasseRepository->getForSchoolAndSchoolYear($schoolId, $schoolYearId);
        }
        return $this->render('speciality_classe/index.html.twig', [
            'speciality_classes' => $fees,
            'currentSchoolYearLabel' => $currentSchoolYearLabel ?? 'N/A',
            'current_school' => $currentSchool,
        ]);
    }

    #[Route('/new', name: 'app_speciality_classe_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        if ($request) {
            $session = $request->getSession();
            $schoolId = $session->get('current_school_id');
            $currentSchool = $entityManager->getRepository(School::class)->find($schoolId);
            $currentSchoolYearLabel = $session->get('school_year_label', 'N/A');
            $schoolYearId = $session->get('school_year_id');
            if ($schoolYearId) {
                $currentSchoolYear = $entityManager->getRepository(SchoolYear::class)->find($schoolYearId);
            }
        }
        $specialityClasse = new SpecialityClasse();
        $form = $this->createForm(SpecialityClasseForm::class, $specialityClasse);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($specialityClasse);
            $entityManager->flush();

            return $this->redirectToRoute('app_speciality_classe_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('speciality_classe/new.html.twig', [
            'speciality_classe' => $specialityClasse,
            'form' => $form,
            'currentSchoolYearLabel' => $currentSchoolYearLabel ?? 'N/A',
            'current_school' => $currentSchool,
        ]);
    }

    #[Route('/{id}', name: 'app_speciality_classe_show', methods: ['GET'])]
    public function show(SpecialityClasse $specialityClasse, Request $request, EntityManagerInterface $entityManager): Response
    {
        if ($request) {
            $session = $request->getSession();
            $schoolId = $session->get('current_school_id');
            $currentSchool = $entityManager->getRepository(School::class)->find($schoolId);
            $currentSchoolYearLabel = $session->get('school_year_label', 'N/A');
            $schoolYearId = $session->get('school_year_id');
            if ($schoolYearId) {
                $currentSchoolYear = $entityManager->getRepository(SchoolYear::class)->find($schoolYearId);
            }
        }
        return $this->render('speciality_classe/show.html.twig', [
            'speciality_classe' => $specialityClasse,
            'currentSchoolYearLabel' => $currentSchoolYearLabel ?? 'N/A',
            'current_school' => $currentSchool,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_speciality_classe_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, SpecialityClasse $specialityClasse, EntityManagerInterface $entityManager): Response
    {
        if ($request) {
            $session = $request->getSession();
            $schoolId = $session->get('current_school_id');
            $currentSchool = $entityManager->getRepository(School::class)->find($schoolId);
            $currentSchoolYearLabel = $session->get('school_year_label', 'N/A');
            $schoolYearId = $session->get('school_year_id');
            if ($schoolYearId) {
                $currentSchoolYear = $entityManager->getRepository(SchoolYear::class)->find($schoolYearId);
            }
        }
        $form = $this->createForm(SpecialityClasseForm::class, $specialityClasse);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_speciality_classe_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('speciality_classe/edit.html.twig', [
            'speciality_classe' => $specialityClasse,
            'form' => $form,
            'currentSchoolYearLabel' => $currentSchoolYearLabel ?? 'N/A',
            'current_school' => $currentSchool,
        ]);
    }

    #[Route('/{id}', name: 'app_speciality_classe_delete', methods: ['POST'])]
    public function delete(Request $request, SpecialityClasse $specialityClasse, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$specialityClasse->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($specialityClasse);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_speciality_classe_index', [], Response::HTTP_SEE_OTHER);
    }
}
