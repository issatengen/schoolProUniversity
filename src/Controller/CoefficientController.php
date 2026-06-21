<?php

namespace App\Controller;

use App\Entity\Coefficient;
use App\Entity\School;
use App\Entity\SchoolYear;
use App\Form\CoefficientForm;
use App\Repository\CoefficientRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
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
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $session = $request->getSession();
        $schoolYearId = $session->get('school_year_id');
        $schoolId = $session->get('current_school_id');
        $currentSchoolYear = null;
        if ($schoolYearId) {
            $currentSchoolYear = $entityManager->getRepository(SchoolYear::class)->find($schoolYearId);
            $currentSchool = $entityManager->getRepository(School::class)->find($schoolId);
        }
        $coefficient = new Coefficient();
        $form = $this->createForm(CoefficientForm::class, $coefficient);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($coefficient);
            $entityManager->flush();

            return $this->redirectToRoute('app_coefficient_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('coefficient/new.html.twig', [
            'coefficient' => $coefficient,
            'form' => $form,
            'current_school_year' => $currentSchoolYear,
            'current_school' => $currentSchool,
        ]);
    }

    #[Route('/{id}', name: 'app_coefficient_show', methods: ['GET'])]
    public function show(Request $request, Coefficient $coefficient): Response
    {
        $session = $request->getSession();
        $schoolYearId = $session->get('school_year_id');
        $schoolId = $session->get('current_school_id');
        $currentSchoolYear = null;
        if ($schoolYearId) {
            $currentSchoolYear = $entityManager->getRepository(SchoolYear::class)->find($schoolYearId);
            $currentSchool = $entityManager->getRepository(School::class)->find($schoolId);
        }
        return $this->render('coefficient/show.html.twig', [
            'coefficient' => $coefficient,
            'current_school_year' => $currentSchoolYear,
            'current_school' => $currentSchool,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_coefficient_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Coefficient $coefficient, EntityManagerInterface $entityManager): Response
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
