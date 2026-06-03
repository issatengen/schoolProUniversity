<?php

namespace App\Controller;

use App\Entity\SpecialityClasse;
use App\Form\SpecialityClasseForm;
use App\Repository\SpecialityClasseRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/speciality/classe')]
final class SpecialityClasseController extends AbstractController
{
    #[Route(name: 'app_speciality_classe_index', methods: ['GET'])]
    public function index(SpecialityClasseRepository $specialityClasseRepository): Response
    {
        return $this->render('speciality_classe/index.html.twig', [
            'speciality_classes' => $specialityClasseRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_speciality_classe_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $specialityClasse = new SpecialityClasse();
        $form = $this->createForm(SpecialityClasseForm::class, $specialityClasse);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($specialityClasse);
            $entityManager->flush();

            return $this->redirectToRoute('app_speciality_classe_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('speciality_classe/new.html.twig', [
            'speciality_classe' => $specialityClasse,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_speciality_classe_show', methods: ['GET'])]
    public function show(SpecialityClasse $specialityClasse): Response
    {
        return $this->render('speciality_classe/show.html.twig', [
            'speciality_classe' => $specialityClasse,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_speciality_classe_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, SpecialityClasse $specialityClasse, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(SpecialityClasseForm::class, $specialityClasse);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_speciality_classe_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('speciality_classe/edit.html.twig', [
            'speciality_classe' => $specialityClasse,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_speciality_classe_delete', methods: ['POST'])]
    public function delete(Request $request, SpecialityClasse $specialityClasse, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$specialityClasse->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($specialityClasse);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_speciality_classe_index', [], Response::HTTP_SEE_OTHER);
    }
}
