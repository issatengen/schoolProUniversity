<?php

namespace App\Controller;

use App\Entity\Student;
use App\Entity\Subject;
use App\Entity\User;
use App\Entity\Sequence;
use App\Entity\Speciality;
use App\Entity\Mark;
use App\Entity\Classe;
use App\Entity\Level;
use App\Entity\Role;
use App\Entity\Registration;
use App\Entity\SchoolYear;
use App\Entity\School;
use App\Entity\UserSchoolAssignment;
use App\Form\StudentForm;
use App\Repository\StudentRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

#[Route('/student')]
final class StudentController extends AbstractController
{

    #[Route(name: 'app_student_index', methods: ['GET'])]
    public function index(StudentRepository $studentRepository, EntityManagerInterface $entityManager, Request $request): Response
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

        if ($currentSchoolYear && $schoolId) {
            // Filter students by current school year via registrations
            $qb = $entityManager->createQueryBuilder();
            $students = $qb->addSelect('s')
                ->from(Student::class, 's')
                ->join('s.registrations', 'r')
                ->join('s.classe', 'c')
                ->join('c.school', 'sc')
                ->join('r.schoolYear', 'sy')
                ->where('sy.id = :schoolYearId')
                ->andWhere('sc.id = :schoolId')
                ->setParameter('schoolId', $schoolId)
                ->setParameter('schoolYearId', $schoolYearId)
                ->getQuery()
                ->getResult();

            // Filter classes by current school year
            $classes = $entityManager->getRepository(Classe::class)->findBy([
                'shoolYear' => $currentSchoolYear,
                'school' => $schoolId
            ]);
        }

