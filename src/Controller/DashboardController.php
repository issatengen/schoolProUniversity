<?php

namespace App\Controller;

use App\Entity\Classe;
use App\Entity\School;
use App\Entity\Student;
use App\Entity\Subject;
use App\Entity\Mark;
use App\Entity\Sequence;
use App\Entity\Term;
use App\Entity\User;
use App\Entity\Speciality;
use App\Entity\SchoolYear;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

class DashboardController extends AbstractController
{
    #[Route('/pedagogy', name: 'app_dashboard')]
    #[Route('/dashboard/term/{termId}', name: 'app_dashboard_with_term', requirements: ['termId' => '\d+'])]
    public function index(
        EntityManagerInterface $entityManager, 
        Request $request, 
        ?int $termId = null,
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
        if ($schoolYearId) {
            $currentSchoolYear = $entityManager->getRepository(SchoolYear::class)->find($schoolYearId);
            $currentSchool = $entityManager->getRepository(School::class)->find($schoolId);
        }

        // Récupérer l'utilisateur connecté
        $user = $this->getUser();
        $userId = $this->getUser()->getId();

        $roles = $userRepository->getRolesForSchool($userId, $schoolId);

        if (empty($roles)) {
            $this->addFlash('error', 'Vous n\'avez aucun rôle dans cette école.');
            return $this->redirectToRoute('app_select_school');
        }

        // Accept both raw codes (e.g. 'ADMIN') or Symfony-style (e.g. 'ROLE_ADMIN')
        $allowed = ['DMIN', 'SUPERADMIN', 'ROLE_ADMIN', 'ROLE_SUPERADMIN','PROMO','ROLE_PROMO','CORDO'];
        $hasAccess = (bool) array_intersect($roles, $allowed);


        if ($hasAccess) {
            // Vue administrateur/directeur
            // Priorité : paramètre de route, puis paramètre GET
            $selectedTermId = $termId ?: ($request->query->get('term') ? (int)$request->query->get('term') : null);
            return $this->adminDashboard($entityManager, $selectedTermId, $request);
        } else {
            // Vue enseignant
            return $this->teacherDashboard($request, $entityManager);
        }
    }

