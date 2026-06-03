<?php

namespace App\Controller;

use App\Entity\EvaluatedCompetence;
use App\Form\EvaluatedCompetenceForm;
use App\Repository\EvaluatedCompetenceRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/evaluated/competence')]
final class EvaluatedCompetenceController extends AbstractController
{
    #[Route(name: 'app_evaluated_competence_index', methods: ['GET'])]
    public function index(EvaluatedCompetenceRepository $evaluatedCompetenceRepository): Response
    {
        return $this->render('evaluated_competence/index.html.twig', [
            'evaluated_competences' => $evaluatedCompetenceRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_evaluated_competence_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $evaluatedCompetence = new EvaluatedCompetence();
        $form = $this->createForm(EvaluatedCompetenceForm::class, $evaluatedCompetence);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($evaluatedCompetence);
            $entityManager->flush();

            return $this->redirectToRoute('app_evaluated_competence_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('evaluated_competence/new.html.twig', [
            'evaluated_competence' => $evaluatedCompetence,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_evaluated_competence_show', methods: ['GET'])]
    public function show(EvaluatedCompetence $evaluatedCompetence): Response
    {
        return $this->render('evaluated_competence/show.html.twig', [
            'evaluated_competence' => $evaluatedCompetence,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_evaluated_competence_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, EvaluatedCompetence $evaluatedCompetence, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(EvaluatedCompetenceForm::class, $evaluatedCompetence);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_evaluated_competence_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('evaluated_competence/edit.html.twig', [
            'evaluated_competence' => $evaluatedCompetence,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_evaluated_competence_delete', methods: ['POST'])]
    public function delete(Request $request, EvaluatedCompetence $evaluatedCompetence, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete' . $evaluatedCompetence->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($evaluatedCompetence);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_evaluated_competence_index', [], Response::HTTP_SEE_OTHER);
    }
}
