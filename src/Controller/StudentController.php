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
use App\Entity\Language;
use App\Repository\StudentRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\File\Exception\FileException;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Symfony\Component\HttpFoundation\StreamedResponse;
use App\Service\CurrentUserService;
// date format from excel to php
use PhpOffice\PhpSpreadsheet\Shared\Date;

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

    // Route to export students of a specific class and speciality to Excel
    #[Route('/export/{classeId}/{specialityId}', name: 'app_export_students', methods: ['GET'])]
    public function exportStudentsToExcel(
        $classeId, 
        $specialityId, 
        EntityManagerInterface $entityManager,
        CurrentUserService $currentUserService
    ): Response
    {

        if ($this->getUser() == null) {
            return $this->redirectToRoute('app_login');
        }
        if (!$currentUserService->hasAdminAccess() && !$currentUserService->hasAccountantAccess() && !$currentUserService->hasDeanAccess()) {
            $this->addFlash('error', 'Accès non autorisé.');
            return $this->redirectToRoute('app_dashboard');
        }
        $students = $entityManager->getRepository(Student::class)->findBy([
            'classe' => $classeId,
            'speciality' => $specialityId
        ]);

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setCellValue('A1', 'Matricule');
        $sheet->setCellValue('B1', 'Name');
        $sheet->setCellValue('C1', 'Last Name');
        $sheet->setCellValue('D1', 'Date of birth');
        $sheet->setCellValue('E1', 'Place of birth');
        $sheet->setCellValue('F1', 'Sex');
        $sheet->setCellValue('G1', 'Address');
        $sheet->setCellValue('H1', 'Parent Phone');
        $sheet->setCellValue('I1', 'Parent Email');
        $sheet->setCellValue('J1', 'Language');
        $sheet->setCellValue('K1', 'Status');

        $row = 2;
        foreach ($students as $student) {
            $sheet->setCellValue('A' . $row, $student->getMatricule());
            $sheet->setCellValue('B' . $row, $student->getStudentName());
            $sheet->setCellValue('C' . $row, $student->getStudentLastName());
            $sheet->setCellValue('D' . $row, $student->getDateOfBirth() ? $student->getDateOfBirth()->format('Y-m-d') : '');
            $sheet->setCellValue('E' . $row, $student->getPlaceOfBirth());
            $sheet->setCellValue('F' . $row, $student->getSex());
            $sheet->setCellValue('G' . $row, $student->getAddress());
            $sheet->setCellValue('H' . $row, $student->getParentPhone());
            $sheet->setCellValue('I' . $row, $student->getParentEmail());
            $sheet->setCellValue('J' . $row, $student->getLanguage() ? $student->getLanguage()->getCode() : '');
            $sheet->setCellValue('K' . $row, $student->getStatus());
            $row++;
        }

        $writer = new Xlsx($spreadsheet);
        $response = new StreamedResponse(function() use ($writer) {
            $writer->save('php://output');
        });

        $response->headers->set('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        $response->headers->set('Content-Disposition', 'attachment;filename="students.xlsx"');
        $response->headers->set('Cache-Control', 'max-age=0');
        return $response;
    }

    // Route import students in a specifique class and speciality to Excel
    #[Route('/import/{classeId}/{specialityId}', name: 'app_import_students', methods: ['POST'])]
    public function importStudentsFromExcel(
        $classeId, 
        $specialityId,
        Request $request, 
        EntityManagerInterface $entityManager,
        CurrentUserService $currentUserService
    ): Response
    {
        if ($this->getUser() == null) {
            return $this->redirectToRoute('app_login');
        }
        if (!$currentUserService->hasAdminAccess() && !$currentUserService->hasAccountantAccess() && !$currentUserService->hasDeanAccess()) {
            $this->addFlash('error', 'Accès non autorisé.');
            return $this->redirectToRoute('app_dashboard');
        }

        // 1. Récupération du fichier
        $file = $request->files->get('csv_file');
        if (!$file) {
            $this->addFlash('error', 'Aucun fichier sélectionné.');
            return $this->redirectToRoute('app_student_index');
        }

        // 2. Validation de l'extension
        $allowedExtensions = ['xlsx', 'xls'];
        if (!in_array(strtolower($file->getClientOriginalExtension()), $allowedExtensions)) {
            $this->addFlash('error', 'Le fichier doit être au format Excel (.xlsx ou .xls).');
            return $this->redirectToRoute('app_student_index');
        }

        // 3. Récupération des entités nécessaires (école, classe, spécialité, année, rôle)
        $session = $request->getSession();
        $schoolId = $session->get('current_school_id');
        $school = $entityManager->getRepository(School::class)->find($schoolId);
        if (!$school) {
            $this->addFlash('error', 'École non trouvée.');
            return $this->redirectToRoute('app_student_index');
        }

        $classe = $entityManager->getRepository(Classe::class)->find($classeId);
        $speciality = $entityManager->getRepository(Speciality::class)->find($specialityId);
        if (!$classe || !$speciality) {
            $this->addFlash('error', 'Classe ou spécialité introuvable.');
            return $this->redirectToRoute('app_student_index');
        }

        $schoolYearId = $session->get('school_year_id');
        $schoolYear = $schoolYearId ? $entityManager->getRepository(SchoolYear::class)->find($schoolYearId) : null;
        if (!$schoolYear) {
            $schoolYear = $entityManager->getRepository(SchoolYear::class)->findOneBy([], ['id' => 'DESC']);
        }

        $roleEtudiant = $entityManager->getRepository(Role::class)->findOneBy(['roleCode' => 'ETUDIANT']);

        // 4. Chargement du fichier
        try {
            $spreadsheet = IOFactory::load($file->getPathname());
        } catch (\Exception $e) {
            $this->addFlash('error', 'Impossible de lire le fichier Excel. Vérifiez son intégrité.');
            return $this->redirectToRoute('app_student_index');
        }

        $sheet = $spreadsheet->getActiveSheet();
        $highestRow = $sheet->getHighestRow();

        // 5. Récupération des matricules existants pour éviter les doublons
        $existingStudents = $entityManager->getRepository(Student::class)->findBy([
            'classe' => $classeId,
            'speciality' => $specialityId
        ]);
        $existingMatricules = array_map(fn($s) => $s->getMatricule(), $existingStudents);

        $errors = [];
        $importedCount = 0;
        $entityManager->beginTransaction();

        try {
            for ($row = 2; $row <= $highestRow; $row++) {
                // Lecture et nettoyage des données
                $matricule = trim($sheet->getCell('A' . $row)->getValue() ?? '');
                $studentName = trim($sheet->getCell('B' . $row)->getValue() ?? '');
                $studentLastName = trim($sheet->getCell('C' . $row)->getValue() ?? '');
                $dateCell = $sheet->getCell('D' . $row);
                $dateOfBirthValue = $dateCell->getValue();
                $placeOfBirth = trim($sheet->getCell('E' . $row)->getValue() ?? '');
                $sex = strtoupper(trim($sheet->getCell('F' . $row)->getValue() ?? ''));
                $address = trim($sheet->getCell('G' . $row)->getValue() ?? '');
                $parentPhone = trim($sheet->getCell('H' . $row)->getValue() ?? '');
                $parentEmail = trim($sheet->getCell('I' . $row)->getValue() ?? '');
                $languageCode = trim($sheet->getCell('J' . $row)->getValue() ?? '');
                $status = trim($sheet->getCell('K' . $row)->getValue() ?? '');

                // === Validation ===
                if (empty($matricule) || empty($studentName) || empty($studentLastName)) {
                    $errors[] = "Ligne $row : Matricule, Nom et Prénom sont obligatoires.";
                    continue;
                }

                // Doublon avec la base ou avec une ligne précédente du fichier
                if (in_array($matricule, $existingMatricules)) {
                    $errors[] = "Ligne $row : Le matricule '$matricule' existe déjà (base ou fichier).";
                    continue;
                }
                // Ajout au tableau pour détecter les doublons dans le fichier
                $existingMatricules[] = $matricule;

                // Sexe
                if (!empty($sex) && !in_array($sex, ['M', 'F'])) {
                    $errors[] = "Ligne $row : Sexe doit être 'M' ou 'F'.";
                    continue;
                }

                // Date de naissance
                $dateOfBirth = null;
                if (!empty($dateOfBirthValue)) {
                    // 1. Si c'est un nombre (date Excel)
                    if (is_numeric($dateOfBirthValue)) {
                        $dateOfBirth = Date::excelToDateTimeObject($dateOfBirthValue);
                    }
                    // 2. Si c'est déjà un objet DateTime
                    elseif ($dateOfBirthValue instanceof \DateTime) {
                        $dateOfBirth = $dateOfBirthValue;
                    }
                    // 3. Sinon on tente de parser la chaîne
                    else {
                        $dateString = trim((string) $dateOfBirthValue);
                        // Liste des formats possibles
                        $formats = ['Y-m-d', 'd/m/Y', 'm/d/Y', 'd-m-Y', 'Y/m/d'];
                        $found = false;
                        foreach ($formats as $format) {
                            $d = \DateTime::createFromFormat($format, $dateString);
                            if ($d !== false) {
                                $dateOfBirth = $d;
                                $found = true;
                                break;
                            }
                        }
                        if (!$found) {
                            $errors[] = "Ligne $row : Format de date invalide (utilisez YYYY-MM-DD).";
                            continue;
                        }
                    }
                }

                // Langue
                $language = null;
                if (!empty($languageCode)) {
                    $language = $entityManager->getRepository(Language::class)->findOneBy(['code' => $languageCode]);
                    if (!$language) {
                        $errors[] = "Ligne $row : Langue '$languageCode' non trouvée.";
                        continue;
                    }
                }

                // === Création des entités ===
                // Étudiant
                $student = new Student();
                $student->setMatricule($matricule);
                $student->setStudentName($studentName);
                $student->setStudentLastName($studentLastName);
                $student->setDateOfBirth($dateOfBirth);
                $student->setPlaceOfBirth($placeOfBirth);
                $student->setSex($sex);
                $student->setAddress($address);
                $student->setParentPhone($parentPhone);
                $student->setParentEmail($parentEmail);
                $student->setLanguage($language);
                $student->setStatus($status ?: 'A');
                $student->setClasse($classe);
                $student->setSpeciality($speciality);

                // Inscription
                $registration = new Registration();
                $registration->setSchoolYear($schoolYear);
                $registration->setCode('REG' . date('Ymd') . mt_rand(1000, 9999));
                $registration->setDate(new \DateTime());
                $registration->setStatus('A');
                $registration->setStudent($student);
                $student->addRegistration($registration);

                // Utilisateur
                $user = new User();
                $user->setUserName($studentName);
                $user->setUserLastName($studentLastName);
                $user->setEmail($matricule); // ou utilisez une adresse générée
                $user->setPassword(password_hash($matricule, PASSWORD_DEFAULT));
                $user->setStatus('A');
                $user->setLanguage($language);
                $user->setPhone($parentPhone);
                $user->setAddress($address);
                $user->addSchool($school);   // comme dans la méthode new
                $user->setStudent($student);

                // Assignation école‑utilisateur
                $assignment = new UserSchoolAssignment();
                $assignment->setUser($user);
                $assignment->setSchool($school);
                $assignment->setAssignedDate(new \DateTime());
                $assignment->setStatus('A');
                // Génération du code
                $lastId = $entityManager->getRepository(UserSchoolAssignment::class)->findOneBy([], ['id' => 'DESC']);
                $assignment->setCode('STD' . ($lastId ? $lastId->getId() + 1 : 1));

                if ($roleEtudiant) {
                    $assignment->addRole($roleEtudiant);
                }

                // Liaisons
                $user->addUserSchoolAssignment($assignment);

                // Persist (pas encore flush)
                $entityManager->persist($student);
                $entityManager->persist($user);
                $entityManager->persist($assignment);
                $importedCount++;
            }

            // S'il y a des erreurs, on annule tout
            if (!empty($errors)) {
                $entityManager->rollback();
                $this->addFlash('error', 'Import annulé. Erreurs :<br>' . implode('<br>', $errors));
                return $this->redirectToRoute('app_student_index');
            }

            // Tout est bon : on valide
            $entityManager->flush();
            $entityManager->commit();
            $this->addFlash('success', "Import terminé avec succès : $importedCount étudiant(s) importé(s).");

        } catch (\Exception $e) {
            $entityManager->rollback();
            $this->addFlash('error', 'Une erreur est survenue : ' . $e->getMessage());
        }

        return $this->redirectToRoute('app_student_index');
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
