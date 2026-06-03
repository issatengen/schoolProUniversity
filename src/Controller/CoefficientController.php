<?php

namespace App\Controller;

use App\Entity\Coefficient;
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
    public function index(CoefficientRepository $coefficientRepository): Response
    {
        return $this->render('coefficient/index.html.twig', [
            'coefficients' => $coefficientRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_coefficient_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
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
        ]);
    }

    #[Route('/{id}', name: 'app_coefficient_show', methods: ['GET'])]
    public function show(Coefficient $coefficient): Response
    {
        return $this->render('coefficient/show.html.twig', [
            'coefficient' => $coefficient,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_coefficient_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Coefficient $coefficient, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(CoefficientForm::class, $coefficient);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_coefficient_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('coefficient/edit.html.twig', [
            'coefficient' => $coefficient,
            'form' => $form,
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
