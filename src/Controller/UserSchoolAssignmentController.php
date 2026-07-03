<?php

namespace App\Controller;

use App\Entity\User;
use App\Entity\SchoolYear;
use App\Entity\School;
use App\Entity\UserSchoolAssignment;
use App\Form\UserSchoolAssignmentForm;
use App\Repository\UserSchoolAssignmentRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/userschoolassignment')]
final class UserSchoolAssignmentController extends AbstractController
{ 
    #[Route(name: 'app_user_school_assignment_index', methods: ['GET'])]
    public function index(Request $request, EntityManagerInterface $entityManager, UserSchoolAssignmentRepository $userSchoolAssignmentRepository): Response
    {
        $session = $request->getSession();
        $schoolYearId = $session->get('school_year_id');
        $schoolId = $session->get('current_school_id');
        
        if ($schoolYearId && $schoolId) {
            $currentSchoolYear = $entityManager->getRepository(SchoolYear::class)->find($schoolYearId);
            $currentSchool = $entityManager->getRepository(School::class)->find($schoolId);
        }
        return $this->render('user_school_assignment/index.html.twig', [
            'user_school_assignments' => $userSchoolAssignmentRepository->findBySchool($currentSchool),
        ]);
    }

    #[Route('/new', name: 'app_user_school_assignment_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $userSchoolAssignment = new UserSchoolAssignment();
        $form = $this->createForm(UserSchoolAssignmentForm::class, $userSchoolAssignment);
        $form->handleRequest($request);

        // get the user ID from URL
        $userID = $request->get('id'); 
        $user = $entityManager->getRepository(User::class)->find($userID);
        $userSchoolAssignment->setUser($user);



        // last instance id
        $lastId = $entityManager->getRepository(UserSchoolAssignment::class)->findOneBy([], ['id' => 'DESC']);
        if ($lastId) {
            $userSchoolAssignment->setCode('USR'.$lastId->getId() + 1);
        } else {
            $userSchoolAssignment->setId('USR1');
        }

        // set date and status
        $userSchoolAssignment->setAssignedDate(new \DateTime(date('Y-m-d H:i:s')));
        $userSchoolAssignment->setStatus('A');


        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($userSchoolAssignment);
            $entityManager->flush();

            return $this->redirectToRoute('app_user_school_assignment_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('user_school_assignment/new.html.twig', [
            'user_school_assignment' => $userSchoolAssignment,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_user_school_assignment_show', methods: ['GET'])]
    public function show(UserSchoolAssignment $userSchoolAssignment): Response
    {
        return $this->render('user_school_assignment/show.html.twig', [
            'user_school_assignment' => $userSchoolAssignment,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_user_school_assignment_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, UserSchoolAssignment $userSchoolAssignment, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(UserSchoolAssignmentForm::class, $userSchoolAssignment);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_user_school_assignment_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('user_school_assignment/edit.html.twig', [
            'user_school_assignment' => $userSchoolAssignment,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_user_school_assignment_delete', methods: ['POST'])]
    public function delete(Request $request, UserSchoolAssignment $userSchoolAssignment, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$userSchoolAssignment->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($userSchoolAssignment);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_user_school_assignment_index', [], Response::HTTP_SEE_OTHER);
    }
}
