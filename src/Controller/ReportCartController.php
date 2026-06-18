<?php

namespace App\Controller;

use App\Entity\Classe;
use App\Entity\Speciality;
use App\Entity\Level;
use App\Entity\Student;
use App\Entity\Subject;
use App\Entity\Sequence;
use App\Entity\Mark;
use App\Entity\Coefficient;
use App\Entity\Term;
use App\Entity\EvaluatedCompetence;
use App\Entity\SchoolYear;
use App\Entity\School;
use App\Entity\SubjectGroup;
use App\Repository\UserRepository;
use App\Service\CurrentUserService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

final class ReportCartController extends AbstractController
{

//    #[Route('/report/cart/{id}', name: 'app_report_cart', methods: ['GET'])]
//    public function index(Student $id, EntityManagerInterface $entityManager): Response
//    {
//        if($this->getUser() == null){
//            return $this->redirectToRoute('app_login');
//        }
//
//        // Par défaut, on affiche le PREMIER Semestre
//        $firstTerm = $entityManager->getRepository(Term::class)->findOneBy([], ['id' => 'ASC']);
//        return $this->redirectToRoute('app_report_cart_term', [
//            'studentId' => $id->getId(),
//            'termId' => $firstTerm ? $firstTerm->getId() : 1
//        ]);
//    }

    #[Route('/report/cart/{studentId}/term/{termId}', name: 'app_report_cart_term', methods: ['GET'])]
    public function studentTermReport(int $studentId, int $termId, EntityManagerInterface $entityManager): Response
    {
        if ($this->getUser() == null) {
            return $this->redirectToRoute('app_login');
        }

        // Get student and term
        $student = $entityManager->getRepository(Student::class)->find($studentId);
        $term = $entityManager->getRepository(Term::class)->find($termId);

        if (!$student || !$term) {
            throw $this->createNotFoundException('Student or Term not found');
        }

        // Get all sequences for this term
        $sequences = $entityManager->getRepository(Sequence::class)->findBy([
            'term' => $term
        ], ['sequenceCode' => 'ASC']); // Tri par code de CC/SN

        // Determine which sequence codes correspond to this term
        $sequenceCodes = [];
        foreach ($sequences as $sequence) {
            $sequenceCodes[] = $sequence->getSequenceCode();
            $schoolYear = $sequence->getSchoolYear();
        }

        // Get all subjects
        $subjects = $entityManager->getRepository(Subject::class)->findAll();

        $marksData = [];
        $studentRegistrations = $student->getRegistrations()->toArray();
        foreach ($subjects as $subject) {
            // Get marks only for sequences in this term
            if (empty($studentRegistrations)) {
                $subjectMarks = [];
            } else {
                $subjectMarks = $entityManager->getRepository(Mark::class)->findBy([
                    'subject' => $subject,
                    'registration' => $studentRegistrations,
                    'sequence' => $sequences
                ]);
            }

            // Build mark data by sequence code
            $marksBySequence = [];
            foreach ($subjectMarks as $mark) {
                $marksBySequence[$mark->getSequence()->getSequenceCode()] = $mark;
            }

            // Get evaluated competences for this subject
            $evaluated_competences = $entityManager->getRepository(EvaluatedCompetence::class)->findBy([
                'subject' => $subject,
                'classe' => $student->getClasse()
            ]);

            // Determine coefficient (numeric) from Coefficient entity or subject default
            $credit = null;
            $studentSpeciality = $student->getSpeciality();
            if ($studentSpeciality) {
                $coefEntity = $entityManager->getRepository(Coefficient::class)->findOneBy([
                    'subject' => $subject,
                    'speciality' => $studentSpeciality
                ]);
                if ($coefEntity) {
                    $credit = $coefEntity->getValue();
                }
            }
            if ($credit === null) {
                $credit = $subject->getCoefficient() ?? 0;
            }

            // Only include subjects that have marks in this term
            if (!empty($marksBySequence)) {
                $marksData[] = [
                    'subject' => $subject,
                    'marksBySequence' => $marksBySequence,
                    'credit' => $credit,
                    'evaluatedCompetences' => $evaluated_competences,
                    'subjectMarks' => $subjectMarks,
                    'sequenceCodes' => $sequenceCodes // Les codes de CC/SN de ce Semestre
                ];
            }
        }

        // Sort marksData by the SubjectGroup relevant to the student's speciality (falls back to first group)
        $studentSpec = $student->getSpeciality();
        usort($marksData, function ($a, $b) use ($studentSpec, $entityManager) {
            // Helper function to get the group sorting index for a subject entry
            $getGroupSortIndex = function ($entry) use ($studentSpec, $entityManager) {
                $subject = $entry['subject'];

                // Récupérer tous les SubjectGroups associés à cette matière
                $groups = $subject->getSubjectGroups();

                if ($groups && !$groups->isEmpty()) {
                    // Priorité 1: Trouver un groupe qui contient la spécialité de l'étudiant
                    foreach ($groups as $group) {
                        $groupSpecialities = $group->getSpeciality();

                        if ($groupSpecialities && $studentSpec && $groupSpecialities->contains($studentSpec)) {
                            // Ce groupe appartient à la spécialité de l'étudiant
                            return $group->getId(); 
                        } 
                    }

                    // Priorité 2: Trouver un groupe qui n'a PAS de spécialités spécifiques (groupe général)
                    foreach ($groups as $group) {
                        $groupSpecialities = $group->getSpeciality();

                        if (!$groupSpecialities || $groupSpecialities->isEmpty()) {
                            // Groupe général sans spécialité spécifique
                            return $group->getId();
                        }
                    }

                    // Priorité 3: Utiliser le premier groupe disponible (comme fallback)
                    $firstGroup = $groups->first();
                    return $firstGroup->getId();
                }

                // Aucun groupe trouvé, utiliser 0 pour mettre à la fin
                return PHP_INT_MAX;
            };

            // Get group sorting indices for both entries
            $aIndex = $getGroupSortIndex($a);
            $bIndex = $getGroupSortIndex($b);

            // Si même groupe, tri alphabétique par nom de matière
            if ($aIndex === $bIndex) {
                return strcmp($a['subject']->getSubjectLabel(), $b['subject']->getSubjectLabel());
            }

            // Sinon tri par index du groupe
            return $aIndex <=> $bIndex;
        });

        // Get class info
        $speciality = $student->getSpeciality();
        $totalStudents = $entityManager->getRepository(Student::class)->count([
            'speciality' => $speciality,
            'classe' => $student->getClasse()
        ]);

        // Calculate student's pass rate for this term
        $passedSubjects = 0;
        $totalValidSubjects = 0;
        $totalMxCoef = 0;
        $totalAvg = 0;
        $ttCoef = 0;

        foreach ($marksData as $mark) {
            $totalValidSubjects++;

            // Calculer la moyenne pour les CC/SNs de ce Semestre
            $markValues = [];
            // 'credit' is now numeric coefficient value
            $coef = is_numeric($mark['credit']) ? (int)$mark['credit'] : 0;

            foreach ($mark['marksBySequence'] as $seqMark) {
                if ($seqMark) {
                    $markValues[] = $seqMark->getValue();
                }
            }

            if (!empty($markValues)) {
                $avg = array_sum($markValues) / count($markValues);

                $totalAvg += $avg;
                $totalMxCoef += ($coef * $avg);
                $ttCoef += $coef;

                if ($avg >= 10) {
                    $passedSubjects++;
                }
            }
        }

        $successRate = $totalValidSubjects > 0 ? ($passedSubjects / $totalValidSubjects) * 100 : 0;
        $moyenne = $ttCoef > 0 ? $totalMxCoef / $ttCoef : 0;

        // Get students in same class for ranking
        $classStudents = $entityManager->getRepository(Student::class)->findBy([
            'speciality' => $speciality,
            'classe' => $student->getClasse()
        ]);

        // Calculate rank for this student in this term
        $studentAverages = [];
        foreach ($classStudents as $clsStudent) {
            $clsRegistrations = $clsStudent->getRegistrations()->toArray();
            if (empty($clsRegistrations)) {
                $clsMarks = [];
            } else {
                $clsMarks = $entityManager->getRepository(Mark::class)->findBy([
                    'registration' => $clsRegistrations,
                    'sequence' => $sequences
                ]);
            }

            $subjectsAgg = [];
            foreach ($clsMarks as $m) {
                $sId = $m->getSubject()->getId();
                if (!isset($subjectsAgg[$sId])) {
                    $coef = $m->getSubject()->getCoefficient();
                    $clsSpec = $clsStudent->getSpeciality();
                    if ($clsSpec) {
                        $coefEntity = $entityManager->getRepository(Coefficient::class)->findOneBy([
                            'subject' => $m->getSubject(),
                            'speciality' => $clsSpec
                        ]);
                        if ($coefEntity) {
                            $coef = $coefEntity->getValue();
                        }
                    }
                    $subjectsAgg[$sId] = ['coef' => $coef, 'values' => []];
                }
                $subjectsAgg[$sId]['values'][] = $m->getValue();
            }

            $weightedSum = 0;
            $totalCoef = 0;
            foreach ($subjectsAgg as $sub) {
                if (!empty($sub['values'])) {
                    $avg = array_sum($sub['values']) / count($sub['values']);
                    $weightedSum += $avg * $sub['coef'];
                    $totalCoef += $sub['coef'];
                }
            }

            $finalAvg = $totalCoef > 0 ? ($weightedSum / $totalCoef) : 0;
            $studentAverages[$clsStudent->getId()] = $finalAvg;
        }

        arsort($studentAverages);
        $rank = null;
        $pos = 0;
        foreach ($studentAverages as $stuId => $avg) {
            $pos++;
            if ($stuId === $student->getId()) {
                $rank = $pos;
                break;
            }
        }

        // determine current school year (latest entry as fallback)
        $schoolYearLabel = $schoolYear ? $schoolYear->getSchoolYearLabel() : (date('Y') . '/' . (date('Y') + 1));

        // Get term label for display
        $termLabel = $term->getTermLabel();
        $termCode = $term->getTermCode();

        return $this->render('report_cart/index.html.twig', [
            'student' => $student,
            'marksData' => $marksData,
            'totalStudents' => $totalStudents,
            'successRate' => $successRate,
            'passedSubjects' => $passedSubjects,
            'totalSubjects' => $totalValidSubjects,
            'classRank' => $rank,
            'classSize' => count($classStudents),
            'schoolYearText' => $schoolYearLabel,
            'termLabel' => $termLabel,
            'termCode' => $termCode,
            'sequenceCodes' => $sequenceCodes, // Pour savoir quelles CC/SNs afficher
            'totalAvg' => $totalAvg,
            'totalMxCoef' => $totalMxCoef,
            'ttCoef' => $ttCoef,
            'moyenne' => $moyenne,
            'xcludedClassesForFooter' => ['6ème', '6ème A', '6ème B', '6ème C', '5ème A', '5ème', '5ème B', '5ème C', '4ème A', '4ème B', '4ème C', '3ème A', '3ème B', '3ème C', 'F1', 'F1 A', 'F1 B', 'F1 C', 'F2', 'F2 A', 'F2 B', 'F2 C', 'F3', 'F3 A', 'F3 B', 'F3 C', 'F4', 'F4 A', 'F4 B', 'F4 C', 'F5', 'F5 A', 'F5 B', 'F5 C']
        ]);
    }