        return $this->render('student/index.html.twig', [
            'students' => $students,
            'classes' => $classes,
            'currentSchoolYear' => $currentSchoolYear,
            'current_school' => $currentSchool,
        ]);
    }

    #[Route('/new{specialityId}/{levelId}/{classeId}', name: 'app_student_new', methods: ['GET', 'POST'])]
    public function new(
        $specialityId,
        $levelId,
        $classeId,
        Request $request,
        EntityManagerInterface $entityManager,
        #[Autowire('img/students')] string $location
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

        $student = new Student();
        $registration = new Registration();
        $form = $this->createForm(StudentForm::class, $student);
        $form->handleRequest($request);
        $image = $form->get('stdentPicture')->getData();
        $matricule = $form->get('matricule')->getData();
        $newUniqueMatricule = $matricule.date('Y').date('is');
        $student->setMatricule($newUniqueMatricule);
        if($image){
            $newFileName = uniqid() . '.' . $image->guessExtension();
            $image->move($location, $newFileName);
            $student->setStdentPicture($newFileName);
        }
        $dql = "
            SELECT s
            FROM App\Entity\Speciality s
            JOIN s.class c
            WHERE c.id = :classeId
        ";
        $classeId = $entityManager->getRepository(Classe::class)->find($classeId);
        $specialityId = $entityManager->getRepository(Speciality::class)->find($specialityId);
        $levelId = $entityManager->getRepository(Level::class)->find($levelId);
        $query = $entityManager->createQuery($dql);
        $query->setParameter('classeId', $classeId);
        $specialities = $query->getResult();

        if ($form->isSubmitted() && $form->isValid()) {

            $registrationData = $request->request->get('registration');

            if ($registrationData == 'Yes') {
                $session = $request->getSession();
                $schoolYearId = $session->get('school_year_id');
                $schoolYear = null;
                if ($schoolYearId) {
                    $schoolYear = $entityManager->getRepository(SchoolYear::class)->find($schoolYearId);
                }
                if (!$schoolYear) {
                    $schoolYear = $entityManager->getRepository(SchoolYear::class)->findOneBy([], ['id' => 'DESC']);
                }
                $code = 'REG' . date('Ymd') . date('His');
                $registration->setSchoolYear($schoolYear);
                $registration->setCode($code);
                $registration->setDate(new \DateTime(date('Y-m-d H:i:s')));
                $registration->setStatus('A');
                $registration->setStudent($student);

                $student->addRegistration($registration);
            }
            $user = $this->getUser();
            $student->setUser($user);
            $student->setSpeciality($specialityId);
            $student->setClasse($classeId);

            $user = new User();
            $user->setUserName($student->getStudentName());
            $user->setUserLastName($student->getStudentLastName());
            $user->setEmail($student->getMatricule());
            $user->setPassword(password_hash($student->getMatricule(), PASSWORD_DEFAULT));
            $user->setStatus('A');
            $user->setLanguage($student->getLanguage());
            $user->addSchool($currentSchool);
            $user->setPhone($student->getParentPhone());
            $user->setAddress($student->getAddress());
            
            $studentSchoolAssignment = new UserSchoolAssignment();
            $studentSchoolAssignment->setUser($user);
            $studentSchoolAssignment->setSchool($currentSchool);
            $studentSchoolAssignment->setAssignedDate(new \DateTime(date('Y-m-d H:i:s')));
            $studentSchoolAssignment->setStatus('A');

            $lastId = $entityManager->getRepository(UserSchoolAssignment::class)->findOneBy([], ['id' => 'DESC']);
            if ($lastId) {
                $studentSchoolAssignment->setCode('STD'.$lastId->getId() + 1);
            } else {
                $studentSchoolAssignment->setId('STD1');
            }

            $roleEtudiant = $entityManager->getRepository(Role::class)->findOneBy(['roleCode' => 'ETUDIANT']);
            if ($roleEtudiant) {
                $studentSchoolAssignment->addRole($roleEtudiant);
            }

            $entityManager->persist($studentSchoolAssignment);

            // Lier l'assignation à l'utilisateur
            $user->addUserSchoolAssignment($studentSchoolAssignment);

            // Lier le user à l'étudiant
            $user->setStudent($student); 

            $entityManager->persist($user);
            $entityManager->persist($student);
            $entityManager->flush();

            $this->addFlash('success', 'Étudiant créé avec succès. Mot de passe: ' . $student->getMatricule());

            return $this->redirectToRoute('app_student_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('student/new.html.twig', [
            'student' => $student,
            'form' => $form,
            'specialities' => $specialities,
            'classe' => $entityManager->getRepository(Classe::class)->find($classeId),

        ]);
    }

    #[Route('/{id}', name: 'app_student_show', methods: ['GET'])]
    public function show(Student $student, EntityManagerInterface $entityManager): Response
    {
        if ($this->getUser() == null) {
            return $this->redirectToRoute('app_login');
        }
        // Get all subjects for this student (adjust as needed for your schema)
        $subjects = $entityManager->getRepository(Subject::class)->findAll();

        // Prepare data: for each subject, get marks for SQC1 and SQC2
        $marksData = [];


        return $this->render('student/show.html.twig', [
            'student' => $student,
//            'marksData' => $marksData,
        ]);
    }

    #[Route('/{id}/edit/{class}', name: 'app_student_edit', methods: ['GET', 'POST'])]
    public function edit(
        $class, 
        Request $request, 
        Student $student, 
        EntityManagerInterface $entityManager,
        #[Autowire('img/students')] string $location 
        ): Response
    { 
        if ($this->getUser() == null) {
            return $this->redirectToRoute('app_login');
        }
        $form = $this->createForm(StudentForm::class, $student);
        $registration = new Registration();
        $form->handleRequest($request);

        $oldPicture = $student->getStdentPicture();

        $image = $form->get('stdentPicture')->getData();
        if($image){
            if($oldPicture){
                $path = $location . '/' . $oldPicture;
                if(file_exists($path)){
                    unlink($path);
                }
            }
            $newFileName = uniqid() . '.' . $image->guessExtension();
            $image->move($location, $newFileName);
            $student->setStdentPicture($newFileName);
        }

        $classeId = $entityManager->getRepository(Classe::class)->find($class);

        $dql = "
            SELECT s
            FROM App\Entity\Speciality s
            JOIN s.class c
            WHERE c.id = :classeId
        ";
        $query = $entityManager->createQuery($dql);
        $query->setParameter('classeId', $class);
        $specialities = $query->getResult();

        if ($form->isSubmitted() && $form->isValid()) {
            $registrationData = $request->request->get('registration');

            if ($registrationData == 'Yes') {
                $schoolYear = $entityManager->getRepository(SchoolYear::class)->findOneBy([], ['id' => 'DESC']);
                $existing = $entityManager->getRepository(Registration::class)->findOneBy(['student' => $student, 'schoolYear' => $schoolYear]);
                if (!$existing) {
                    $code = 'REG' . date('Ymd') . mt_rand(1000, 9999);
                    $registration->setSchoolYear($schoolYear);
                    $registration->setCode($code);
                    $registration->setDate(new \DateTime(date('Y-m-d H:i:s')));
                    $registration->setStatus('A');
                    $registration->setStudent($student);

                    $student->addRegistration($registration);
                }
            }
            $speciality = $request->request->get('speciality');
            if($speciality){
                $specialityId = $entityManager->getRepository(Speciality::class)->find($speciality);
                $student->setSpeciality($specialityId);
            }
            $entityManager->flush();
            $this->addFlash('success', 'The student has been updated successfully.');

            return $this->redirectToRoute('app_student_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('student/edit.html.twig', [
            'student' => $student,
            'form' => $form,
            'specialities' => $specialities,
            'classe' => $entityManager->getRepository(Classe::class)->find($class),
        ]);
    }

    #[Route('/{id}', name: 'app_student_delete', methods: ['POST'])]
    public function delete(Request $request, Student $student, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete' . $student->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($student);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_student_index', [], Response::HTTP_SEE_OTHER);
    }
}
