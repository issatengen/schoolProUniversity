<?php

namespace App\Controller;

use App\Entity\AccessLevel;
use App\Entity\Mark;
use App\Entity\Registration;
use App\Entity\Student;
use App\Entity\Sequence;
use App\Entity\Speciality;
use App\Entity\Subject;
use App\Form\MarkForm;
use App\Entity\Classe;
use App\Form\BulkMarksFormType;
use App\Repository\MarkRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Service\CurrentUserService;

#[Route('/mark')]
final class MarkController extends AbstractController
{

    #[Route(name: 'app_mark_index', methods: ['GET'])]
    public function index(
        MarkRepository $markRepository, 
        EntityManagerInterface $entityManager,
        Request $request, 
        CurrentUserService $currentUserService
        ): Response
    {
        if ($this->getUser() == null) {
            return $this->redirectToRoute('app_login');
        }

        if (!$currentUserService->hasAdminAccess() && !$currentUserService->hasDeanAccess()) {
            $this->addFlash('error', 'Accès non autorisé.');
            return $this->redirectToRoute('app_dashboard');
        }
        $context = $currentUserService->getContext();
        $schoolId = $context['school'];
        $schoolYearId = $context['schoolYear'];

        // Get all marks with their registrations
        $marks = $markRepository->createQueryBuilder('m')
            ->leftJoin('m.registration', 'r')
            ->leftJoin('r.student', 's')
            ->leftJoin('s.classe', 'c')
            ->join('r.schoolYear', 'sy')
            ->join('c.school', 'sc')
            ->where('sc.id = :schoolId')
            ->andWhere('sy.id = :schoolYearId')
            ->setParameter('schoolId', $schoolId)
            ->setParameter('schoolYearId', $schoolYearId)
            ->addSelect('r', 's', 'c')
            ->orderBy('m.date', 'DESC')
            ->getQuery()
            ->getResult();

        return $this->render('mark/index.html.twig', [
            'marks' => $marks,
            'classes' => $entityManager->getRepository(Classe::class)->findAll(),
        ]);
    }

    #[Route('/new/{student}', name: 'app_mark_new', methods: ['GET', 'POST'])]
    public function new(
        $student, 
        Request $request, 
        EntityManagerInterface $entityManager,
        CurrentUserService $currentUserService
        ): Response
    {
        $user = $this->getUser();
        if (!$user) {
            return $this->redirectToRoute('app_login');
        }
        if (!$currentUserService->hasAdminAccess() && !$currentUserService->hasDeanAccess() && !$currentUserService->hasTeacherAccess()) {
            $this->addFlash('error', 'Accès non autorisé.');
            return $this->redirectToRoute('app_dashboard');
        }
        $stud = $entityManager->getRepository(Student::class)->find($student);
        if (!$stud) {
            throw $this->createNotFoundException('No student found for id ' . $student);
        }

        // Check if student has an active registration
        $registration = null;
        foreach ($stud->getRegistrations() as $reg) {
            if ($reg->getStatus() === 'active') {
                if (!$registration || $reg->getDate() > $registration->getDate()) {
                    $registration = $reg;
                }
            }
        }

        if (!$registration && $stud->getRegistrations()->count() > 0) {
            $registration = $stud->getRegistrations()->first();
        }

        $hasActiveRegistration = $registration !== null;

        $mark = new Mark();
        $form = $this->createForm(MarkForm::class, $mark, [
            'user' => $this->getUser(),
            'show_all_subjects' => $this->isGranted('ROLE_ADMIN') || $this->isGranted('ROLE_SUPERADMIN'),
        ]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            if (!$hasActiveRegistration) {
                $this->addFlash('error', 'Cannot create mark: Student has no active registration.');
                return $this->redirectToRoute('app_mark_index', [], Response::HTTP_SEE_OTHER);
            }

            $mark->setDate(new \DateTime(date('Y-m-d H:i:s')));
            $mark->setRegistration($registration);
            $mark->setUser($this->getUser());

            $entityManager->persist($mark);
            try {
                $entityManager->flush();
                $this->addFlash('success', sprintf('The mark for the student %s has been created successfully.', $stud->getStudentName()));
            } catch (\Exception $e) {
                $this->addFlash('error', 'There was an error creating the mark. Please try again.' . $e->getMessage());
            }

            return $this->redirectToRoute('app_mark_index', [], Response::HTTP_SEE_OTHER);
        }

        $uniqueSubjects = ['MATH', 'FR', 'ANG', 'HIST/GEO', 'ECM', 'INFO', 'EPS', 'TM', 'SVT', 'ANG/GEO', 'HIST', 'ESP/ALL', 'PCT', 'PHY', 'CHI'];

        return $this->render('mark/new.html.twig', [
            'mark' => $mark,
            'form' => $form,
            'subjects' => $uniqueSubjects,
            'student' => $stud,
            'hasActiveRegistration' => $hasActiveRegistration,
        ]);
    }

