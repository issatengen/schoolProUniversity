<?php

namespace App\Controller;

use App\Entity\SchoolYear;
use App\Entity\School;
use App\Repository\DeductionRepository;
use App\Repository\InstallmentRepository;
use App\Repository\PaymentRepository;
use App\Repository\StudentRepository;
use App\Repository\ExpenseRepository;
use App\Repository\SpecialityClasseRepository;
use App\Repository\RegistrationRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Service\CurrentUserService; 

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
        Request $request = null,
        CurrentUserService $currentUserService,
        ExpenseRepository $expenseRepository
    ): Response
    {
        if ($this->getUser() == null) {
            return $this->redirectToRoute('app_login');
        }
        if (!$currentUserService->hasAdminAccess() && !$currentUserService->hasAccountantAccess()) {
            $this->addFlash('error', 'Accès non autorisé.');
            return $this->redirectToRoute('app_dashboard');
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

                    // $schoolFees = $specialityClasseRepository->getForSchoolAndSchoolYear($schoolId, $schoolYearId);
                    $totalGeneralFees = $specialityClasseRepository->getTotalGeneralFeesForSchoolAndSchoolYear($schoolId, $schoolYearId); 
                }
            }
        }
        
        $expenses = $expenseRepository->getExpensesForSchoolAndYear($schoolId, $schoolYearId);
        $payments = $paymentRepository->getpaymentsForSchoolAndYear($schoolId, $schoolYearId);
        $deductions = $deductionRepository->thisSchoolThisYear($schoolId, $schoolYearId); 
        $installments = $installmentRepository->getSchoolInstallments($schoolId, $schoolYearId);

        // $schoolFeesTotal = array_sum(array_map(static fn($item) => $item->getFees() ?? 0, $schoolFees));
        $totalExpenses = array_sum(array_map(static fn($item) => $item->getAmount() ?? 0, $expenses));
        $paymentsTotal = array_sum(array_map(static fn($item) => $item->getAmount() ?? 0, $payments));
        $deductionsTotal = array_sum(array_map(static fn($item) => $item->getAmount() ?? 0, $deductions));
        $recentPayments = $paymentRepository->getRecentpaymentsForSchoolAndYear($schoolId, $schoolYearId);
        $recentDeductions = $deductionRepository->findBy([], ['date' => 'DESC'], 5);

        return $this->render('management/index.html.twig', [
            'schoolFeesCount' => 0,
            // count($schoolFees), 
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
            'totalExpenses' => $totalExpenses,
        ]);
    }
}