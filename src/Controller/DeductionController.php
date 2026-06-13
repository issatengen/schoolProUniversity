<?php

namespace App\Controller;

use App\Entity\Deduction;
use App\Entity\School;
use App\Entity\SchoolYear;
use App\Entity\Registration;
use App\Form\DeductionForm;
use App\Repository\DeductionRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/deduction')]
final class DeductionController extends AbstractController
{
    #[Route(name: 'app_deduction_index', methods: ['GET'])]
    public function index(Request $request, DeductionRepository $deductionRepository, EntityManagerInterface $entityManager): Response
    {
        $session = $request->getSession();
        $schoolYearId = $session->get('school_year_id');
        $schoolId = $session->get('current_school_id');
        $currentSchoolYear = null;
        if ($schoolYearId) {
            $currentSchoolYear = $entityManager->getRepository(SchoolYear::class)->find($schoolYearId);
            $currentSchool = $entityManager->getRepository(School::class)->find($schoolId); 
        }
        return $this->render('deduction/index.html.twig', [
            'deductions' => $deductionRepository->thisSchoolThisYear($schoolId, $schoolYearId),
            'currentSchoolYear' => $currentSchoolYear,
            'current_school' => $currentSchool,
        ]);
    }

    #[Route('/new', name: 'app_deduction_new', methods: ['GET', 'POST'])]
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
        $deduction = new Deduction();
        $form = $this->createForm(DeductionForm::class, $deduction, [
            'school_id' => $schoolId,
            'school_year_id' => $schoolYearId,
        ]);
        $form->handleRequest($request);

        $checkedRegistrations = $request->request->get('deduction')['registration'] ?? [];
        foreach ($checkedRegistrations as $registrationId) {
            $registration = $entityManager->getRepository(Registration::class)->find($registrationId);
            if ($registration) {
                $deduction->addRegistration($registration);
            }
        }

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($deduction);
            $entityManager->flush();

            return $this->redirectToRoute('app_deduction_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('deduction/new.html.twig', [
            'deduction' => $deduction,
            'form' => $form,
            'registrations' => $entityManager->getRepository(Registration::class)->findAll(),
            'currentSchoolYear' => $currentSchoolYear,
            'current_school' => $currentSchool,
        ]);
    }

    #[Route('/{id}', name: 'app_deduction_show', methods: ['GET'])]
    public function show(Request $request, Deduction $deduction): Response
    {
        $session = $request->getSession();
        $schoolYearId = $session->get('school_year_id');
        $schoolId = $session->get('current_school_id');
        $currentSchoolYear = null;
        if ($schoolYearId) {
            $currentSchoolYear = $entityManager->getRepository(SchoolYear::class)->find($schoolYearId);
            $currentSchool = $entityManager->getRepository(School::class)->find($schoolId);
        }
        return $this->render('deduction/show.html.twig', [
            'deduction' => $deduction,
            'currentSchoolYear' => $currentSchoolYear,
            'current_school' => $currentSchool,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_deduction_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Deduction $deduction, EntityManagerInterface $entityManager): Response
    {
        $session = $request->getSession();
        $schoolYearId = $session->get('school_year_id');
        $schoolId = $session->get('current_school_id');
        $currentSchoolYear = null;
        if ($schoolYearId) {
            $currentSchoolYear = $entityManager->getRepository(SchoolYear::class)->find($schoolYearId);
            $currentSchool = $entityManager->getRepository(School::class)->find($schoolId);
        }
        $form = $this->createForm(DeductionForm::class, $deduction, [
            'school_id' => $schoolId,
            'school_year_id' => $schoolYearId,
        ]);
        $form->handleRequest($request);
        $checkedRegistrations = $request->request->get('deduction')['registration'] ?? [];
        // $deduction->clearRegistrations();
        foreach ($checkedRegistrations as $registrationId) {
            $registration = $entityManager->getRepository(Registration::class)->find($registrationId);
            if ($registration) {
                $deduction->addRegistration($registration);
            }
        }

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($deduction);
            $entityManager->flush();

            return $this->redirectToRoute('app_deduction_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('deduction/edit.html.twig', [
            'deduction' => $deduction,
            'form' => $form,
            'registrations' => $entityManager->getRepository(Registration::class)->findAll(),
            'currentSchoolYear' => $currentSchoolYear,
            'current_school' => $currentSchool,
        ]);
    }

    #[Route('/{id}', name: 'app_deduction_delete', methods: ['POST'])]
    public function delete(Request $request, Deduction $deduction, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$deduction->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($deduction);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_deduction_index', [], Response::HTTP_SEE_OTHER);
    }
}
