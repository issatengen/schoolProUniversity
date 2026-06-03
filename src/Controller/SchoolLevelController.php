<?php

namespace App\Controller;

use App\Entity\SchoolLevel;
use App\Form\SchoolLevelForm;
use App\Repository\SchoolLevelRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/school/level')]
final class SchoolLevelController extends AbstractController
{
    #[Route(name: 'app_school_level_index', methods: ['GET'])]
    public function index(SchoolLevelRepository $schoolLevelRepository): Response
    {
        return $this->render('school_level/index.html.twig', [
            'school_levels' => $schoolLevelRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_school_level_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $schoolLevel = new SchoolLevel();
        $form = $this->createForm(SchoolLevelForm::class, $schoolLevel);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($schoolLevel);
            $entityManager->flush();

            return $this->redirectToRoute('app_school_level_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('school_level/new.html.twig', [
            'school_level' => $schoolLevel,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_school_level_show', methods: ['GET'])]
    public function show(SchoolLevel $schoolLevel): Response
    {
        return $this->render('school_level/show.html.twig', [
            'school_level' => $schoolLevel,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_school_level_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, SchoolLevel $schoolLevel, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(SchoolLevelForm::class, $schoolLevel);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_school_level_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('school_level/edit.html.twig', [
            'school_level' => $schoolLevel,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_school_level_delete', methods: ['POST'])]
    public function delete(Request $request, SchoolLevel $schoolLevel, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$schoolLevel->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($schoolLevel);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_school_level_index', [], Response::HTTP_SEE_OTHER);
    }
}
