<?php

namespace App\Controller;

use App\Entity\Level;
use App\Form\LevelForm;
use App\Entity\School;
use App\Entity\SchoolYear;
use App\Repository\LevelRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/level')]
final class LevelController extends AbstractController
{
    #[Route(name: 'app_level_index', methods: ['GET'])]
    public function index(Request $request, LevelRepository $levelRepository, EntityManagerInterface $entityManager): Response
    {
        if ($request) {
            $session = $request->getSession();
            $schoolId = $session->get('current_school_id');
            $currentSchool = $entityManager->getRepository(School::class)->find($schoolId);
            $currentSchoolYearLabel = $session->get('school_year_label', 'N/A');
            $schoolYearId = $session->get('school_year_id');
            if ($schoolYearId) {
                $currentSchoolYear = $entityManager->getRepository(SchoolYear::class)->find($schoolYearId);
            }
        }
        $session = $request->getSession();
        $schoolId = $session->get('current_school_id'); // ✅ Point-virgule ajouté

        // Filtrer les niveaux qui appartiennent aux classes de cette école
        $qb = $levelRepository->createQueryBuilder('l'); // ✅ Ajouter l'alias 'l'
        
        if ($schoolId) {
            $qb->join('l.specialities', 's')
            ->join('s.class', 'c')
            ->join('c.school', 'sch')
            ->where('sch.id = :schoolId')
            ->setParameter('schoolId', $schoolId)
            ->distinct();
        }
        
        $levels = $qb->orderBy('l.code', 'ASC')
            ->getQuery()
            ->getResult();

        return $this->render('level/index.html.twig', [
            'levels' => $levels,
            'current_school' => $currentSchool,
            'currentSchoolYearLabel' => $currentSchoolYearLabel ?? 'N/A',
        ]);
    }

    #[Route('/new', name: 'app_level_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        if ($request) {
            $session = $request->getSession();
            $schoolId = $session->get('current_school_id');
            $currentSchool = $entityManager->getRepository(School::class)->find($schoolId);
            $currentSchoolYearLabel = $session->get('school_year_label', 'N/A');
            $schoolYearId = $session->get('school_year_id');
            if ($schoolYearId) {
                $currentSchoolYear = $entityManager->getRepository(SchoolYear::class)->find($schoolYearId);
            }
        }
        $level = new Level();
        $form = $this->createForm(LevelForm::class, $level);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($level);
            $entityManager->flush();

            return $this->redirectToRoute('app_level_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('level/new.html.twig', [
            'level' => $level,
            'form' => $form,
            'current_school' => $currentSchool,
            'currentSchoolYearLabel' => $currentSchoolYearLabel ?? 'N/A',
        ]);
    }

    #[Route('/{id}', name: 'app_level_show', methods: ['GET'])]
    public function show(Level $level): Response
    {
        return $this->render('level/show.html.twig', [
            'level' => $level,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_level_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Level $level, EntityManagerInterface $entityManager): Response
    {
        if ($request) {
            $session = $request->getSession();
            $schoolId = $session->get('current_school_id');
            $currentSchool = $entityManager->getRepository(School::class)->find($schoolId);
            $currentSchoolYearLabel = $session->get('school_year_label', 'N/A');
            $schoolYearId = $session->get('school_year_id');
            if ($schoolYearId) {
                $currentSchoolYear = $entityManager->getRepository(SchoolYear::class)->find($schoolYearId);
            }
        }
        $form = $this->createForm(LevelForm::class, $level);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_level_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('level/edit.html.twig', [
            'level' => $level,
            'form' => $form,
             'current_school' => $currentSchool,
            'currentSchoolYearLabel' => $currentSchoolYearLabel ?? 'N/A',
        ]);
    }

    #[Route('/{id}', name: 'app_level_delete', methods: ['POST'])]
    public function delete(Request $request, Level $level, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete' . $level->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($level);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_level_index', [], Response::HTTP_SEE_OTHER);
    }
}