    private function adminDashboard(EntityManagerInterface $entityManager, ?int $termId = null, Request $request = null): Response
    {
        // Get current school year from session
        $currentSchoolYearLabel = 'N/A';
        $currentSchoolYear = null;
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
        // 1. Statistiques principales
        if ($currentSchoolYear) {
            // Count students with registrations in current school year
            $qb = $entityManager->createQueryBuilder();
            $totalStudents = $qb->select('COUNT(DISTINCT s.id)')
                ->from(Student::class, 's')
                ->join('s.registrations', 'r')
                ->where('r.schoolYear = :schoolYear')
                ->setParameter('schoolYear', $currentSchoolYear)
                ->getQuery()->getSingleScalarResult();

            // Count classes in current school year
            $totalClasses = $entityManager->getRepository(Classe::class)->count(['shoolYear' => $currentSchoolYear]);

            // Count distinct subjects associated with classes in current school year
            $qb = $entityManager->createQueryBuilder();
            $totalSubjects = $qb->select('COUNT(DISTINCT sub.id)')
                ->from(Subject::class, 'sub')
                ->join('sub.classe', 'c')
                ->where('c.shoolYear = :schoolYear')
                ->setParameter('schoolYear', $currentSchoolYear)
                ->getQuery()->getSingleScalarResult();

            // Users are global, no filter
            $totalUsers = $entityManager->getRepository(User::class)->count([]);
        } else {
            $totalStudents = $entityManager->getRepository(Student::class)->count([]);
            $totalClasses = $entityManager->getRepository(Classe::class)->count([]);
            $totalSubjects = $entityManager->getRepository(Subject::class)->count([]);
            $totalUsers = $entityManager->getRepository(User::class)->count([]);
        }

        // Récupérer le Semestre sélectionné ou le premier par défaut
        $selectedTerm = null;
        if ($termId) {
            $selectedTerm = $entityManager->getRepository(Term::class)->find($termId);
        }

        // Récupérer tous les Semestres pour le menu déroulant
        $allTerms = $entityManager->getRepository(Term::class)->findBy([], ['id' => 'ASC']);
        if ($currentSchoolYear) {
            $allTerms = $entityManager->getRepository(Term::class)->findBy(['schoolYear' => $currentSchoolYear], ['id' => 'ASC']);
        }

        // Si aucun Semestre n'est sélectionné, prendre le premier
        if (!$selectedTerm && !empty($allTerms)) {
            $selectedTerm = $allTerms[0];
        }

        // Récupérer les CC/SNs du Semestre sélectionné
        $termSequences = [];
        if ($selectedTerm) {
            $termSequences = $entityManager->getRepository(Sequence::class)->findBy([
                'term' => $selectedTerm
            ], ['sequenceCode' => 'ASC']);
        }

        // 2. Récupérer toutes les classes pour les métriques
        $classes = $entityManager->getRepository(Classe::class)->findAll();
        if ($currentSchoolYear) {
            $classes = $entityManager->getRepository(Classe::class)->findBy(['shoolYear' => $currentSchoolYear]);
        }
        $classMetrics = [];
        $classLabels = [];
        $classAverages = [];
        $classPassRates = [];

        $overallTotalMarks = 0;
        $overallTotalCount = 0;
        $overallPassCount = 0;
        $overallFailCount = 0;
        $allStudentAverages = []; // Pour calculer la moyenne des moyennes individuelles

        foreach ($classes as $classe) {
            if ($currentSchoolYear) {
                // Get students registered in this class for the current school year
                $qb = $entityManager->createQueryBuilder();
                $students = $qb->select('s')
                    ->from(Student::class, 's')
                    ->join('s.registrations', 'r')
                    ->where('s.classe = :classe')
                    ->andWhere('r.schoolYear = :schoolYear')
                    ->setParameter('classe', $classe)
                    ->setParameter('schoolYear', $currentSchoolYear)
                    ->getQuery()->getResult();
            } else {
                $students = $entityManager->getRepository(Student::class)->findBy(['classe' => $classe]);
            }

            $classTotalMarks = 0;
            $classMarkCount = 0;
            $classPassCount = 0; // Nombre d'élèves qui réussissent (moyenne >= 10)
            $classFailCount = 0; // Nombre d'élèves qui échouent (moyenne < 10)

            foreach ($students as $student) {
                // Récupérer toutes les notes de l'étudiant via ses registrations
                $registrations = $student->getRegistrations();

                $studentTotalMarks = 0;
                $studentMarkCount = 0;

                foreach ($registrations as $registration) {
                    // Récupérer les notes pour chaque registration
                    $marksQuery = $entityManager->getRepository(Mark::class)->createQueryBuilder('m')
                        ->where('m.registration = :registration')
                        ->setParameter('registration', $registration);

                    // Filtrer par CC/SNs du Semestre si un Semestre est sélectionné ET qu'il a des CC/SNs
                    if (!empty($termSequences)) {
                        $marksQuery->andWhere('m.sequence IN (:sequences)')
                            ->setParameter('sequences', $termSequences);
                    }

                    $marks = $marksQuery->getQuery()->getResult();

                    foreach ($marks as $mark) {
                        $studentTotalMarks += $mark->getValue();
                        $studentMarkCount++;
                        $classTotalMarks += $mark->getValue();
                        $classMarkCount++;
                    }
                }

                // Calculer la moyenne générale de l'élève
                $studentAverage = $studentMarkCount > 0 ? $studentTotalMarks / $studentMarkCount : 0;

                // Ajouter la moyenne de cet élève pour le calcul global
                if ($studentMarkCount > 0) {
                    $allStudentAverages[] = $studentAverage;
                }

                // Compter l'élève comme réussi ou échoué basé sur sa moyenne générale
                if ($studentMarkCount > 0) {
                    if ($studentAverage >= 10) {
                        $classPassCount++;
                        $overallPassCount++;
                    } else {
                        $classFailCount++;
                        $overallFailCount++;
                    }
                }
            }

            $classAverage = $classMarkCount > 0 ? $classTotalMarks / $classMarkCount : 0;
            $passRate = count($students) > 0 ? ($classPassCount / count($students)) * 100 : 0;

            $classMetrics[] = [
                'class' => $classe,
                'average' => $classAverage,
                'passRate' => $passRate,
                'passCount' => $classPassCount,
                'failCount' => $classFailCount,
                'totalMarks' => $classMarkCount,
                'totalStudents' => count($students)
            ];

            $classLabels[] = $classe->getClassLabel() ?: $classe->getClassCode();
            $classAverages[] = round($classAverage, 2);
            $classPassRates[] = round($passRate, 2);

            $overallTotalMarks += $classTotalMarks;
            $overallTotalCount += $classMarkCount;
        }

        // 3. Calcul des moyennes globales
        // overallAverage = moyenne des moyennes individuelles des élèves
        $overallAverage = !empty($allStudentAverages) ? round(array_sum($allStudentAverages) / count($allStudentAverages), 2) : 0;
        $overallPassRate = $totalStudents > 0 ? round(($overallPassCount / $totalStudents) * 100, 2) : 0;

        // 4. Top 5 étudiants (toutes classes confondues)
        $qb = $entityManager->createQueryBuilder();
        $qb->select('s')
           ->from(Student::class, 's')
           ->join('s.registrations', 'r')
           ->where('r.schoolYear = :schoolYear')
           ->setParameter('schoolYear', $currentSchoolYear);

        $allStudents = $qb->getQuery()->getResult();
        $studentAverages = [];

        foreach ($allStudents as $student) {
            // Récupérer toutes les notes de l'étudiant via ses registrations
            $registrations = $student->getRegistrations()->toArray();

            if (!empty($registrations)) {
                $marksQuery = $entityManager->getRepository(Mark::class)->createQueryBuilder('m')
                    ->where('m.registration IN (:registrations)')
                    ->setParameter('registrations', $registrations);

                // Filtrer par CC/SNs du Semestre si un Semestre est sélectionné
                if (!empty($termSequences)) {
                    $marksQuery->andWhere('m.sequence IN (:sequences)')
                        ->setParameter('sequences', $termSequences);
                }

                $marks = $marksQuery->getQuery()->getResult();

                if (count($marks) > 0) {
                    $total = 0;
                    foreach ($marks as $mark) {
                        $total += $mark->getValue();
                    }
                    $average = $total / count($marks);

                    $studentAverages[] = [
                        'student' => $student,
                        'avg' => round($average, 2)
                    ];
                }
            }
        }

        // Trier par moyenne décroissante
        usort($studentAverages, function ($a, $b) {
            return $b['avg'] <=> $a['avg'];
        });

        $topStudents = array_slice($studentAverages, 0, 5);

        // 5. Étudiants récemment enregistrés (les 5 derniers)
        $qb = $entityManager->createQueryBuilder();
        $qb->select('s')
           ->from(Student::class, 's')
           ->join('s.registrations', 'r')
           ->where('r.schoolYear = :schoolYear')
           ->setParameter('schoolYear', $currentSchoolYear)
           ->orderBy('s.id', 'DESC')
           ->setMaxResults(5);

        $recentStudents = $qb->getQuery()->getResult();

        // 6. Meilleurs par matière
        if ($currentSchoolYear) {
            $subjects = $entityManager->createQueryBuilder()
                ->select('DISTINCT sub')
                ->from(Subject::class, 'sub')
                ->join('sub.classe', 'c')
                ->where('c.shoolYear = :schoolYear')
                ->setParameter('schoolYear', $currentSchoolYear)
                ->getQuery()->getResult();
        } else {
            $subjects = $entityManager->getRepository(Subject::class)->findAll();
        }
        $subjectRanks = [];

        foreach ($subjects as $subject) {
            // Récupérer toutes les notes pour cette matière via registrations
            $marksQuery = $entityManager->getRepository(Mark::class)->createQueryBuilder('m')
                ->where('m.subject = :subject')
                ->setParameter('subject', $subject)
                ->orderBy('m.value', 'DESC')
                ->setMaxResults(3);

            // Filtrer par CC/SNs du Semestre si un Semestre est sélectionné
            if (!empty($termSequences)) {
                $marksQuery->andWhere('m.sequence IN (:sequences)')
                    ->setParameter('sequences', $termSequences);
            }

            $marks = $marksQuery->getQuery()->getResult();

            $performers = [];
            foreach ($marks as $mark) {
                // Trouver l'étudiant via la registration
                $registration = $mark->getRegistration();
                if ($registration) {
                    $student = $registration->getStudent();

                    if ($student) {
                        $performers[] = [
                            'student' => $student,
                            'avg' => $mark->getValue(),
                            'mark' => $mark
                        ];
                    }
                }
            }

            if (!empty($performers)) {
                $subjectRanks[$subject->getSubjectLabel()] = $performers;
            }
        }

        return $this->render('dashboard/index.html.twig', [
            'totalStudents' => $totalStudents,
            'totalClasses' => $totalClasses,
            'totalSubjects' => $totalSubjects,
            'totalUsers' => $totalUsers,
            'classMetrics' => $classMetrics,
            'overallAverage' => $overallAverage,
            'overallPassRate' => $overallPassRate,
            'totalPassCount' => $overallPassCount,
            'totalFailCount' => $overallFailCount,
            'classLabels' => $classLabels,
            'classAverages' => $classAverages,
            'classPassRates' => $classPassRates,
            'topStudents' => $topStudents,
            'recentStudents' => $recentStudents,
            'subjectRanks' => $subjectRanks,
            'allTerms' => $allTerms,
            'selectedTerm' => $selectedTerm,
            'termSequencesCount' => count($termSequences),
            'has_public_access' => true,
            'currentSchoolYearLabel' => $currentSchoolYearLabel ?? 'N/A',
            'current_school' => $currentSchool,
        ]);
    }