    #[Route('/report/class/{classeId}/term/{termId}/{specialityId}/{levelId}', name: 'app_report_class', methods: ['GET'])]
    public function classReport(int $classeId, int $termId, int $specialityId, int $levelId, EntityManagerInterface $entityManager): Response
    {
        if ($this->getUser() == null) {
            return $this->redirectToRoute('app_login');
        }

        // Get the class and term
        $speciality = $entityManager->getRepository(Speciality::class)->find($specialityId);
        $level = $entityManager->getRepository(Level::class)->find($levelId);
        $classe = $entityManager->getRepository(Classe::class)->find($classeId);
        $term = $entityManager->getRepository(Term::class)->find($termId);

        if (!$classe || !$term || !$speciality || !$level) {
            throw $this->createNotFoundException('One or more entities not found');
        }

        // Get all sequences for this term
        $sequences = $entityManager->getRepository(Sequence::class)->findBy([
            'term' => $term
        ], ['sequenceCode' => 'ASC']);

        // Determine sequence codes for this term
        $sequenceCodes = [];
        foreach ($sequences as $sequence) {
            $sequenceCodes[] = $sequence->getSequenceCode();
            $schoolYear = $sequence->getSchoolYear();
        }

        // Get all students in the class (tous les étudiants)
        $allStudents = $entityManager->getRepository(Student::class)->findBy([
            'classe' => $classe,
            'speciality' => $speciality
        ], ['speciality' => 'ASC', 'studentLastName' => 'ASC', 'studentName' => 'ASC']);

        // Extract unique specialities from students
        $specialities = [];
        $specialityMap = [];

        foreach ($allStudents as $student) {
            $speciality = $student->getSpeciality();
            if ($speciality && !isset($specialityMap[$speciality->getId()])) {
                $specialities[] = $speciality;
                $specialityMap[$speciality->getId()] = $speciality;
            }
        }

        // Get all subjects
        $subjects = $entityManager->getRepository(Subject::class)->findAll();

        $renderedBodies = [];
        $pageHead = null;

        foreach ($specialities as $speciality) {
            // Filter students for THIS speciality
            $students = array_filter($allStudents, function ($student) use ($speciality) {
                return $student->getSpeciality() && $student->getSpeciality()->getId() === $speciality->getId();
            });

            // Reset array keys
            $students = array_values($students);

            // Skip if no students in this speciality
            if (count($students) === 0) {
                continue;
            }

            // Add speciality header
            $specialityHeader = '
                <div style="text-align: center; margin: 20px 0; padding: 15px; background-color: #e9ecef; border: 2px solid #6c757d; border-radius: 5px;">
                    <h3 style="color: #495057;">Spécialité: ' . $speciality->getSpecialityLabel() . ' (' . $speciality->getSpecialityCode() . '). Level: ' . $level->getLabel() . '</h3>
                    <h4>Classe: ' . $classe->getClassLabel() . ' | Semestre: ' . $term->getTermLabel() . '</h4>
                    <p style="font-size: 0.9rem; color: #6c757d;">Effectif: ' . count($students) . ' élève(s)</p>
                </div>
                <div style="text-align: center; margin-top: 40px; padding-top: 20px; font-size: 1.2rem; color: #555d64; border-top: 1px solid #dee2e6;">
                    <div style="display: inline-block; text-align: left; max-width: 700px;">
                        <div style="margin-bottom: 5px;">
                            <strong>Logiciel de Gestion Scolaire  LogixSP</strong> 
                            <span style="float: right;">Douala</span>
                        </div>
                        <div style="margin-bottom: 5px;">
                            © 2025 -' . date('Y') . '  LogixSP 
                            <span style="float: right;">Généré le ' . date('d/m/Y H:i:s') . '</span>
                        </div>
                        <div style="font-size: 0.65rem; color: #868e96; text-align: center; margin-top: 10px;">
                            Document généré automatiquement - Conservez ce fichier pour vos archives
                        </div>
                        <div style="font-size: 0.65rem; color: #868e96; text-align: center; margin-top: 10px;">
                            Email: issatengen12@gmail.com <br>
                            Tel:+237 680 369 185
                        </div>
                    </div>
                </div>
            ';

            // Calculate statistics FOR THIS SPECIALITY
            $specialityStudentsData = [];

            foreach ($students as $student) {
                // Build marks data for this student
                // ✅ Définir $studentSpecialityLocal ICI (dans la boucle)
                $studentSpecialityLocal = $student->getSpeciality();
                
                // ✅ Utiliser $studentSpecialityLocal ICI (dans la boucle)
                $specForSort = $studentSpecialityLocal ? $studentSpecialityLocal : $speciality;
                
                if (!$studentSpecialityLocal) {
                    $this->addFlash('error', 'An error occured: student has no speciality');
                    return $this->redirectToRoute('app_dashboard');
                }
                $marksDataForRender = [];
                $studentRegistrations = $student->getRegistrations()->toArray();

                foreach ($subjects as $subject) {
                    // Get marks only for sequences in this term
                    if (empty($studentRegistrations)) {
                        $subjectMarks = [];
                    } else {
                        $subjectMarks = $entityManager->getRepository(Mark::class)->findBy([
                            'subject' => $subject,
                            'registration' => $studentRegistrations,
                            'sequence' => $sequences
                        ]);
                    }

                    // Build mark data by sequence code
                    $marksBySequence = [];
                    foreach ($subjectMarks as $mark) {
                        $marksBySequence[$mark->getSequence()->getSequenceCode()] = $mark;
                    }

                    // skip student if no mark is recorded
                    if(count($subjectMarks) === 0) {
                        continue;
                    }

                    // Get evaluated competences for this subject
                    $evaluated_competences = $entityManager->getRepository(EvaluatedCompetence::class)->findBy([
                        'subject' => $subject,
                        'classe' => $student->getClasse()
                    ]);

                    // Determine numeric coefficient from Coefficient entity or subject default
                    $credit = null;
                    $studentSpecialityLocal = $student->getSpeciality();
                    if ($studentSpecialityLocal) {
                        $coefEntityLocal = $entityManager->getRepository(Coefficient::class)->findOneBy([
                            'subject' => $subject,
                            'speciality' => $studentSpecialityLocal
                        ]);
                        if ($coefEntityLocal) {
                            $credit = $coefEntityLocal->getValue();
                        }
                    }
                    if ($credit === null) {
                        $credit = $subject->getCoefficient() ?? 0;
                    }

                    // Only include subjects that have marks in this term
                    if (!empty($marksBySequence)) {
                        $marksDataForRender[] = [
                            'subject' => $subject,
                            'marksBySequence' => $marksBySequence,
                            'credit' => $credit,
                            'evaluatedCompetences' => $evaluated_competences,
                            'subjectMarks' => $subjectMarks,
                            'sequenceCodes' => $sequenceCodes
                        ];
                    }
                }
                usort($marksDataForRender, function ($a, $b) use ($specForSort) {
                    $getGroupId = function ($entry) use ($specForSort) {
                        $groups = $entry['subject']->getSubjectGroups();
                        $id = 0;
                        if ($groups && !$groups->isEmpty()) {
                            foreach ($groups as $g) {
                                $specs = $g->getSpeciality();
                                if ($specs && $specForSort && $specs->contains($specForSort)) {
                                    $id = $g->getId();
                                    break;
                                }
                            }
                            if ($id === 0) {
                                $id = $groups->first()->getId();
                            }
                        }
                        return $id;
                    };

                    $ai = $getGroupId($a);
                    $bi = $getGroupId($b);
                    if ($ai === $bi) {
                        return strcmp($a['subject']->getSubjectLabel(), $b['subject']->getSubjectLabel());
                    }
                    return $ai <=> $bi;
                });

                // Calculate student's pass rate for this term
                $passedSubjects = 0;
                $totalValidSubjects = 0;
                $totalMxCoef = 0;
                $totalAvg = 0;
                $ttCoef = 0;

                foreach ($marksDataForRender as $mark) {
                    $totalValidSubjects++;

                    $markValues = [];
                    $coef = is_numeric($mark['credit']) ? (int)$mark['credit'] : 0;

                    foreach ($mark['marksBySequence'] as $seqMark) {
                        if ($seqMark) {
                            $markValues[] = $seqMark->getValue();
                        }
                    }

                    if (!empty($markValues)) {
                        $avg = array_sum($markValues) / count($markValues);

                        $totalAvg += $avg;
                        $totalMxCoef += ($coef * $avg);
                        $ttCoef += $coef;

                        if ($avg >= 10) {
                            $passedSubjects++;
                        }
                    }
                }

                $successRate = $totalValidSubjects > 0 ? ($passedSubjects / $totalValidSubjects) * 100 : 0;
                $moyenne = $ttCoef > 0 ? $totalMxCoef / $ttCoef : 0;

                // Store student data for ranking within this speciality
                $specialityStudentsData[$student->getId()] = [
                    'student' => $student,
                    'marksData' => $marksDataForRender,
                    'passedSubjects' => $passedSubjects,
                    'totalValidSubjects' => $totalValidSubjects,
                    'successRate' => $successRate,
                    'moyenne' => $moyenne,
                    'totalAvg' => $totalAvg,
                    'totalMxCoef' => $totalMxCoef,
                    'ttCoef' => $ttCoef
                ];
            }

            // Calculate ranking WITHIN THIS SPECIALITY
            $studentAverages = [];
            foreach ($specialityStudentsData as $studentId => $studentData) {
                $studentAverages[$studentId] = $studentData['moyenne'];
            }

            // Sort by average (descending) for ranking
            arsort($studentAverages);

            // Assign ranks within this speciality
            $rankedStudentsData = [];
            $pos = 1;
            foreach ($studentAverages as $studentId => $average) {
                $studentData = $specialityStudentsData[$studentId];
                $studentData['classRank'] = $pos; // Rang dans la spécialité
                $studentData['classSize'] = count($students); // Taille de la spécialité
                $rankedStudentsData[] = $studentData;
                $pos++;
            }

            // Get school year
            $schoolYearLabel = $schoolYear ? $schoolYear->getSchoolYearLabel() : (date('Y') . '/' . (date('Y') + 1));

            // Get term label
            $termLabel = $term->getTermLabel();
            $termCode = $term->getTermCode();

            // Render each student in this speciality
            $specialityBodies = [];

            foreach ($rankedStudentsData as $idx => $studentData) {
                // Determine if student has English subject
                $hasEnglishSubject = false;
                foreach ($studentData['marksData'] as $mark) {
                    $subjectCode = $mark['subject']->getSubjectCode();
                    if (in_array($subjectCode, ['ANG', '0535', 'EN'])) {
                        $hasEnglishSubject = true;
                        break;
                    }
                }

                // If still false, check student's language
                if (!$hasEnglishSubject && $studentData['student']->getLanguage()) {
                    $hasEnglishSubject = $studentData['student']->getLanguage()->getCode() === 'EN';
                }

                // Prepare context for rendering
                $context = [
                    'student' => $studentData['student'],
                    'marksData' => $studentData['marksData'],
                    'totalStudents' => $studentData['classSize'], // Effectif de la spécialité
                    'successRate' => $studentData['successRate'],
                    'passedSubjects' => $studentData['passedSubjects'],
                    'totalSubjects' => $studentData['totalValidSubjects'],
                    'classRank' => $studentData['classRank'], // Rang dans la spécialité
                    'classSize' => $studentData['classSize'], // Taille de la spécialité
                    'schoolYearText' => $schoolYearLabel,
                    'termLabel' => $termLabel,
                    'termCode' => $term->getTermCode(),
                    'sequenceCodes' => $sequenceCodes,
                    'totalAvg' => $studentData['totalAvg'],
                    'totalMxCoef' => $studentData['totalMxCoef'],
                    'ttCoef' => $studentData['ttCoef'],
                    'moyenne' => $studentData['moyenne'],
                    'hasEnglishSubject' => $hasEnglishSubject,
                    'xcludedClassesForFooter' => ['6ème', '6ème A', '6ème B', '6ème C', '5ème A', '5ème', '5ème B', '5ème C', '4ème A', '4ème B', '4ème C', '3ème A', '3ème B', '3ème C', 'F1', 'F1 A', 'F1 B', 'F1 C', 'F2', 'F2 A', 'F2 B', 'F2 C', 'F3', 'F3 A', 'F3 B', 'F3 C', 'F4', 'F4 A', 'F4 B', 'F4 C', 'F5', 'F5 A', 'F5 B', 'F5 C']
                ];

                $html = $this->renderView('report_cart/index.html.twig', $context);

                // Extract body content
                if ($idx === 0 && empty($renderedBodies)) {
                    // First student of first speciality - keep header
                    $posBodyStart = stripos($html, '<body');
                    if ($posBodyStart !== false) {
                        $posBodyStart = strpos($html, '>', $posBodyStart) + 1;
                        $pageHead = substr($html, 0, $posBodyStart);
                        $body = substr($html, $posBodyStart);
                    } else {
                        $pageHead = '';
                        $body = $html;
                    }
                } else {
                    // Extract only body content
                    $posBodyStart = stripos($html, '<body');
                    $posBodyEnd = stripos($html, '</body>');
                    if ($posBodyStart !== false && $posBodyEnd !== false) {
                        $posBodyStart = strpos($html, '>', $posBodyStart) + 1;
                        $body = substr($html, $posBodyStart, $posBodyEnd - $posBodyStart);
                    } else {
                        $body = $html;
                    }
                }

                $body = preg_replace('#</body>\s*</html>\s*$#i', '', $body);
                $specialityBodies[] = $body;
            }

            // Add speciality header and bodies to main output
            if (!empty($specialityBodies)) {
                if (!empty($renderedBodies)) {
                }
                $renderedBodies[] = $specialityHeader;
                $renderedBodies = array_merge($renderedBodies, $specialityBodies);
            }
        }

        $finalHtml = ($pageHead ?? '') . implode("\n<hr style=\"page-break-after:always;\">\n", $renderedBodies) . "</body></html>";

        return new Response($finalHtml);
    }