    #[Route('/newMarks/{specialityId}', name: 'app_mark_classe_new', methods: ['GET', 'POST'])]
    public function newMarks(
        $specialityId, 
        Request $request, 
        EntityManagerInterface $entityManager,
        CurrentUserService $currentUserService
        ): Response
    {
        // ✅ Vérifier l'authentification
        $user = $this->getUser();
        if (!$user) {
            return $this->redirectToRoute('app_login');
        }
        if (!$currentUserService->hasAdminAccess() && !$currentUserService->hasDeanAccess() && !$currentUserService->hasTeacherAccess()) {
            $this->addFlash('error', 'Accès non autorisé.');
            return $this->redirectToRoute('app_dashboard');
        }

        $form = $this->createForm(BulkMarksFormType::class, null, [
            'user' => $this->getUser(),
            'show_all_subjects' => $this->isGranted('ROLE_ADMIN') || $this->isGranted('ROLE_SUPERADMIN'),
        ]);
        $form->handleRequest($request);

        // Récupérer la specialite
        $speciality = $entityManager->getRepository(Speciality::class)->find($specialityId);
        if (!$speciality) {
            throw $this->createNotFoundException('Speciality not found');
        }

        // Récupérer les étudiants avec leur dernière inscription active
        $studentsData = $entityManager->getRepository(Student::class)->createQueryBuilder('s')
            ->leftJoin('s.registrations', 'r')
            ->leftJoin('s.speciality', 'sp')
            ->leftJoin('sp.level', 'l')
            ->addSelect('r')
            ->addSelect('sp')
            ->where('s.speciality = :speciality')
            ->setParameter('speciality', $speciality)
            ->orderBy('l.code', 'ASC')
            ->addOrderBy('s.studentName', 'ASC')
            ->getQuery()
            ->getResult();

        // Préparer les données avec la dernière inscription active
        $preparedStudents = [];
        foreach ($studentsData as $student) {
            // Trouver la dernière inscription active
            $activeRegistration = null;
            foreach ($student->getRegistrations() as $registration) {
                if ($registration->getStatus() === 'active') {
                    if (!$activeRegistration || $registration->getDate() > $activeRegistration->getDate()) {
                        $activeRegistration = $registration;
                    }
                }
            }

            // Si pas d'inscription active, prendre la plus récente
            if (!$activeRegistration && $student->getRegistrations()->count() > 0) {
                $activeRegistration = $student->getRegistrations()->first();
            }

            $preparedStudents[] = [
                'student' => $student,
                'registration' => $activeRegistration
            ];
        }

        if ($form->isSubmitted() && $form->isValid()) {
            $postedMarks = $request->request->all()['marks'] ?? [];
            $postedComments = $request->request->all()['comments'] ?? [];

            $sequence = $form->get('sequence')->getData();
            $subject = $form->get('subject')->getData(); 
            $user = $this->getUser();
            $markDate = new \DateTime();

            $created = 0;
            $errors = [];

            foreach ($preparedStudents as $studentData) {
                $student = $studentData['student'];
                $registration = $studentData['registration'];

                $studentId = $student->getId();
                $value = $postedMarks[$studentId] ?? null;
                $comment = $postedComments[$studentId] ?? null;

                if ($value === null || $value === '') {
                    continue; // Pas de note pour cet étudiant
                }

                // Validation de la note
                $value = (float)$value;
                if ($value < 0 || $value > 70) {
                    $errors[] = sprintf('Mark for %s %s is out of range (0-70).',
                        $student->getStudentName(),
                        $student->getStudentLastName()
                    );
                    continue;
                }

                // Vérifier si l'étudiant a une inscription
                if (!$registration) {
                    $errors[] = sprintf('Student %s %s has no registration.',
                        $student->getStudentName(),
                        $student->getStudentLastName()
                    );
                    continue;
                }

                // Vérifier si une note existe déjà pour cette combinaison
                $existingMark = $entityManager->getRepository(Mark::class)->findOneBy([
                    'registration' => $registration,
                    'subject' => $subject,
                    'sequence' => $sequence
                ]);

                if ($existingMark) {
                    // Mettre à jour la note existante
                    $existingMark->setValue($value);
                    $existingMark->setComment($comment !== null ? trim((string) $comment) : null);
                    $existingMark->setDate($markDate);
                    $existingMark->setUser($user);
                    $created++;
                } else {
                    // Créer une nouvelle note
                    $mark = new Mark();
                    $mark->setValue($value);
                    $mark->setComment($comment !== null ? trim((string) $comment) : null);
                    $mark->setDate($markDate);
                    $mark->setSubject($subject);
                    $mark->setSequence($sequence);
                    $mark->setUser($user);
                    $mark->setRegistration($registration);

                    $entityManager->persist($mark);
                    $created++;
                }
            }

            try {
                if ($created > 0) {
                    $entityManager->flush();

                    // Afficher les éventuels avertissements
                    foreach (array_slice($errors, 0, 5) as $error) {
                        $this->addFlash('warning', $error);
                    }
                    if (count($errors) > 5) {
                        $this->addFlash('warning', '... and ' . (count($errors) - 5) . ' more warnings.');
                    }

                    $this->addFlash('success', sprintf(
                        '%d marks have been created/updated successfully for %s.',
                        $created,
                        $speciality->getSpecialityLabel()
                    ));
                    return $this->redirectToRoute('app_mark_index', [], Response::HTTP_SEE_OTHER);
                } else {
                    $this->addFlash('warning', 'No valid marks were provided.');
                    if (!empty($errors)) {
                        foreach (array_slice($errors, 0, 5) as $error) {
                            $this->addFlash('error', $error);
                        }
                    }
                }
            } catch (\Exception $e) {
                $this->addFlash('error', 'Error saving marks: ' . $e->getMessage());
            }
        }

        return $this->render('mark/newMarks.html.twig', [
            'form' => $form->createView(),
            'studentsData' => $preparedStudents,
            'speciality' => $speciality,
            'sequences' => $entityManager->getRepository(Sequence::class)->findAll(),
        ]);
    }

