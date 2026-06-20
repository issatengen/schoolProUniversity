<?php

namespace App\Controller;

use App\Service\CurrentUserService;
use App\Entity\StudentAttendance;
use App\Entity\Classe;
use App\Entity\SchoolYear;
use App\Entity\School;
use App\Entity\Subject;
use App\Entity\Student;
use App\Entity\Speciality;
use App\Repository\SpecialityRepository;
use App\Entity\Registration;
use App\Repository\UserRepository;
use App\Form\StudentAttendanceForm;
use App\Repository\StudentAttendanceRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/studentattendance')]
final class StudentAttendanceController extends AbstractController
{
    #[Route(name: 'app_student_attendance_index', methods: ['GET'])]
    public function index(
        Request $request, 
        StudentAttendanceRepository $studentAttendanceRepository, 
        EntityManagerInterface $entityManager, 
        SpecialityRepository $specialityRepository,
        UserRepository $userRepository
        ): Response
    {
        if ($this->getUser() == null) {
            return $this->redirectToRoute('app_login');
        }

        $session = $request->getSession();
        $schoolYearId = $session->get('school_year_id');
        $schoolId = $session->get('current_school_id');
        
        $currentSchoolYear = null;
        $currentSchool = null;
        
        if ($schoolYearId && $schoolId) {
            $currentSchoolYear = $entityManager->getRepository(SchoolYear::class)->find($schoolYearId);
            $currentSchool = $entityManager->getRepository(School::class)->find($schoolId);
        }
        
        $userId = $this->getUser()->getId();
        $roles = $userRepository->getRolesForSchool($userId, $schoolId);

        if (empty($roles)) {
            $this->addFlash('error', 'Vous n\'avez aucun rôle dans cette école.');
            return $this->redirectToRoute('app_dashboard');
        }
        
        $allowed = ['ADMIN', 'SUPERADMIN', 'ROLE_ADMIN', 'ROLE_SUPERADMIN','PROMO','ROLE_PROMO','CORDO'];
        $hasAccess = (bool) array_intersect($roles, $allowed);

        if (!$hasAccess) {
            $this->addFlash('error', 'Accès non autorisé.');
            return $this->redirectToRoute('app_dashboard');
        }
        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');
        $speciality = $request->get('speciality');
        $matricule = $request->get('matricule');

        $studentWithMatricule = null;
        if($matricule){
            $studentWithMatricule = $entityManager->getRepository(Student::class)->findOneBy(['matricule' => $matricule]);
        }
        $student = null;
        $studentId = null;
        if($studentWithMatricule){
            $matricule = $studentWithMatricule->getMatricule();
            $studentId = $studentWithMatricule->getId();
            $student = $entityManager->getRepository(Student::class)->find($studentId);
        }else{
            $matricule = null;
        }


        $selected = null;
        if($speciality){
            $selected = $entityManager->getRepository(Speciality::class)->find($speciality);
        }


        if($startDate > $endDate){
            $this->addFlash('error','Invalid date');
            return $this->redirectToRoute('app_student_attendance_index', [], Response::HTTP_SEE_OTHER);
        }

        // Récupérer les stats via DQL
        if($startDate && $endDate && $matricule  ){
            $query = $entityManager->createQuery('
                SELECT 
                    s.id as studentId,
                    s.matricule as matricule,
                    CONCAT(s.studentName, \' \', s.studentLastName) as studentName,
                    c.classCode as className,
                    CONCAT(sp.specialityCode,\' \',sp.specialityLabel) as specialityName,
                    SUM(CASE WHEN sa.status = 1 THEN 1 ELSE 0 END) as presentCount,
                    SUM(CASE WHEN sa.status = 0 THEN 1 ELSE 0 END) as absentCount,
                    COUNT(sa.id) as totalCount,
                    sa.date as dateRecorded,
                    sa.time as timeRecorded,
                    sb.subjectLabel as subject,
                    CONCAT(u.userName, \' \', u.userLastName) as recordedBy
                FROM App\Entity\StudentAttendance sa
                JOIN sa.registration r
                JOIN sa.subject sb
                JOIN sa.user u
                JOIN r.student s
                LEFT JOIN s.classe c
                JOIN c.school sc
                JOIN r.schoolYear sy
                LEFT JOIN s.speciality sp
                WHERE sc.id = :schoolId
                AND sy.id = :schoolYearId
                AND sa.date BETWEEN :start AND :end
                AND s.matricule LIKE :matricule
                GROUP BY s.id, c.id, sp.id
                ORDER BY s.studentLastName, s.studentName
            ');
            $query->setParameter('schoolId', $schoolId);
            $query->setParameter('schoolYearId', $schoolYearId);
            $query->setParameter('start', new \DateTime($startDate));
            $query->setParameter('end', new \DateTime($endDate));
            $query->setParameter('matricule', '%' . $matricule . '%');
           
        }elseif($startDate && $endDate && $speciality){
            $query = $entityManager->createQuery('
                SELECT 
                    s.id as studentId,
                    s.matricule as matricule,
                    CONCAT(s.studentName, \' \', s.studentLastName) as studentName,
                    c.classCode as className,
                    CONCAT(sp.specialityCode,\' \',sp.specialityLabel) as specialityName,
                    SUM(CASE WHEN sa.status = 1 THEN 1 ELSE 0 END) as presentCount,
                    SUM(CASE WHEN sa.status = 0 THEN 1 ELSE 0 END) as absentCount,
                    COUNT(sa.id) as totalCount,
                    sa.date as dateRecorded,
                    sa.time as timeRecorded,
                    sb.subjectLabel as subject,
                    CONCAT(u.userName, \' \', u.userLastName) as recordedBy
                FROM App\Entity\StudentAttendance sa
                JOIN sa.registration r
                JOIN sa.subject sb
                JOIN sa.user u
                JOIN r.student s
                LEFT JOIN s.classe c
                JOIN c.school sc
                JOIN r.schoolYear sy
                LEFT JOIN s.speciality sp
                WHERE sc.id = :schoolId
                AND sy.id = :schoolYearId
                AND sa.date BETWEEN :start AND :end
                AND sp.id = :speciality
                GROUP BY s.id, c.id, sp.id
                ORDER BY s.studentLastName, s.studentName
            '); 
            // ✅ Correction ici : utiliser setParameter() ou un tableau
            $query->setParameter('schoolId', $schoolId);
            $query->setParameter('schoolYearId', $schoolYearId);
            $query->setParameter('start', new \DateTime($startDate));
            $query->setParameter('end', new \DateTime($endDate));
            $query->setParameter('speciality', $speciality);
        }else{
            $query = $entityManager->createQuery('
                SELECT 
                    s.id as studentId,
                    s.matricule as matricule,
                    CONCAT(s.studentName, \' \', s.studentLastName) as studentName,
                    c.classCode as className,
                    sp.specialityLabel as specialityName,
                    SUM(CASE WHEN sa.status = 1 THEN 1 ELSE 0 END) as presentCount,
                    SUM(CASE WHEN sa.status = 0 THEN 1 ELSE 0 END) as absentCount,
                    COUNT(sa.id) as totalCount,
                    sa.date as dateRecorded,
                    sa.time as timeRecorded,
                    sb.subjectLabel as subject,
                    CONCAT(u.userName, \' \', u.userLastName) as recordedBy
                FROM App\Entity\StudentAttendance sa
                JOIN sa.registration r
                JOIN sa.subject sb
                JOIN sa.user u
                JOIN r.student s
                LEFT JOIN s.classe c
                JOIN c.school sc
                JOIN r.schoolYear sy
                LEFT JOIN s.speciality sp
                WHERE sc.id = :schoolId
                AND sy.id = :schoolYearId
                GROUP BY s.id, c.id, sp.id
                ORDER BY s.studentLastName, s.studentName
            ');
            // ✅ Correction ici : utiliser setParameter() ou un tableau
            $query->setParameter('schoolId', $schoolId);
            $query->setParameter('schoolYearId', $schoolYearId);
        }
        

        $studentStats = $query->getResult();

        $specialities = $specialityRepository->getSpecialitiesForSchoolAndYear($schoolId, $schoolYearId);


        return $this->render('student_attendance/index.html.twig', [
            'specialities' => $specialities,
            'student_stats' => $studentStats,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'selected_speciality' => $speciality,
            'selected' => $selected,
            'currentSchoolYearLabel' => $currentSchoolYear,
            'current_school' => $currentSchool,
            'student' => $student,
        ]);
    }

    #[Route('/myattendances/{id}', name: 'app_student_attendances_show', methods: ['GET'])]
    public function myAttendances(Student $student, EntityManagerInterface $entityManager): Response
    {
        // Méthode 1: Via QueryBuilder
        $studentAttendances = $entityManager->getRepository(StudentAttendance::class)
            ->createQueryBuilder('sa')
            ->join('sa.registration', 'r')
            ->join('r.student', 's')
            ->where('s.id = :studentId')
            ->setParameter('studentId', $student->getId())
            ->orderBy('sa.date', 'DESC')
            ->addOrderBy('sa.time', 'DESC')
            ->getQuery()
            ->getResult();

        return $this->render('student_attendance/my_attendances.html.twig', [
            'student' => $student,
            'student_attendances' => $studentAttendances,
        ]);
    }

    #[Route('/filtered', name: 'app_student_attendance_export', methods: ['POST'])]
    public function exportFiltered(Request $request, StudentAttendanceRepository $studentAttendanceRepository, EntityManagerInterface $entityManager): Response
    {
        $classes = $entityManager->getRepository(Classe::class)->findAll();
        $classeId = $request->request->get('classe_id'); // POST -> request
        $dateStart = $request->request->get('date_start');
        $dateEnd = $request->request->get('date_end');

        // Récupérer les stats via DQL
        $query = $entityManager->createQuery('
            SELECT 
                s.id as studentId,
                CONCAT(s.studentName, \' \', s.studentLastName) as studentName,
                c.classCode as className,
                sp.specialityLabel as specialityName,
                SUM(CASE WHEN sa.status = 1 THEN 1 ELSE 0 END) as presentCount,
                SUM(CASE WHEN sa.status = 0 THEN 1 ELSE 0 END) as absentCount,
                COUNT(sa.id) as totalCount,
                sa.date as dateRecorded,
                sa.time as timeRecorded,
                sb.subjectLabel as subject,
                CONCAT(u.userName, \' \', u.userLastName) as recordedBy
            FROM App\Entity\StudentAttendance sa
            JOIN sa.registration r
            JOIN sa.subject sb
            JOIN sa.user u
            JOIN r.student s
            WHERE (:classeId IS NULL OR s.classe = :classeId)
              AND (:dateStart IS NULL OR sa.date >= :dateStart)
              AND (:dateEnd IS NULL OR sa.date <= :dateEnd)
            LEFT JOIN s.classe c
            LEFT JOIN s.speciality sp
            GROUP BY s.id, c.id, sp.id
            ORDER BY s.studentLastName, s.studentName
        ');

        $studentStats = $query->getResult();

        $studentAttendances = $queryBuilder->getQuery()->getResult();

        return $this->render('student_attendance/filtered.html.twig', [
            'classes' => $classes,
            'student_stats' => $studentStats, // Les stats déjà calculées
            'selected_date_start' => $dateStart,
            'selected_date_end' => $dateEnd,
        ]);
    }


    #[Route('/new/{specialityId}', name: 'app_student_attendance_new', methods: ['GET', 'POST'])]
    public function new(
        Request $request, 
        EntityManagerInterface $entityManager, 
        int $specialityId,
        CurrentUserService $currentUserService,
        ): Response
    {
        $currentUser = $this->getUser();
        $roles = [];
        if (method_exists($currentUser, 'getRoles')) {
            $roles = $currentUser->getRoles();
        }

        $allowed = ['ADMIN', 'SUPERADMIN', 'ROLE_ADMIN', 'ROLE_SUPERADMIN'];
 
        $hasAccess = (bool)array_intersect($roles, $allowed);
 
        $currentUser = $this->getUser();
        $roles = [];
        if (method_exists($currentUser, 'getRoles')) {
            $roles = $currentUser->getRoles();
        }
        $hasAccess = (bool) array_intersect($roles, $allowed);
 
        $studentAttendance = new StudentAttendance();
        $form = $this->createForm(StudentAttendanceForm::class, $studentAttendance, [
            'user' => $this->getUser(),
        ]);
        $form->handleRequest($request);

        // Récupérer la specialite 
        $speciality = $entityManager->getRepository(Speciality::class)->find($specialityId);
        if (!$speciality) {
            throw $this->createNotFoundException('Speciality not found');
        }

        $present = $request->get('present', []);

        // Récupérer les étudiants de cette specialite via les inscriptions
        $studentsOfClasse = [];
        $registrations = $entityManager->getRepository(Registration::class)->createQueryBuilder('r')
            ->join('r.student', 's')
            ->join('s.speciality', 'sp')
            ->join('sp.level', 'l')
            ->orderBy('l.code', 'ASC')
            ->addOrderBy('s.studentName', 'ASC')
            ->where('s.speciality = :speciality')
            ->setParameter('speciality', $speciality)
            ->getQuery()
            ->getResult();

        if ($form->isSubmitted() && $form->isValid()) {
            $subject = $form->get('subject')->getData();
            foreach ($registrations as $registration) {
                if (in_array($registration->getId(), $present)) {
                    $status = 1; // Présent
                } else {
                    $status = 0; // Absent
                }
                // Créer une entrée StudentAttendance pour chaque étudiant
                $studentAttendance = new StudentAttendance();
                $studentAttendance->setDate(new \DateTime());
                $studentAttendance->setTime(new \DateTime());
                $studentAttendance->addRegistration($registration);
                $studentAttendance->setUser($this->getUser());
                $studentAttendance->setStatus($status);
                $studentAttendance->setSubject($subject);
                $entityManager->persist($studentAttendance);
            }
            $entityManager->flush();

            if ($hasAccess) {
                $this->addFlash('success', 'Les présences des étudiants ont été enregistrées avec succès.');
                return $this->redirectToRoute('app_student_attendance_index', [], Response::HTTP_SEE_OTHER);
            } else {
                $this->addFlash('success', 'Your attendance has been recorded successfully.');
                return $this->redirectToRoute('app_dashboard', [], Response::HTTP_SEE_OTHER);
            }
        }
        $context = $currentUserService->getContext();
        $currentSchool = $context['school'];
        $user = $this->getUser();

        return $this->render('student_attendance/new.html.twig', [
            'student_attendance' => $studentAttendance,
            'form' => $form->createView(),
            'registrations' => $registrations,
            'speciality' => $speciality,
        ]);
    }

    #[Route('/{id}', name: 'app_student_attendance_show', methods: ['GET'])]
    public function show(StudentAttendance $studentAttendance): Response
    {
        return $this->render('student_attendance/show.html.twig', [
            'student_attendance' => $studentAttendance,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_student_attendance_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, StudentAttendance $studentAttendance, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(StudentAttendanceForm::class, $studentAttendance);
        $form->handleRequest($request);
        $present = $request->get('present');
        if (!empty($present)) {
            $studentAttendance->setStatus(1); // Présent
        } else {
            $studentAttendance->setStatus(0); // Absent
        }


        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();
            $this->addFlash('success', 'The student attendance has been updated successfully.');
            return $this->redirectToRoute('app_student_attendance_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('student_attendance/edit.html.twig', [
            'student_attendance' => $studentAttendance,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_student_attendance_delete', methods: ['POST'])]
    public function delete(Request $request, StudentAttendance $studentAttendance, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete' . $studentAttendance->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($studentAttendance);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_student_attendance_index', [], Response::HTTP_SEE_OTHER);
    }
}
