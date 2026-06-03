<?php

namespace App\Controller;

use App\Entity\SubjectGroup;
use App\Form\SubjectGroupForm;
use App\Repository\SubjectGroupRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/subject/group')]
final class SubjectGroupController extends AbstractController
{
    #[Route(name: 'app_subject_group_index', methods: ['GET'])]
    public function index(SubjectGroupRepository $subjectGroupRepository): Response
    {
        return $this->render('subject_group/index.html.twig', [
            'subject_groups' => $subjectGroupRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_subject_group_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $subjectGroup = new SubjectGroup();
        $form = $this->createForm(SubjectGroupForm::class, $subjectGroup);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($subjectGroup);
            $entityManager->flush();

            return $this->redirectToRoute('app_subject_group_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('subject_group/new.html.twig', [
            'subject_group' => $subjectGroup,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_subject_group_show', methods: ['GET'])]
    public function show(SubjectGroup $subjectGroup): Response
    {
        return $this->render('subject_group/show.html.twig', [
            'subject_group' => $subjectGroup,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_subject_group_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, SubjectGroup $subjectGroup, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(SubjectGroupForm::class, $subjectGroup);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_subject_group_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('subject_group/edit.html.twig', [
            'subject_group' => $subjectGroup,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_subject_group_delete', methods: ['POST'])]
    public function delete(Request $request, SubjectGroup $subjectGroup, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete' . $subjectGroup->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($subjectGroup);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_subject_group_index', [], Response::HTTP_SEE_OTHER);
    }
}