    #[Route('/{id}', name: 'app_mark_show', methods: ['GET'])]
    public function show(Mark $mark): Response
    {
        return $this->render('mark/show.html.twig', [
            'mark' => $mark,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_mark_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Mark $mark, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(MarkForm::class, $mark, [
            'user' => $this->getUser(),
            'show_all_subjects' => $this->isGranted('ROLE_ADMIN') || $this->isGranted('ROLE_SUPERADMIN'),
        ]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            try {
                $entityManager->flush();
                $this->addFlash('success', 'The mark has been updated successfully.');
            } catch (\Exception $e) {
                $this->addFlash('error', 'There was an error updating the mark. Please try again.');
            }
            return $this->redirectToRoute('app_mark_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('mark/edit.html.twig', [
            'mark' => $mark,
            'form' => $form,
            'hasActiveRegistration' => true, // Existing marks always have a registration
        ]);
    }

    #[Route('/check-existing-marks', name: 'app_mark_check_existing', methods: ['POST'])]
    public function checkExistingMarks(Request $request, EntityManagerInterface $entityManager): Response
    {
        $data = json_decode($request->getContent(), true);

        if (!$data || !isset($data['sequenceId']) || !isset($data['subjectId']) || !isset($data['specialityId'])) {
            return $this->json(['success' => false, 'message' => 'Données manquantes'], 400);
        }

        $sequenceId = $data['sequenceId'];
        $subjectId = $data['subjectId'];
        $specialityId = $data['specialityId'];

        try {
            // Récupérer la spécialité
            $speciality = $entityManager->getRepository(Speciality::class)->find($specialityId);
            if (!$speciality) {
                return $this->json(['success' => false, 'message' => 'Spécialité non trouvée'], 404);
            }

            // Récupérer la séquence et la matière
            $sequence = $entityManager->getRepository(Sequence::class)->find($sequenceId);
            $subject = $entityManager->getRepository(Subject::class)->find($subjectId);

            if (!$sequence || !$subject) {
                return $this->json(['success' => false, 'message' => 'Séquence ou matière non trouvée'], 404);
            }

            // Récupérer tous les étudiants de la spécialité
            $students = $entityManager->getRepository(Student::class)->findBy([
                'speciality' => $speciality
            ]);

            $existingMarks = [];
            $totalStudents = 0;
            $studentsWithMarks = 0;

            foreach ($students as $student) {
                // Trouver l'inscription active
                $registration = null;
                foreach ($student->getRegistrations() as $reg) {
                    if ($reg->getStatus() === 'active') {
                        $registration = $reg;
                        break;
                    }
                }

                if (!$registration && $student->getRegistrations()->count() > 0) {
                    $registration = $student->getRegistrations()->first();
                }

                if ($registration) {
                    $totalStudents++;

                    // Vérifier si une note existe
                    $mark = $entityManager->getRepository(Mark::class)->findOneBy([
                        'registration' => $registration,
                        'subject' => $subject,
                        'sequence' => $sequence
                    ]);

                    if ($mark) {
                        $studentsWithMarks++;
                        $existingMarks[] = [
                            'studentId' => $student->getId(),
                            'studentName' => $student->getStudentName() . ' ' . $student->getStudentLastName(),
                            'value' => $mark->getValue(),
                            'comment' => $mark->getComment(),
                            'date' => $mark->getDate() ? $mark->getDate()->format('Y-m-d H:i:s') : null
                        ];
                    }
                }
            }

            return $this->json([
                'success' => true,
                'hasExistingMarks' => count($existingMarks) > 0,
                'totalStudents' => $totalStudents,
                'studentsWithMarks' => $studentsWithMarks,
                'existingMarks' => $existingMarks
            ]);

        } catch (\Exception $e) {
            return $this->json([
                'success' => false,
                'message' => 'Erreur: ' . $e->getMessage()
            ], 500);
        }
    }

    #[Route('/auto-save', name: 'app_mark_auto_save', methods: ['POST'])]
    public function autoSave(Request $request, EntityManagerInterface $entityManager): Response
    {
        $data = json_decode($request->getContent(), true);

        if (!$data || !isset($data['studentId']) || !isset($data['value']) || !isset($data['sequenceId']) || !isset($data['subjectId'])) {
            return $this->json(['success' => false, 'message' => 'Données manquantes'], 400);
        }

        $studentId = $data['studentId'];
        $value = $data['value'];
        $comment = $data['comment'] ?? null;
        $sequenceId = $data['sequenceId'];
        $subjectId = $data['subjectId'];

        // Validation de la note
        if ($value < 0 || $value > 70) {
            return $this->json(['success' => false, 'message' => 'La note doit être entre 0 et 70'], 400);
        }

        try {
            // Récupérer l'étudiant
            $student = $entityManager->getRepository(Student::class)->find($studentId);
            if (!$student) {
                return $this->json(['success' => false, 'message' => 'Étudiant non trouvé'], 404);
            }

            // Trouver l'inscription active
            $registration = null;
            foreach ($student->getRegistrations() as $reg) {
                if ($reg->getStatus() === 'active') {
                    if (!$registration || $reg->getDate() > $registration->getDate()) {
                        $registration = $reg;
                    }
                }
            }

            if (!$registration && $student->getRegistrations()->count() > 0) {
                $registration = $student->getRegistrations()->first();
            }

            if (!$registration) {
                return $this->json(['success' => false, 'message' => 'Aucune inscription active trouvée pour cet étudiant'], 400);
            }

            // Récupérer la CC/SN et la matière
            $sequence = $entityManager->getRepository(Sequence::class)->find($sequenceId);
            $subject = $entityManager->getRepository(Subject::class)->find($subjectId);

            if (!$sequence || !$subject) {
                return $this->json(['success' => false, 'message' => 'CC/SN ou matière non trouvée'], 404);
            }

            // Vérifier si une note existe déjà
            $existingMark = $entityManager->getRepository(Mark::class)->findOneBy([
                'registration' => $registration,
                'subject' => $subject,
                'sequence' => $sequence
            ]);

            if ($existingMark) {
                // Mettre à jour la note existante
                $existingMark->setValue($value);
                $existingMark->setComment($comment);
                $existingMark->setDate(new \DateTime());
                $existingMark->setUser($this->getUser());
            } else {
                // Créer une nouvelle note
                $mark = new Mark();
                $mark->setValue($value);
                $mark->setComment($comment !== null ? trim((string) $comment) : null);
                $mark->setDate(new \DateTime());
                $mark->setSubject($subject);
                $mark->setSequence($sequence);
                $mark->setUser($this->getUser());
                $mark->setRegistration($registration);
                $entityManager->persist($mark);
            }

            $entityManager->flush();

            return $this->json(['success' => true, 'message' => 'Note sauvegardée avec succès']);

        } catch (\Exception $e) {
            return $this->json(['success' => false, 'message' => 'Erreur lors de la sauvegarde: ' . $e->getMessage()], 500);
        }
    }

    #[Route('/{id}', name: 'app_mark_delete', methods: ['POST'])]
    public function delete(Request $request, Mark $mark, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete' . $mark->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($mark);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_mark_index', [], Response::HTTP_SEE_OTHER);
    }
}