    #[Route('/report/class/{classeId}/annual', name: 'app_annual_report_class', methods: ['GET'])]
    public function classAnnualReport(int $classeId, EntityManagerInterface $entityManager): Response
    {
        if ($this->getUser() == null) {
            return $this->redirectToRoute('app_login');
        }

        $classe = $entityManager->getRepository(Classe::class)->find($classeId);
        if (!$classe) {
            throw $this->createNotFoundException('Class not found');
        }

        // Determine current school year
        $schoolYear = $entityManager->getRepository(SchoolYear::class)->findOneBy([], ['id' => 'DESC']);
        if (!$schoolYear) {
            throw $this->createNotFoundException('No school year found');
        }

        // Get up to three terms
        $allTerms = $entityManager->getRepository(Term::class)->findBy([
            'schoolYear' => $schoolYear
        ], ['id' => 'ASC']);

        $term1 = $allTerms[0] ?? null;
        $term2 = $allTerms[1] ?? null;
        $term3 = $allTerms[2] ?? null;

        // Get students of the class
        $allStudents = $entityManager->getRepository(Student::class)->findBy([
            'classe' => $classe,
        ], ['speciality' => 'ASC', 'studentLastName' => 'ASC', 'studentName' => 'ASC']);

        // Filter only students with an active registration
        $students = [];
        foreach ($allStudents as $s) {
            $hasActive = false;
            foreach ($s->getRegistrations() as $reg) {
                if ($reg->getStatus() === 'A' ) {
                    $hasActive = true;
                    break;
                }
            }
            if ($hasActive) {
                $students[] = $s;
            }
        }

        $subjects = $entityManager->getRepository(Subject::class)->findAll();

        // Pre-calculate rankings for all students
        $studentAnnualAverages = [];
        foreach ($students as $s) {
            $t1Data = $term1 ? $this->calculateTermAverageData($s, $term1, $entityManager) : ['moyenne' => null];
            $t2Data = $term2 ? $this->calculateTermAverageData($s, $term2, $entityManager) : ['moyenne' => null];
            $t3Data = $term3 ? $this->calculateTermAverageData($s, $term3, $entityManager) : ['moyenne' => null];

            $avail = [];
            if ($t1Data['moyenne'] !== null) $avail[] = $t1Data['moyenne'];
            if ($t2Data['moyenne'] !== null) $avail[] = $t2Data['moyenne'];
            if ($t3Data['moyenne'] !== null) $avail[] = $t3Data['moyenne'];
            $avg = !empty($avail) ? array_sum($avail) / count($avail) : null;

            if ($avg !== null) {
                $studentAnnualAverages[$s->getId()] = $avg;
            }
        }

        arsort($studentAnnualAverages);

        $renderedBodies = [];
        $pageHead = null;

        // Pre-calculate counts per speciality so each student's bulletin shows
        // the number of students in their speciality (within this class)
        $specialityCounts = [];
        foreach ($students as $sCount) {
            $spec = $sCount->getSpeciality();
            $specId = $spec ? $spec->getId() : 'none';
            if (!isset($specialityCounts[$specId])) $specialityCounts[$specId] = 0;
            $specialityCounts[$specId]++;
        }

        foreach ($students as $idx => $student) {
            // Calculate rank for this student
            $annualRank = null;
            $pos = 0;
            foreach ($studentAnnualAverages as $stuId => $avg) {
                $pos++;
                if ($stuId === $student->getId()) {
                    $annualRank = $pos;
                    break;
                }
            }

            // Calculate term averages per student
            $term1Data = $term1 ? $this->calculateTermAverageData($student, $term1, $entityManager) : ['moyenne' => null];
            $term2Data = $term2 ? $this->calculateTermAverageData($student, $term2, $entityManager) : ['moyenne' => null];
            $term3Data = $term3 ? $this->calculateTermAverageData($student, $term3, $entityManager) : ['moyenne' => null];

            $available = [];
            if ($term1Data['moyenne'] !== null) $available[] = $term1Data['moyenne'];
            if ($term2Data['moyenne'] !== null) $available[] = $term2Data['moyenne'];
            if ($term3Data['moyenne'] !== null) $available[] = $term3Data['moyenne'];
            $annualAverage = !empty($available) ? array_sum($available) / count($available) : null;

            // Build annual marks data per subject (similar to single-student annual)
            $studentRegistrations = $student->getRegistrations()->toArray();
            $allSequences = $entityManager->getRepository(Sequence::class)->findBy([
                'schoolYear' => $schoolYear
            ]);

            $annualMarksData = [];
            foreach ($subjects as $subject) {
                if (empty($studentRegistrations)) {
                    $subjectMarks = [];
                } else {
                    $subjectMarks = $entityManager->getRepository(Mark::class)->findBy([
                        'subject' => $subject,
                        'registration' => $studentRegistrations,
                        'sequence' => $allSequences
                    ]);
                }

                if (!empty($subjectMarks)) {
                    $marksByTerm = ['term1' => [], 'term2' => [], 'term3' => []];
                    foreach ($subjectMarks as $mark) {
                        $sequence = $mark->getSequence();
                        $sequenceCode = (int)$sequence->getSequenceCode();
                        if ($sequenceCode <= 2) $marksByTerm['term1'][] = $mark->getValue();
                        elseif ($sequenceCode <= 4) $marksByTerm['term2'][] = $mark->getValue();
                        else $marksByTerm['term3'][] = $mark->getValue();
                    }

                    $termAverages = [];
                    foreach (['term1','term2','term3'] as $tkey) {
                        $termAverages[$tkey] = !empty($marksByTerm[$tkey]) ? array_sum($marksByTerm[$tkey]) / count($marksByTerm[$tkey]) : null;
                    }

                    $credit = null;
                    $studentSpeciality = $student->getSpeciality();
                    if ($studentSpeciality) {
                        $coefEntity = $entityManager->getRepository(Coefficient::class)->findOneBy([
                            'subject' => $subject,
                            'speciality' => $studentSpeciality
                        ]);
                        if ($coefEntity) $credit = $coefEntity->getValue();
                    }
                    if ($credit === null) $credit = $subject->getCoefficient() ?? 0;

                    $annualMarksData[] = [
                        'subject' => $subject,
                        'termAverages' => $termAverages,
                        'credit' => $credit
                    ];
                }
            }

            // Prepare context and render per-student annual template
            $hasEnglishSubject = $student->getLanguage() && $student->getLanguage()->getCode() == 'EN';
            $spec = $student->getSpeciality();
            $specId = $spec ? $spec->getId() : 'none'; 

            $context = [
                'student' => $student,
                'term1' => $term1,
                'term2' => $term2,
                'term3' => $term3,
                'term1Data' => $term1Data,
                'term2Data' => $term2Data,
                'term3Data' => $term3Data,
                'annualAverage' => $annualAverage,
                'annualRank' => $annualRank,
                // show number of students in the SAME speciality (within the class)
                'totalStudents' => $specialityCounts[$specId] ?? 0,
                'schoolYearText' => $schoolYear->getSchoolYearLabel(),
                'annualMarksData' => $annualMarksData,
                'hasEnglishSubject' => $hasEnglishSubject
            ];

            $html = $this->renderView('report_cart/annual.html.twig', $context);

            // Extract body content similar to classReport
            if ($idx === 0 && empty($renderedBodies)) {
                $posBodyStart = stripos($html, '<body');
                if ($posBodyStart !== false) {
                    $posBodyStart = strpos($html, '>', $posBodyStart) + 1;
                    $pageHead = substr($html, 0, $posBodyStart);
                    $body = substr($html, $posBodyStart);
                } else {
                    $pageHead = '';
                    $body = $html;
                }
            } else {
                $posBodyStart = stripos($html, '<body');
                $posBodyEnd = stripos($html, '</body>');
                if ($posBodyStart !== false && $posBodyEnd !== false) {
                    $posBodyStart = strpos($html, '>', $posBodyStart) + 1;
                    $body = substr($html, $posBodyStart, $posBodyEnd - $posBodyStart);
                } else {
                    $body = $html;
                }
            }

            $body = preg_replace('#</body>\s*</html>\s*$#i', '', $body);
            $renderedBodies[] = $body;
        }

        $finalHtml = ($pageHead ?? '') . implode("\n<hr style=\"page-break-after:always;\">\n", $renderedBodies) . "</body></html>";

        return new Response($finalHtml);
    }