    private function teacherDashboard(Request $request, EntityManagerInterface $entityManager): Response
    {
        $user = $this->getUser();

        $session = $request->getSession();
        $schoolYearId = $session->get('school_year_id');
        $schoolId = $session->get('current_school_id');
        $currentSchoolYear = null;
        if ($schoolYearId) {
            $currentSchoolYear = $entityManager->getRepository(SchoolYear::class)->find($schoolYearId);
            $currentSchool = $entityManager->getRepository(School::class)->find($schoolId);
        }
        // Récupérer les matières assignées à l'enseignant
        $assignedSubjects = $user->getSubjct();

        // Préparer les données pour chaque matière
        $subjectData = [];

        foreach ($assignedSubjects as $subject) {
            // Récupérer les notes pour cette matière
            $marks = $entityManager->getRepository(Mark::class)->findBy([
                'subject' => $subject,
                'User' => $user // L'enseignant qui a saisi les notes (champ User avec U majuscule)
            ]);

            $totalMarks = 0;
            $markCount = 0;
            $passCount = 0;

            foreach ($marks as $mark) {
                $totalMarks += $mark->getValue();
                $markCount++;

                if ($mark->getValue() >= 10) {
                    $passCount++;
                }
            }

            $average = $markCount > 0 ? round($totalMarks / $markCount, 2) : 0;
            $passRate = $markCount > 0 ? round(($passCount / $markCount) * 100, 2) : 0;

            $subjectData[] = [
                'subject' => $subject,
                'average' => $average,
                'passRate' => $passRate,
                'totalMarks' => $markCount,
                'passCount' => $passCount
            ];
        }


        return $this->render('dashboard/teacher.html.twig', [
            'assignedSubjects' => $assignedSubjects,
            'subjectData' => $subjectData,
            'has_public_access' => false,
        ]);
    }

