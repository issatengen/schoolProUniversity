<?php

namespace App\Controller;

use App\Entity\SchoolYear;
use App\Form\SchoolYearForm;
use App\Entity\Classe;
use App\Entity\ClasseSubject;
use App\Repository\SchoolYearRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route; 
use App\Service\CurrentUserService;

#[Route('/school/year')]
final class SchoolYearController extends AbstractController
{

    #[Route(name: 'app_school_year_index', methods: ['GET'])]
    public function index(
        SchoolYearRepository $schoolYearRepository,
        Request $request, 
        EntityManagerInterface $entityManager, 
        CurrentUserService $currentUserService
        ): Response
    {
        if ($this->getUser() == null) {
            return $this->redirectToRoute('app_login');
        }
        if (!$currentUserService->hasAdminAccess()) {
            $this->addFlash('error', 'Accès non autorisé.');
            return $this->redirectToRoute('app_dashboard');
        }

        // 2. Récupérer le contexte
        $context = $currentUserService->getContext();
        $currentSchool = $context['school'];
        $currentSchoolYear = $context['schoolYear'];

        return $this->render('school_year/index.html.twig', [
            'school_years' => $schoolYearRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_school_year_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        if ($this->getUser() == null) {
            return $this->redirectToRoute('app_login');
        }
        $schoolYear = new SchoolYear();
        $form = $this->createForm(SchoolYearForm::class, $schoolYear);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $schoolYear->setCurentYear(new \DateTime());
            $lastSchoolYear = $entityManager->getRepository(SchoolYear::class)->findOneBy([], ['id' => 'DESC']);
            if ($lastSchoolYear) {
                // Récupérer les classes de l'année dernière
                $classesToCopy = $lastSchoolYear->getClasses(); // Plus simple si la relation est bien définie
                
                foreach ($classesToCopy as $oldClasse) {
                    $newClasse = clone $oldClasse; // On crée une copie
                    
                    // On lie la copie à la NOUVELLE année
                    $newClasse->setShoolYear($schoolYear); 
                    
                    // Lier les matières et spécialités à la nouvelle classe
                    foreach ($oldClasse->getSubjects() as $subject) {
                        $newClasse->addSubject($subject);
                    }
                    foreach ($oldClasse->getSpecialities() as $speciality) {
                        $newClasse->addSpeciality($speciality);
                    }
                    
                    $entityManager->persist($newClasse);
                }

            }
            $entityManager->persist($schoolYear);
            if ($entityManager->flush() === null) {
                $this->addFlash('success', 'The school year has been created successfully.');
            } else {
                $this->addFlash('error', 'There was an error creating the school year. Please try again.');
            }

            return $this->redirectToRoute('app_school_year_index', [], Response::HTTP_SEE_OTHER);
        }
        return $this->render('school_year/new.html.twig', [
            'school_year' => $schoolYear,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_school_year_show', methods: ['GET'])]
    public function show(SchoolYear $schoolYear): Response
    {
        if ($this->getUser() == null) {
            return $this->redirectToRoute('app_login');
        }
        return $this->render('school_year/show.html.twig', [
            'school_year' => $schoolYear,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_school_year_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, SchoolYear $schoolYear, EntityManagerInterface $entityManager): Response
    {
        if ($this->getUser() == null) {
            return $this->redirectToRoute('app_login');
        }
        $form = $this->createForm(SchoolYearForm::class, $schoolYear);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            if ($entityManager->flush() === null) {
                $this->addFlash('success', 'The school year has been updated successfully.');
            } else {
                $this->addFlash('error', 'There was an error updating the school year. Please try again.');
            }

            return $this->redirectToRoute('app_school_year_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('school_year/edit.html.twig', [
            'school_year' => $schoolYear,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_school_year_delete', methods: ['POST'])]
    public function delete(Request $request, SchoolYear $schoolYear, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete' . $schoolYear->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($schoolYear);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_school_year_index', [], Response::HTTP_SEE_OTHER);
    }
}