    #[Route('/report/annual/{studentId}', name: 'app_annual_report', methods: ['GET'])]
    public function annualReport(int $studentId, EntityManagerInterface $entityManager): Response
    {
        if ($this->getUser() == null) {
            return $this->redirectToRoute('app_login');
        }

        // Get student
        $student = $entityManager->getRepository(Student::class)->find($studentId);
        if (!$student) {
            throw $this->createNotFoundException('Student not found');
        }



        // Get the latest school year
        $schoolYear = $entityManager->getRepository(SchoolYear::class)->findOneBy([], ['id' => 'DESC']);
        if (!$schoolYear) {
            throw $this->createNotFoundException('No school year found');
        }

        // Get up to three terms for the school year
        $allTerms = $entityManager->getRepository(Term::class)->findBy([
            'schoolYear' => $schoolYear
        ], ['id' => 'ASC']);

        // assign terms if available, otherwise null
        $term1 = $allTerms[0] ?? null;
        $term2 = $allTerms[1] ?? null;
        $term3 = $allTerms[2] ?? null;

        // Calculate term averages (skip null terms)
        $term1Data = $term1 ? $this->calculateTermAverageData($student, $term1, $entityManager) : ['moyenne' => null];
        $term2Data = $term2 ? $this->calculateTermAverageData($student, $term2, $entityManager) : ['moyenne' => null];
        $term3Data = $term3 ? $this->calculateTermAverageData($student, $term3, $entityManager) : ['moyenne' => null];

        // Calculate annual average using available term data only
        $available = [];
        if ($term1Data['moyenne'] !== null) {
            $available[] = $term1Data['moyenne'];
        }
        if ($term2Data['moyenne'] !== null) {
            $available[] = $term2Data['moyenne'];
        }
        if ($term3Data['moyenne'] !== null) {
            $available[] = $term3Data['moyenne'];
        }
        $annualAverage = !empty($available) ? array_sum($available) / count($available) : null;

        // Get speciality and language info
        $speciality = $student->getSpeciality();
        $hasEnglishSubject = $student->getLanguage() && $student->getLanguage()->getCode() == 'EN';

        // Get class and ranking info
        $totalStudents = $entityManager->getRepository(Student::class)->count([
            'speciality' => $speciality,
            'classe' => $student->getClasse()
        ]);

        // Calculate rank for annual average
        $classStudents = $entityManager->getRepository(Student::class)->findBy([
            'speciality' => $speciality,
            'classe' => $student->getClasse()
        ]);

        $studentAnnualAverages = [];
        foreach ($classStudents as $clsStudent) {
            $clsTerm1Data = $term1 ? $this->calculateTermAverageData($clsStudent, $term1, $entityManager) : ['moyenne' => null];
            $clsTerm2Data = $term2 ? $this->calculateTermAverageData($clsStudent, $term2, $entityManager) : ['moyenne' => null];
            $clsTerm3Data = $term3 ? $this->calculateTermAverageData($clsStudent, $term3, $entityManager) : ['moyenne' => null];

            $availableCls = [];
            if ($clsTerm1Data['moyenne'] !== null) {
                $availableCls[] = $clsTerm1Data['moyenne'];
            }
            if ($clsTerm2Data['moyenne'] !== null) {
                $availableCls[] = $clsTerm2Data['moyenne'];
            }
            if ($clsTerm3Data['moyenne'] !== null) {
                $availableCls[] = $clsTerm3Data['moyenne'];
            }
            if (!empty($availableCls)) {
                $clsAnnualAvg = array_sum($availableCls) / count($availableCls);
                $studentAnnualAverages[$clsStudent->getId()] = $clsAnnualAvg;
            }
        }

        arsort($studentAnnualAverages);
        $annualRank = null;
        $pos = 0;
        foreach ($studentAnnualAverages as $stuId => $avg) {
            $pos++;
            if ($stuId === $student->getId()) {
                $annualRank = $pos;
                break;
            }
        }

        // Get all subjects for annual report
        $subjects = $entityManager->getRepository(Subject::class)->findAll();

        // Get marks for all three terms
        $studentRegistrations = $student->getRegistrations()->toArray();
        $allSequences = $entityManager->getRepository(Sequence::class)->findBy([
            'schoolYear' => $schoolYear
        ]);

        $annualMarksData = [];
        foreach ($subjects as $subject) {
            if (empty($studentRegistrations)) {
                $subjectMarks = [];
            } else {
                $subjectMarks = $entityManager->getRepository(Mark::class)->findBy([
                    'subject' => $subject,
                    'registration' => $studentRegistrations,
                    'sequence' => $allSequences
                ]);
            }

            if (!empty($subjectMarks)) {
                // Get evaluated competences for this subject
                $evaluated_competences = $entityManager->getRepository(EvaluatedCompetence::class)->findBy([
                    'subject' => $subject,
                    'classe' => $student->getClasse()
                ]);

                // Determine coefficient
                $credit = null;
                $studentSpeciality = $student->getSpeciality();
                if ($studentSpeciality) {
                    $coefEntity = $entityManager->getRepository(Coefficient::class)->findOneBy([
                        'subject' => $subject,
                        'speciality' => $studentSpeciality
                    ]);
                    if ($coefEntity) {
                        $credit = $coefEntity->getValue();
                    }
                }
                if ($credit === null) {
                    $credit = $subject->getCoefficient() ?? 0;
                }

                // Organize marks by term
                $marksByTerm = [
                    'term1' => [],
                    'term2' => [],
                    'term3' => []
                ];

                foreach ($subjectMarks as $mark) {
                    $sequence = $mark->getSequence();
                    $sequenceCode = (int)$sequence->getSequenceCode();

                    if ($sequenceCode <= 2) {
                        $marksByTerm['term1'][] = $mark->getValue();
                    } elseif ($sequenceCode <= 4) {
                        $marksByTerm['term2'][] = $mark->getValue();
                    } else {
                        $marksByTerm['term3'][] = $mark->getValue();
                    }
                }

                // Calculate averages for each term
                $termAverages = [];
                foreach (['term1', 'term2', 'term3'] as $term) {
                    if (!empty($marksByTerm[$term])) {
                        $termAverages[$term] = array_sum($marksByTerm[$term]) / count($marksByTerm[$term]);
                    } else {
                        $termAverages[$term] = null;
                    }
                }

                $annualMarksData[] = [
                    'subject' => $subject,
                    'termAverages' => $termAverages,
                    'credit' => $credit,
                    'evaluatedCompetences' => $evaluated_competences
                ];
            }
        }

        // Sort marks data by subject group
        usort($annualMarksData, function ($a, $b) use ($student, $entityManager) {
            $getGroupSortIndex = function ($entry) use ($student, $entityManager) {
                $subject = $entry['subject'];
                $groups = $subject->getSubjectGroups();
                $studentSpec = $student->getSpeciality();

                if ($groups && !$groups->isEmpty()) {
                    foreach ($groups as $group) {
                        $groupSpecialities = $group->getSpeciality();
                        if ($groupSpecialities && $studentSpec && $groupSpecialities->contains($studentSpec)) {
                            return $group->getId();
                        }
                    }

                    foreach ($groups as $group) {
                        $groupSpecialities = $group->getSpeciality();
                        if (!$groupSpecialities || $groupSpecialities->isEmpty()) {
                            return $group->getId();
                        }
                    }

                    $firstGroup = $groups->first();
                    return $firstGroup->getId();
                }

                return PHP_INT_MAX;
            };

            $aIndex = $getGroupSortIndex($a);
            $bIndex = $getGroupSortIndex($b);

            if ($aIndex === $bIndex) {
                return strcmp($a['subject']->getSubjectLabel(), $b['subject']->getSubjectLabel());
            }

            return $aIndex <=> $bIndex;
        });

        return $this->render('report_cart/annual.html.twig', [
            'student' => $student,
            'term1' => $term1,
            'term2' => $term2,
            'term3' => $term3,
            'term1Data' => $term1Data,
            'term2Data' => $term2Data,
            'term3Data' => $term3Data,
            'annualAverage' => $annualAverage,
            'annualRank' => $annualRank,
            'totalStudents' => $totalStudents,
            'schoolYearText' => $schoolYear->getSchoolYearLabel(),
            'annualMarksData' => $annualMarksData,
            'hasEnglishSubject' => $hasEnglishSubject
        ]);
    }

