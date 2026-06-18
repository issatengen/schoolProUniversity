<?php

namespace App\Controller;

use App\Entity\SchoolYear;
use App\Entity\School;
use App\Repository\DeductionRepository;
use App\Repository\InstallmentRepository;
use App\Repository\PaymentRepository;
use App\Repository\StudentRepository;
use App\Repository\SpecialityClasseRepository;
use App\Repository\RegistrationRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ManagementController extends AbstractController
{
    #[Route('/management', name: 'app_management')]
    public function index(
        SpecialityClasseRepository $specialityClasseRepository,
        PaymentRepository $paymentRepository,
        DeductionRepository $deductionRepository,
        InstallmentRepository $installmentRepository,
        StudentRepository $studentRepository,
        RegistrationRepository $registrationRepository,
        EntityManagerInterface $entityManager,
        Request $request = null
    ): Response
    {
        if ($this->getUser() == null) {
            return $this->redirectToRoute('app_login');
        }

        // ✅ Récupération sécurisée de l'année scolaire
        $currentSchoolYearLabel = 'N/A';
        $totalStudents = 0;

        $currentSchool = 'N/A';
                
        if ($request) {
            $session = $request->getSession();
            $schoolYearId = $session->get('school_year_id');
            $schoolId = $session->get('current_school_id');
            
            if ($schoolYearId && $schoolId) {
                $currentSchoolYear = $entityManager->getRepository(SchoolYear::class)->find($schoolYearId);
                $currentSchool = $entityManager->getRepository(School::class)->find($schoolId);
                
                if ($currentSchoolYear && $currentSchool) {
                    $currentSchoolYearLabel = $currentSchoolYear->getSchoolYearLabel();

                    //okay
                    $totalStudents = $studentRepository->countStudent($currentSchoolYear->getId(), $currentSchool->getId());
                    $totalRegistrations = $registrationRepository->countRegistrations($currentSchoolYear->getId(), $currentSchool->getId());
                    //okay

                    $schoolFees = $specialityClasseRepository->getForSchoolAndSchoolYear($schoolId, $schoolYearId);
                    $totalGeneralFees = $specialityClasseRepository->getTotalGeneralFeesForSchoolAndSchoolYear($schoolId, $schoolYearId); 
                }
            }
        }
        
        // ✅ Si aucune année scolaire en session, prendre la plus récente
        if ($totalStudents === 0) {
            $lastSchoolYear = $entityManager->getRepository(SchoolYear::class)
                ->findOneBy([], ['id' => 'DESC']);
            
            if ($lastSchoolYear) {
                $currentSchoolYearLabel = $lastSchoolYear->getSchoolYearLabel();
                $totalStudents = $studentRepository->countStudent($lastSchoolYear->getId());
            } else {
                // ✅ Dernier recours : compter tous les étudiants
                $totalStudents = $studentRepository->count([]);
            }
        }
        
        $payments = $paymentRepository->getpaymentsForSchoolAndYear($schoolId, $schoolYearId);
        $deductions = $deductionRepository->findAll(); 
        $installments = $installmentRepository->findAll();

        // $schoolFeesTotal = array_sum(array_map(static fn($item) => $item->getFees() ?? 0, $schoolFees));
        $paymentsTotal = array_sum(array_map(static fn($item) => $item->getAmount() ?? 0, $payments));
        $deductionsTotal = array_sum(array_map(static fn($item) => $item->getAmount() ?? 0, $deductions));
        $recentPayments = $paymentRepository->findBy([], ['date' => 'DESC'], 5);
        $recentDeductions = $deductionRepository->findBy([], ['date' => 'DESC'], 5);

        return $this->render('management/index.html.twig', [
            'controller_name' => 'ManagementController',
            'schoolFeesCount' => count($schoolFees), 
            // 'schoolFeesTotal' => $schoolFeesTotal,
            'paymentsCount' => count($payments),
            'paymentsTotal' => $paymentsTotal,
            'deductionsCount' => count($deductions),
            'deductions' => $deductions,
            'installmentsCount' => count($installments),
            'totalGeneralFees' => $totalGeneralFees,
            'recentPayments' => $recentPayments,
            'recentDeductions' => $recentDeductions,
            'totalStudents' => $totalStudents,
            'currentSchoolYearLabel' => $currentSchoolYearLabel,
            'totalRegistrations' => $totalRegistrations,
            'current_school' => $currentSchool,
        ]);
    }
}