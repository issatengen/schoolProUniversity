<?php

namespace App\Controller;

use App\Entity\Installment;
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
    public function index(InstallmentRepository $installmentRepository): Response
    {
        return $this->render('installment/index.html.twig', [
            'installments' => $installmentRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_installment_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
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
        ]);
    }

    #[Route('/{id}', name: 'app_installment_show', methods: ['GET'])]
    public function show(Installment $installment): Response
    {
        return $this->render('installment/show.html.twig', [
            'installment' => $installment,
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