    #[Route('/report/cart/{studentId}/trimesters', name: 'app_trimesters_report', methods: ['GET'])]
    public function trimestersReport(int $studentId, EntityManagerInterface $entityManager): Response
    {
        if ($this->getUser() == null) {
            return $this->redirectToRoute('app_login');
        }

        $student = $entityManager->getRepository(Student::class)->find($studentId);
        if (!$student) {
            throw $this->createNotFoundException('Student not found');
        }

        // retrieve school year and first three terms
        $schoolYear = $entityManager->getRepository(SchoolYear::class)->findOneBy([], ['id' => 'DESC']);
        if (!$schoolYear) {
            throw $this->createNotFoundException('No school year found');
        }
        $allTerms = $entityManager->getRepository(Term::class)->findBy([
            'schoolYear' => $schoolYear
        ], ['id' => 'ASC']);
        if (count($allTerms) < 3) {
            return $this->render('report_cart/annual_error.html.twig', [
                'student' => $student,
                'error' => 'Moins de 3 Semestres trouvés pour cette année scolaire.',
                'schoolYearText' => $schoolYear->getSchoolYearLabel()
            ]);
        }
        $term1 = $allTerms[0];
        $term2 = $allTerms[1];
        $term3 = $allTerms[2];

        $subjects = $entityManager->getRepository(Subject::class)->findAll();
        $studentRegistrations = $student->getRegistrations()->toArray();

        $trimestersData = [];

        foreach ($subjects as $subject) {
            $termAverages = ['term1' => null, 'term2' => null, 'term3' => null];

            foreach (['term1' => $term1, 'term2' => $term2, 'term3' => $term3] as $key => $term) {
                $sequences = $entityManager->getRepository(Sequence::class)->findBy([
                    'term' => $term
                ], ['sequenceCode' => 'ASC']);

                if (empty($sequences)) {
                    continue;
                }

                if (empty($studentRegistrations)) {
                    $marks = [];
                } else {
                    $marks = $entityManager->getRepository(Mark::class)->findBy([
                        'subject' => $subject,
                        'registration' => $studentRegistrations,
                        'sequence' => $sequences
                    ]);
                }

                $values = [];
                foreach ($marks as $m) {
                    $values[] = $m->getValue();
                }

                if (!empty($values)) {
                    $termAverages[$key] = array_sum($values) / count($values);
                }
            }

            if ($termAverages['term1'] !== null || $termAverages['term2'] !== null || $termAverages['term3'] !== null) {
                // determine credit (not strictly needed but keep similar format)
                $credit = null;
                $studentSpeciality = $student->getSpeciality();
                if ($studentSpeciality) {
                    $coefEntity = $entityManager->getRepository(Coefficient::class)->findOneBy([
                        'subject' => $subject,
                        'speciality' => $studentSpeciality
                    ]);
                    if ($coefEntity) {
                        $credit = $coefEntity->getValue();
                    }
                }
                if ($credit === null) {
                    $credit = $subject->getCoefficient() ?? 0;
                }

                $trimestersData[] = [
                    'subject' => $subject,
                    'termAverages' => $termAverages,
                    'credit' => $credit
                ];
            }
        }

        // sort by subject group similar to other reports
        $studentSpec = $student->getSpeciality();
        usort($trimestersData, function ($a, $b) use ($studentSpec, $entityManager) {
            $getGroupSortIndex = function ($entry) use ($studentSpec, $entityManager) {
                $subject = $entry['subject'];
                $groups = $subject->getSubjectGroups();
                if ($groups && !$groups->isEmpty()) {
                    foreach ($groups as $group) {
                        $groupSpecialities = $group->getSpeciality();
                        if ($groupSpecialities && $studentSpec && $groupSpecialities->contains($studentSpec)) {
                            return $group->getId();
                        }
                    }
                    foreach ($groups as $group) {
                        $groupSpecialities = $group->getSpeciality();
                        if (!$groupSpecialities || $groupSpecialities->isEmpty()) {
                            return $group->getId();
                        }
                    }
                    return $groups->first()->getId();
                }
                return PHP_INT_MAX;
            };
            $aIndex = $getGroupSortIndex($a);
            $bIndex = $getGroupSortIndex($b);
            if ($aIndex === $bIndex) {
                return strcmp($a['subject']->getSubjectLabel(), $b['subject']->getSubjectLabel());
            }
            return $aIndex <=> $bIndex;
        });

        return $this->render('report_cart/trimesters.html.twig', [
            'student' => $student,
            'term1' => $term1,
            'term2' => $term2,
            'term3' => $term3,
            'trimestersData' => $trimestersData,
            'totalStudents' => $entityManager->getRepository(Student::class)->count([
                'speciality' => $student->getSpeciality(),
                'classe' => $student->getClasse()
            ]),
            'schoolYearText' => $schoolYear->getSchoolYearLabel(),
            'hasEnglishSubject' => $student->getLanguage() && $student->getLanguage()->getCode() == 'EN'
        ]);
    }

