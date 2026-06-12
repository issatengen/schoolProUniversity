<?php

namespace App\Controller;

use App\Entity\Installment;
use App\Entity\School;
use App\Entity\SchoolYear;
use App\Form\InstallmentForm;
use App\Repository\InstallmentRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/installment')]
final class InstallmentController extends AbstractController
{
    #[Route(name: 'app_installment_index', methods: ['GET'])]
    public function index(Request $request, InstallmentRepository $installmentRepository, EntityManagerInterface $entityManager): Response
    {
         // Get current school year from session
        $currentSchoolYearLabel = 'N/A';
        $currentSchoolYear = null;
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
        return $this->render('installment/index.html.twig', [
            'installments' => $installmentRepository->getSchoolInstallments($schoolId, $schoolYearId),
            'currentSchoolYearLabel' => $currentSchoolYearLabel ?? 'N/A',
            'current_school' => $currentSchool,
        ]);
    }

    #[Route('/new', name: 'app_installment_new', methods: ['GET', 'POST'])]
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
        $installment = new Installment();
        $form = $this->createForm(InstallmentForm::class, $installment);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($installment);
            $entityManager->flush();

            return $this->redirectToRoute('app_installment_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('installment/new.html.twig', [
            'installment' => $installment,
            'form' => $form,
            'current_school' => $currentSchool,
            'currentSchoolYearLabel' => $currentSchoolYearLabel ?? 'N/A',
        ]);
    }

    #[Route('/{id}', name: 'app_installment_show', methods: ['GET'])]
    public function show(Request $request, Installment $installment, EntityManagerInterface $entityManager): Response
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
        return $this->render('installment/show.html.twig', [
            'installment' => $installment,
            'current_school' => $currentSchool,
            'currentSchoolYearLabel' => $currentSchoolYearLabel ?? 'N/A',
        ]);
    }

    #[Route('/{id}/edit', name: 'app_installment_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Installment $installment, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(InstallmentForm::class, $installment);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_installment_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('installment/edit.html.twig', [
            'installment' => $installment,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_installment_delete', methods: ['POST'])]
    public function delete(Request $request, Installment $installment, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$installment->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($installment);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_installment_index', [], Response::HTTP_SEE_OTHER);
    }
}
