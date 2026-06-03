<?php

namespace App\Controller;

use App\Entity\AccessLevel;
use App\Form\AccessLevelForm;
use App\Repository\AccessLevelRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/access/level')]
final class AccessLevelController extends AbstractController
{
    #[Route(name: 'app_access_level_index', methods: ['GET'])]
    public function index(AccessLevelRepository $accessLevelRepository): Response
    {
        return $this->render('access_level/index.html.twig', [
            'access_levels' => $accessLevelRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_access_level_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $accessLevel = new AccessLevel();
        $form = $this->createForm(AccessLevelForm::class, $accessLevel);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($accessLevel);
            $entityManager->flush();

            return $this->redirectToRoute('app_access_level_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('access_level/new.html.twig', [
            'access_level' => $accessLevel,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_access_level_show', methods: ['GET'])]
    public function show(AccessLevel $accessLevel): Response
    {
        return $this->render('access_level/show.html.twig', [
            'access_level' => $accessLevel,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_access_level_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, AccessLevel $accessLevel, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(AccessLevelForm::class, $accessLevel);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_access_level_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('access_level/edit.html.twig', [
            'access_level' => $accessLevel,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_access_level_delete', methods: ['POST'])]
    public function delete(Request $request, AccessLevel $accessLevel, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$accessLevel->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($accessLevel);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_access_level_index', [], Response::HTTP_SEE_OTHER);
    }
}
