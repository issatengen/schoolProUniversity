<?php

namespace App\Controller;

use App\Entity\Sequence;
use App\Form\SequenceForm;
use App\Repository\SequenceRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/sequence')]
final class SequenceController extends AbstractController
{
    #[Route(name: 'app_sequence_index', methods: ['GET'])]
    public function index(SequenceRepository $sequenceRepository): Response
    {
        if ($this->getUser() == null) {
            return $this->redirectToRoute('app_login');
        }
        return $this->render('sequence/index.html.twig', [
            'sequences' => $sequenceRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_sequence_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        if ($this->getUser() == null) {
            return $this->redirectToRoute('app_login');
        }
        $sequence = new Sequence();
        $form = $this->createForm(SequenceForm::class, $sequence);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($sequence);
            if ($entityManager->flush() === null) {
                $this->addFlash('success', 'The sequence has been created successfully.');
            } else {
                $this->addFlash('error', 'There was an error creating the sequence. Please try again.');
            }

            return $this->redirectToRoute('app_sequence_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('sequence/new.html.twig', [
            'sequence' => $sequence,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_sequence_show', methods: ['GET'])]
    public function show(Sequence $sequence): Response
    {
        if ($this->getUser() == null) {
            return $this->redirectToRoute('app_login');
        }
        return $this->render('sequence/show.html.twig', [
            'sequence' => $sequence,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_sequence_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Sequence $sequence, EntityManagerInterface $entityManager): Response
    {
        if ($this->getUser() == null) {
            return $this->redirectToRoute('app_login');
        }
        $form = $this->createForm(SequenceForm::class, $sequence);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();
            if ($entityManager->flush() === null) {
                $this->addFlash('success', 'The sequence has been updated successfully.');
            } else {
                $this->addFlash('error', 'There was an error updating the sequence. Please try again.');
            }

            return $this->redirectToRoute('app_sequence_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('sequence/edit.html.twig', [
            'sequence' => $sequence,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_sequence_delete', methods: ['POST'])]
    public function delete(Request $request, Sequence $sequence, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete' . $sequence->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($sequence);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_sequence_index', [], Response::HTTP_SEE_OTHER);
    }
}
