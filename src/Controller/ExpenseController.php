<?php

namespace App\Controller;

use App\Entity\Expense;
use App\Form\ExpenseForm;
use App\Entity\School;
use App\Entity\SchoolYear;
use App\Repository\ExpenseRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Service\CurrentUserService;
use PhpOffice\PhpSpreadsheet\Spreadsheet;      // ✅ corrigé
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;       // ✅ déjà bon
use Symfony\Component\HttpFoundation\StreamedResponse;

#[Route('/expense')]
final class ExpenseController extends AbstractController
{
    #[Route(name: 'app_expense_index', methods: ['GET'])]
    public function index(
        ExpenseRepository $expenseRepository,
        Request $request,
        CurrentUserService $currentUserService,
        EntityManagerInterface $entityManager
    ): Response
    {
        if (!$currentUserService->hasAdminAccess() && !$currentUserService->hasAccountantAccess()) {
            $this->addFlash('error', 'Accès non autorisé.');
            return $this->redirectToRoute('app_dashboard');
        }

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
        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');
        if($startDate > $endDate){
            $this->addFlash('error','Invalid date');
            return $this->redirectToRoute('app_expense_index', [], Response::HTTP_SEE_OTHER);
        }

        if($startDate && $endDate){
            $qb = $expenseRepository->createQueryBuilder('e')
                ->where('e.date >= :startDate')
                ->andWhere('e.date <= :endDate')
                ->andWhere('e.school = :school')
                ->andWhere('e.schoolYear = :schoolYear')
                ->setParameter('school', $currentSchool)
                ->setParameter('schoolYear', $currentSchoolYear)
                ->setParameter('startDate', $startDate)
                ->setParameter('endDate', $endDate)
                ->orderBy('e.date', 'DESC');
            $expenses = $qb->getQuery()->getResult();
        }else{
            $expenses = $expenseRepository->findBy(['school' => $currentSchool, 'schoolYear' => $currentSchoolYear], ['date' => 'DESC']);
        }
        return $this->render('expense/index.html.twig', [
            'expenses' => $expenses,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'current_school' => $currentSchool,
            'current_school_year' => $currentSchoolYear,
        ]);
    }

    #[Route('/new', name: 'app_expense_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $expense = new Expense();
        $form = $this->createForm(ExpenseForm::class, $expense);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($expense);
            $entityManager->flush();

            return $this->redirectToRoute('app_expense_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('expense/new.html.twig', [
            'expense' => $expense,
            'form' => $form,
        ]);
    }

    // Export expenses to Excel
    #[Route('/export', name: 'app_expense_export', methods: ['GET'])]
    public function export(ExpenseRepository $expenseRepository, Request $request, CurrentUserService $currentUserService, EntityManagerInterface $entityManager): Response
    {
        if (!$currentUserService->hasAdminAccess() && !$currentUserService->hasAccountantAccess()) {
            $this->addFlash('error', 'Accès non autorisé.');
            return $this->redirectToRoute('app_dashboard');
        }

        $session = $request->getSession();
        $schoolId = $session->get('current_school_id');
        $currentSchool = $entityManager->getRepository(School::class)->find($schoolId);
        $schoolYearId = $session->get('school_year_id');
        if ($schoolYearId) {
            $currentSchoolYear = $entityManager->getRepository(SchoolYear::class)->find($schoolYearId);
        }

        $expenses = $expenseRepository->findBy(['school' => $currentSchool, 'schoolYear' => $currentSchoolYear], ['date' => 'DESC']);
        // the logic to export the expenses to Excel goes here
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        // Set the header row
        $sheet->setCellValue('A1', 'Date');
        $sheet->setCellValue('B1', 'Label');
        $sheet->setCellValue('C1', 'Description');
        $sheet->setCellValue('D1', 'Amount');

        // Populate the data rows
        $row = 2;
        foreach ($expenses as $expense) {
            $sheet->setCellValue('A' . $row, $expense->getDate()->format('d-m-Y'));
            $sheet->setCellValue('B' . $row, $expense->getLabel());
            $sheet->setCellValue('C' . $row, $expense->getDescription());
            $sheet->setCellValue('D' . $row, $expense->getAmount());
            $row++;
        }
        $response = new StreamedResponse(function() use ($spreadsheet) {
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
        });
        $response->headers->set('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        $response->headers->set('Content-Disposition', 'attachment;filename="expenses.xlsx"');
        return $response;
    }


        
    #[Route('/{id}', name: 'app_expense_show', methods: ['GET'])]
    public function show(Expense $expense): Response
    {
        return $this->render('expense/show.html.twig', [
            'expense' => $expense,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_expense_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Expense $expense, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(ExpenseForm::class, $expense);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_expense_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('expense/edit.html.twig', [
            'expense' => $expense,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_expense_delete', methods: ['POST'])]
    public function delete(Request $request, Expense $expense, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$expense->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($expense);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_expense_index', [], Response::HTTP_SEE_OTHER);
    }
}