    /**
     * Helper function to calculate term average data
     */
    private function calculateTermAverageData(Student $student, Term $term, EntityManagerInterface $entityManager): array
    {
        // Get all sequences for this term
        $sequences = $entityManager->getRepository(Sequence::class)->findBy([
            'term' => $term
        ], ['sequenceCode' => 'ASC']);

        if (empty($sequences)) {
            return ['moyenne' => null, 'marksData' => []];
        }

        // Get all subjects
        $subjects = $entityManager->getRepository(Subject::class)->findAll();

        $marksData = [];
        $studentRegistrations = $student->getRegistrations()->toArray();
        foreach ($subjects as $subject) {
            if (empty($studentRegistrations)) {
                $subjectMarks = [];
            } else {
                $subjectMarks = $entityManager->getRepository(Mark::class)->findBy([
                    'subject' => $subject,
                    'registration' => $studentRegistrations,
                    'sequence' => $sequences
                ]);
            }

            if (!empty($subjectMarks)) {
                // Determine coefficient
                $credit = null;
                $studentSpeciality = $student->getSpeciality();
                if ($studentSpeciality) {
                    $coefEntity = $entityManager->getRepository(Coefficient::class)->findOneBy([
                        'subject' => $subject,
                        'speciality' => $studentSpeciality
                    ]);
                    if ($coefEntity) {
                        $credit = $coefEntity->getValue();
                    }
                }
                if ($credit === null) {
                    $credit = $subject->getCoefficient() ?? 0;
                }

                // Calculate marks
                $markValues = [];
                foreach ($subjectMarks as $mark) {
                    $markValues[] = $mark->getValue();
                }

                if (!empty($markValues)) {
                    $subjectAvg = array_sum($markValues) / count($markValues);
                    $marksData[] = [
                        'subject' => $subject,
                        'average' => $subjectAvg,
                        'credit' => $credit
                    ];
                }
            }
        }

        // Calculate weighted average for term
        $totalMxCoef = 0;
        $ttCoef = 0;
        foreach ($marksData as $mark) {
            $coef = is_numeric($mark['credit']) ? (int)$mark['credit'] : 0;
            $totalMxCoef += $mark['average'] * $coef;
            $ttCoef += $coef;
        }

        $moyenne = $ttCoef > 0 ? $totalMxCoef / $ttCoef : null;

        return [
            'moyenne' => $moyenne,
            'marksData' => $marksData,
            'totalMxCoef' => $totalMxCoef,
            'ttCoef' => $ttCoef
        ];
    }

