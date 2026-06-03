<?php

namespace App\Controller;

use App\Entity\SchoolYear;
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
        
        if ($request) {
            $session = $request->getSession();
            $schoolYearId = $session->get('school_year_id');
            
            if ($schoolYearId) {
                $currentSchoolYear = $entityManager->getRepository(SchoolYear::class)->find($schoolYearId);
                
                if ($currentSchoolYear) {
                    $currentSchoolYearLabel = $currentSchoolYear->getSchoolYearLabel();
                    $totalStudents = $studentRepository->countStudent($currentSchoolYear->getId());
                    $totalRegistrations = $registrationRepository->countRegistrations($currentSchoolYear->getId());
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
        
        $schoolFees = $specialityClasseRepository->findAll();
        $payments = $paymentRepository->findAll();
        $deductions = $deductionRepository->findAll();
        $installments = $installmentRepository->findAll();
        $totalGeneralFees = $specialityClasseRepository->getTotalGeneralFees(); 

        $schoolFeesTotal = array_sum(array_map(static fn($item) => $item->getFees() ?? 0, $schoolFees));
        $paymentsTotal = array_sum(array_map(static fn($item) => $item->getAmount() ?? 0, $payments));
        $deductionsTotal = array_sum(array_map(static fn($item) => $item->getAmount() ?? 0, $deductions));
        $recentPayments = $paymentRepository->findBy([], ['date' => 'DESC'], 5);
        $recentDeductions = $deductionRepository->findBy([], ['date' => 'DESC'], 5);

        return $this->render('management/index.html.twig', [
            'controller_name' => 'ManagementController',
            'schoolFeesCount' => count($schoolFees), 
            'schoolFeesTotal' => $schoolFeesTotal,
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
        ]);
    }
}