    #[Route('//class/{id}', name: 'app_dashboard_class')]
    public function classDashboard(Request $request, int $id, EntityManagerInterface $entityManager): Response
    {
        $session = $request->getSession();
        $schoolYearId = $session->get('school_year_id');
        $schoolId = $session->get('current_school_id');
        $currentSchoolYear = null;
        if ($schoolYearId) {
            $currentSchoolYear = $entityManager->getRepository(SchoolYear::class)->find($schoolYearId);
            $currentSchool = $entityManager->getRepository(School::class)->find($schoolId);
        }
        if ($this->getUser() == null) {
            return $this->redirectToRoute('app_login');
        }

        $classe = $entityManager->getRepository(Classe::class)->find($id);

        if (!$classe) {
            throw $this->createNotFoundException('Classe non trouvée');
        }

        // Récupérer les étudiants de la classe
        $students = $entityManager->getRepository(Student::class)->findBy(['classe' => $classe]);

        $studentData = [];
        $classTotalMarks = 0;
        $classMarkCount = 0;
        $classPassCount = 0;

        foreach ($students as $student) {
            // Récupérer toutes les notes de l'étudiant via ses registrations
            $registrations = $student->getRegistrations()->toArray();

            if (!empty($registrations)) {
                $marks = $entityManager->getRepository(Mark::class)->findBy([
                    'registration' => $registrations
                ]);

                $studentTotal = 0;
                $studentCount = 0;
                $studentPassCount = 0;

                foreach ($marks as $mark) {
                    $studentTotal += $mark->getValue();
                    $studentCount++;

                    if ($mark->getValue() >= 10) {
                        $studentPassCount++;
                        $classPassCount++;
                    }

                    $classTotalMarks += $mark->getValue();
                    $classMarkCount++;
                }

                $studentAverage = $studentCount > 0 ? round($studentTotal / $studentCount, 2) : 0;
                $studentPassRate = $studentCount > 0 ? round(($studentPassCount / $studentCount) * 100, 2) : 0;

                $studentData[] = [
                    'student' => $student,
                    'average' => $studentAverage,
                    'passRate' => $studentPassRate,
                    'totalMarks' => $studentCount,
                    'passCount' => $studentPassCount
                ];
            } else {
                // Étudiant sans registrations
                $studentData[] = [
                    'student' => $student,
                    'average' => 0,
                    'passRate' => 0,
                    'totalMarks' => 0,
                    'passCount' => 0
                ];
            }
        }

        // Trier les étudiants par moyenne
        usort($studentData, function ($a, $b) {
            return $b['average'] <=> $a['average'];
        });

        $classAverage = $classMarkCount > 0 ? round($classTotalMarks / $classMarkCount, 2) : 0;
        $classPassRate = $classMarkCount > 0 ? round(($classPassCount / $classMarkCount) * 100, 2) : 0;

        // Récupérer les matières de la classe
        $subjects = $classe->getSubject();

        return $this->render('dashboard/class.html.twig', [
            'classe' => $classe,
            'students' => $students,
            'studentData' => $studentData,
            'classAverage' => $classAverage,
            'classPassRate' => $classPassRate,
            'classPassCount' => $classPassCount,
            'classMarkCount' => $classMarkCount,
            'subjects' => $subjects,
            'current_school_year' => $currentSchoolYear,
            'current_school' => $currentSchool,
        ]);
    }

    #[Route('/contact', name: 'app_contact', methods: ['GET'])]
    public function contact(EntityManagerInterface $entityManager): Response
    {
        return $this->render('dashboard/contact.html.twig', []);
    }

    #[Route('/help', name: 'app_help', methods: ['GET'])]
    public function help(EntityManagerInterface $entityManager): Response
    {
        return $this->render('dashboard/help.html.twig', []);
    }
}