    /**
     * Fonction utilitaire pour obtenir le SubjectGroup approprié pour une matière et une spécialité
     */
    private function getRelevantSubjectGroupForStudent(Subject $subject, $studentSpeciality): ?SubjectGroup
    {
        $groups = $subject->getSubjectGroups();

        if (!$groups || $groups->isEmpty()) {
            return null;
        }

        // 1. Chercher un groupe qui contient la spécialité de l'étudiant
        foreach ($groups as $group) {
            $groupSpecialities = $group->getSpeciality();
            if ($groupSpecialities && $studentSpeciality && $groupSpecialities->contains($studentSpeciality)) {
                return $group;
            }
        }

        // 2. Chercher un groupe sans spécialités spécifiques (général)
        foreach ($groups as $group) {
            $groupSpecialities = $group->getSpeciality();
            if (!$groupSpecialities || $groupSpecialities->isEmpty()) {
                return $group;
            }
        }

        // 3. Retourner le premier groupe comme fallback
        return $groups->first();
    }
    #[Route('/report/results-sheet/{classeId}/term/{termId}/{specialityId}/{levelId}', name: 'app_results_sheet', methods: ['GET'])]
    public function publicationStable(int $classeId, int $termId, int $specialityId, int $levelId, EntityManagerInterface $entityManager): Response 
    {
        $classe = $entityManager->getRepository(Classe::class)->find($classeId);
        $term = $entityManager->getRepository(Term::class)->find($termId);
        $speciality = $entityManager->getRepository(Speciality::class)->find($specialityId);
        $level = $entityManager->getRepository(Level::class)->find($levelId);

        if (!$classe || !$term || !$speciality || !$level) {
            throw $this->createNotFoundException('Entité non trouvée');
        }

        // ✅ 1. Séquences (comme dans le bulletin)
        $sequences = $entityManager->getRepository(Sequence::class)->findBy(
            ['term' => $term],
            ['sequenceCode' => 'ASC']
        );
        $sequenceCodes = array_map(fn($s) => $s->getSequenceCode(), $sequences);

        // ✅ 2. Étudiants (comme dans le bulletin)
        $students = $entityManager->getRepository(Student::class)->findBy([
            'classe' => $classe,
            'speciality' => $speciality
        ], ['studentLastName' => 'ASC', 'studentName' => 'ASC']);

        // ✅ 3. Matières (comme dans le bulletin)
        // Global filter: Only show subjects that have at least one mark for these students in this term
        $activeSubjectsMap = [];
        foreach ($students as $student) {
            $studentRegs = $student->getRegistrations()->toArray();
            if (empty($studentRegs)) continue;

            $marks = $entityManager->getRepository(Mark::class)->findBy([
                'registration' => $studentRegs,
                'sequence' => $sequences
            ]);

            foreach ($marks as $mark) {
                $activeSubjectsMap[$mark->getSubject()->getId()] = $mark->getSubject();
            }
        }
        $subjects = array_values($activeSubjectsMap);

        // Sort subjects logic from classReport to ensure consistent columns
        usort($subjects, function ($a, $b) use ($speciality) {
            $getGroupId = function ($subject) use ($speciality) {
                $groups = $subject->getSubjectGroups();
                if ($groups && !$groups->isEmpty()) {
                    foreach ($groups as $group) {
                        if ($group->getSpeciality() && $speciality && $group->getSpeciality()->contains($speciality)) {
                            return $group->getId();
                        }
                    }
                    foreach ($groups as $group) {
                        if (!$group->getSpeciality() || $group->getSpeciality()->isEmpty()) {
                            return $group->getId();
                        }
                    }
                    return $groups->first()->getId();
                }
                return PHP_INT_MAX;
            };
            $ai = $getGroupId($a);
            $bi = $getGroupId($b);
            if ($ai === $bi) return strcmp($a->getSubjectLabel(), $b->getSubjectLabel());
            return $ai <=> $bi;
        });

        $studentsData = [];

        foreach ($students as $student) {
            // ✅ Logic from classReport: use all student registrations to ensure marks are found
            $studentRegistrations = $student->getRegistrations()->toArray();
            if (empty($studentRegistrations)) {
                continue;
            }

            $marksDataForStudent = [];
            $totalMxCoef = 0;
            $ttCoef = 0;

            foreach ($subjects as $subject) {
                // ✅ Notes filtrées par toutes les inscriptions de l'étudiant
                $subjectMarks = $entityManager->getRepository(Mark::class)->findBy([
                    'registration' => $studentRegistrations,
                    'subject' => $subject,
                    'sequence' => $sequences
                ]);

                $marksBySequence = [];
                foreach ($subjectMarks as $mark) {
                    $marksBySequence[$mark->getSequence()->getSequenceCode()] = $mark;
                }

                // Calculate average based on sequence dictionary (logic from classReport)
                $markValues = [];
                foreach ($marksBySequence as $sm) {
                    $markValues[] = $sm->getValue();
                }

                // Determine numeric coefficient (logic from classReport)
                $credit = null;
                $coefEntity = $entityManager->getRepository(Coefficient::class)->findOneBy([
                    'subject' => $subject,
                    'speciality' => $speciality
                ]);
                if ($coefEntity) {
                    $credit = $coefEntity->getValue();
                }
                if ($credit === null) {
                    $credit = $subject->getCoefficient() ?? 0;
                }

                if (!empty($markValues)) {
                    $avg = array_sum($markValues) / count($markValues);
                    $totalMxCoef += ($credit * $avg);
                    $ttCoef += $credit;
                }

                // ✅ On garde la matière même sans note (pour tableau)
                $marksDataForStudent[] = [
                    'subject' => $subject,
                    'marksBySequence' => $marksBySequence,
                    'sequenceCodes' => $sequenceCodes,
                    'credit' => $credit
                ];
            }

            $moyenne = $ttCoef > 0 ? $totalMxCoef / $ttCoef : 0;

            $studentsData[] = [
                'student' => $student,
                'marksData' => $marksDataForStudent,
                'moyenne' => $moyenne
            ];
        }

        // Sort by average for ranking (logic from classReport)
        usort($studentsData, function($a, $b) {
            return $b['moyenne'] <=> $a['moyenne'];
        });

        // ✅ 4. Debug silencieux (optionnel)
        // dump(count($studentsData)); die();

        return $this->render('report_cart/result_sheet.html.twig', [
            'classe' => $classe,
            'term' => $term,
            'speciality' => $speciality,
            'level' => $level,
            'studentsData' => $studentsData,
            'sequenceCodes' => $sequenceCodes,
            'subjects' => $subjects,
            'schoolYear' => $sequences[0]?->getSchoolYear(),
            // get school from the class
            'school' => $classe->getSchool()
        ]);
    }

