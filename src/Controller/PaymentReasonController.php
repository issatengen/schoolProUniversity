<?php

namespace App\Controller;

use App\Entity\Payment;
use App\Entity\PaymentReason;
use App\Form\PaymentReasonForm;
use App\Repository\PaymentReasonRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/payment/reason')]
final class PaymentReasonController extends AbstractController
{
    #[Route(name: 'app_payment_reason_index', methods: ['GET'])]
    public function index(PaymentReasonRepository $paymentReasonRepository): Response
    {
        return $this->render('payment_reason/index.html.twig', [
            'payment_reasons' => $paymentReasonRepository->findAll(),
        ]); 
    }

    #[Route('/new', name: 'app_payment_reason_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $paymentReason = new PaymentReason();
        $form = $this->createForm(PaymentReasonForm::class, $paymentReason);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($paymentReason);
            $entityManager->flush();

            return $this->redirectToRoute('app_payment_reason_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('payment_reason/new.html.twig', [
            'payment_reason' => $paymentReason,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_payment_reason_show', methods: ['GET'])]
    public function show(PaymentReason $paymentReason): Response
    {
        return $this->render('payment_reason/show.html.twig', [
            'payment_reason' => $paymentReason,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_payment_reason_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, PaymentReason $paymentReason, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(PaymentReasonForm::class, $paymentReason);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_payment_reason_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('payment_reason/edit.html.twig', [
            'payment_reason' => $paymentReason,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_payment_reason_delete', methods: ['POST'])]
    public function delete(Request $request, PaymentReason $paymentReason, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$paymentReason->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($paymentReason);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_payment_reason_index', [], Response::HTTP_SEE_OTHER);
    }
}
