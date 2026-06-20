<?php

namespace App\Controller;

use App\Entity\Term;
use App\Form\TermForm;
use App\Repository\TermRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Service\CurrentUserService; 

#[Route('/term')]
final class TermController extends AbstractController
{

    #[Route(name: 'app_term_index', methods: ['GET'])]
    public function index(
        TermRepository $termRepository,
        CurrentUserService $currentUserService,
        Request $request, 
        EntityManagerInterface $entityManager,
        ): Response
    {
        if ($this->getUser() == null) {
            return $this->redirectToRoute('app_login');
        }
        if (!$currentUserService->hasAdminAccess()) {
            $this->addFlash('error', 'Accès non autorisé.');
            return $this->redirectToRoute('app_dashboard');
        }

        // 2. Récupérer le contexte
        $context = $currentUserService->getContext();
        $currentSchool = $context['school'];
        $currentSchoolYear = $context['schoolYear'];
        $currentUserId = $currentUserService->getCurrentUserId();
        $schoolId = $currentSchool->getId();
        $schoolYearId = $currentSchoolYear->getId();

        return $this->render('term/index.html.twig', [
            'terms' => $termRepository->getTermsForSchoolAndYear($schoolId, $schoolYearId),
        ]);
    }

    #[Route('/new', name: 'app_term_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        if ($this->getUser() == null) { 
            return $this->redirectToRoute('app_login');
        }
        $term = new Term();
        $form = $this->createForm(TermForm::class, $term);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($term);

            if ($entityManager->flush() === null) {
                $this->addFlash('success', 'The term has been created successfully.');
            } else {
                $this->addFlash('error', 'There was an error creating the term. Please try again.');
            }

            return $this->redirectToRoute('app_term_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('term/new.html.twig', [
            'term' => $term,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_term_show', methods: ['GET'])]
    public function show(Term $term): Response
    {
        if ($this->getUser() == null) {
            return $this->redirectToRoute('app_login');
        }
        return $this->render('term/show.html.twig', [
            'term' => $term,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_term_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Term $term, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(TermForm::class, $term);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            if ($entityManager->flush() === null) {
                $this->addFlash('success', 'The term has been updated successfully.');
            } else {
                $this->addFlash('error', 'There was an error updating the term. Please try again.');
            }

            return $this->redirectToRoute('app_term_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('term/edit.html.twig', [
            'term' => $term,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_term_delete', methods: ['POST'])]
    public function delete(Request $request, Term $term, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete' . $term->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($term);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_term_index', [], Response::HTTP_SEE_OTHER);
    }
}
