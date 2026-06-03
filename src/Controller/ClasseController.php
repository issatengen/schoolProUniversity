<?php

namespace App\Controller;

use App\Entity\Classe;
use App\Entity\Speciality;
use App\Entity\Term;
use App\Entity\SchoolYear;
use App\Form\ClasseForm;
use App\Repository\ClasseRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/classe')]
class ClasseController extends AbstractController
{

    #[Route(name: 'app_classe_index', methods: ['GET'])]
    public function index(ClasseRepository $classeRepository, EntityManagerInterface $entityManager, Request $request): Response
    {
        if ($this->getUser() == null) {
            return $this->redirectToRoute('app_login');
        }

        $session = $request->getSession();
        $schoolYearId = $session->get('school_year_id');
        $currentSchoolYear = null;
        if ($schoolYearId) {
            $currentSchoolYear = $entityManager->getRepository(SchoolYear::class)->find($schoolYearId);
        }

        if ($currentSchoolYear) {
            $classes = $entityManager->getRepository(Classe::class)->findBy(['shoolYear' => $currentSchoolYear]);
            $classeCount = count($classes);
        } else {
            $classes = $classeRepository->findAll();
            $classeCount = $classeRepository->count();
        }

        return $this->render('classe/index.html.twig', [
            'classes' => $classes,
            'classeCount' => $classeCount,
        ]);
    }

    #[Route('/new', name: 'app_classe_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $classe = new Classe();
        $form = $this->createForm(ClasseForm::class, $classe);
        $form->handleRequest($request);

        $session = $request->getSession();
        $schoolYearId = $session->get('school_year_id');
        $currentSchoolYear = null;
        if ($schoolYearId) {
            $currentSchoolYear = $entityManager->getRepository(SchoolYear::class)->find($schoolYearId);
        }
        if ($currentSchoolYear) {
            $classe->setShoolYear($currentSchoolYear);
        } else {
            // Fallback to last school year if none in session
            $lastSchoolYear = $entityManager->getRepository(SchoolYear::class)->findOneBy([], ['id' => 'DESC']);
            if ($lastSchoolYear) {
                $classe->setShoolYear($lastSchoolYear);
            }
        }

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($classe);
            $entityManager->flush();
            if ($entityManager->flush() === null) {
                $this->addFlash('success', 'The class has been created successfully.');
            } else {
                $this->addFlash('error', 'There was an error creating the class. Please try again.');
            }

            return $this->redirectToRoute('app_classe_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('classe/new.html.twig', [
            'classe' => $classe,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_classe_show', methods: ['GET'])]
    public function show($id, Classe $classe, EntityManagerInterface $entityManager): Response
    {
        $classId = $entityManager->getRepository(Classe::class)->find($id);
        if (!$classId) {
            $this->addFlash('error', 'The class you are trying to access does not exist.');
            return $this->redirectToRoute('app_classe_index', [], Response::HTTP_SEE_OTHER);
        }
        $specialities = $entityManager->getRepository(Classe::class)->find($id)->getSpecialities();
        if (count($specialities) === 0) {
            $this->addFlash('info', 'No students are enrolled in this class yet.');
        }

        // Get all available terms for the dropdown
        $terms = $entityManager->getRepository(Term::class)->findAll();

        return $this->render('classe/show.html.twig', [
            'classe' => $classe,
            'specialities' => $specialities,
            'terms' => $terms,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_classe_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Classe $classe, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(ClasseForm::class, $classe);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();
            if ($entityManager->flush() === null) {
                $this->addFlash('success', 'The class has been updated successfully.');
            } else {
                $this->addFlash('error', 'There was an error updating the class. Please try again.');
            }

            return $this->redirectToRoute('app_classe_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('classe/edit.html.twig', [
            'classe' => $classe,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_classe_delete', methods: ['POST'])]
    public function delete(Request $request, Classe $classe, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete' . $classe->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($classe);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_classe_index', [], Response::HTTP_SEE_OTHER);
    }
}