    #[Route('/student_report/results-sheet/{studentId}/term/{termId}', name: 'app_student_result', methods: ['GET'])]
    public function student_result(
        int $studentId, 
        int $termId, 
        EntityManagerInterface $entityManager,
        UserRepository $userRepository,
        CurrentUserService $currentUserService,
        Request $request,
    ): Response 
    {
        $user = $this->getUser();
        if (!$user) {
            return $this->redirectToRoute('app_login');
        }
        $printAccess = true;
        if (!$currentUserService->hasAdminAccess()) {
            $printAccess = false;
        }

        $student = $entityManager->getRepository(Student::class)->find($studentId);
        $term = $entityManager->getRepository(Term::class)->find($termId);

        if (!$student || !$term) {
            throw $this->createNotFoundException('Student or Term not found');
        }

        // Derive related entities from the student
        $classe = $student->getClasse();
        $speciality = $student->getSpeciality();
        // Level is usually linked through Speciality or Classe in your schema
        $level = $speciality ? $speciality->getLevel() : null;

        // ✅ 1. Séquences (comme dans le bulletin)
        $sequences = $entityManager->getRepository(Sequence::class)->findBy(
            ['term' => $term],
            ['sequenceCode' => 'ASC']
        );
        $sequenceCodes = array_map(fn($s) => $s->getSequenceCode(), $sequences);

        // ✅ 3. Matières (comme dans le bulletin)
        $activeSubjectsMap = [];
        $studentRegistrations = $student->getRegistrations()->toArray();
        
        if (!empty($studentRegistrations)) {
            $marks = $entityManager->getRepository(Mark::class)->findBy([
                'registration' => $studentRegistrations,
                'sequence' => $sequences
            ]);

            foreach ($marks as $mark) {
                $activeSubjectsMap[$mark->getSubject()->getId()] = $mark->getSubject();
            }
        }
        $subjects = array_values($activeSubjectsMap);

        // Sort subjects logic from classReport to ensure consistent columns
        usort($subjects, function ($a, $b) use ($speciality) {
            $getGroupId = function ($subject) use ($speciality) {
                $groups = $subject->getSubjectGroups();
                if ($groups && !$groups->isEmpty()) {
                    foreach ($groups as $group) {
                        if ($group->getSpeciality() && $speciality && $group->getSpeciality()->contains($speciality)) {
                            return $group->getId();
                        }
                    }
                    foreach ($groups as $group) {
                        if (!$group->getSpeciality() || $group->getSpeciality()->isEmpty()) {
                            return $group->getId();
                        }
                    }
                    return $groups->first()->getId();
                }
                return PHP_INT_MAX;
            };
            $ai = $getGroupId($a);
            $bi = $getGroupId($b);
            if ($ai === $bi) return strcmp($a->getSubjectLabel(), $b->getSubjectLabel());
            return $ai <=> $bi;
        });

        $studentsData = [];

        $studentsList = [$student];
        foreach ($studentsList as $student) {
            // ✅ Logic from classReport: use all student registrations to ensure marks are found
            $studentRegistrations = $student->getRegistrations()->toArray();
            if (empty($studentRegistrations)) {
                continue;
            }

            $marksDataForStudent = [];
            $totalMxCoef = 0;
            $ttCoef = 0;

            foreach ($subjects as $subject) {
                // ✅ Notes filtrées par toutes les inscriptions de l'étudiant
                $subjectMarks = $entityManager->getRepository(Mark::class)->findBy([
                    'registration' => $studentRegistrations,
                    'subject' => $subject,
                    'sequence' => $sequences
                ]);

                $marksBySequence = [];
                foreach ($subjectMarks as $mark) {
                    $marksBySequence[$mark->getSequence()->getSequenceCode()] = $mark;
                }

                // Calculate average based on sequence dictionary (logic from classReport)
                $markValues = [];
                foreach ($marksBySequence as $sm) {
                    $markValues[] = $sm->getValue();
                }

                // Determine numeric coefficient (logic from classReport)
                $credit = null;
                $coefEntity = $entityManager->getRepository(Coefficient::class)->findOneBy([
                    'subject' => $subject,
                    'speciality' => $speciality
                ]);
                if ($coefEntity) {
                    $credit = $coefEntity->getValue();
                }
                if ($credit === null) {
                    $credit = $subject->getCoefficient() ?? 0;
                }

                if (!empty($markValues)) {
                    $avg = array_sum($markValues) / count($markValues);
                    $totalMxCoef += ($credit * $avg);
                    $ttCoef += $credit;
                }

                // ✅ On garde la matière même sans note (pour tableau)
                $marksDataForStudent[] = [
                    'subject' => $subject,
                    'marksBySequence' => $marksBySequence,
                    'sequenceCodes' => $sequenceCodes,
                    'credit' => $credit
                ];
            }

            $moyenne = $ttCoef > 0 ? $totalMxCoef / $ttCoef : 0;

            $studentsData[] = [
                'student' => $student,
                'marksData' => $marksDataForStudent,
                'moyenne' => $moyenne
            ];
        }

        return $this->render('report_cart/student_result.html.twig', [
            'classe' => $classe,
            'term' => $term,
            'speciality' => $speciality,
            'level' => $level,
            'studentsData' => $studentsData,
            'sequenceCodes' => $sequenceCodes,
            'subjects' => $subjects,
            'schoolYear' => !empty($sequences) ? $sequences[0]->getSchoolYear() : null,
            // get school from the class
            'school' => $classe ? $classe->getSchool() : null,
            'printAccess' => $printAccess
        ]);
    }
}