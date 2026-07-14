<?php

namespace App\Controller;

use App\Entity\Student;
use App\Service\CurrentUserService;
//use App\Service\MailService;
use App\Repository\SpecialityClasseRepository;
use App\Repository\InstallmentRepository;
use App\Repository\RegistrationRepository;
use App\Entity\PaymentReason;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;
use Symfony\Component\Mime\Address;
use App\Entity\Payment;
use App\Entity\Speciality;
use App\Entity\School;
use App\Entity\Level;
use App\Entity\SchoolYear;
use App\Form\PaymentForm;
use App\Repository\PaymentRepository;
use App\Entity\Registration;
use App\Entity\Installment;
use App\Entity\Classe;
use App\Entity\SpecialityClasse;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Uid\Uuid;
use Symfony\Contracts\HttpClient\HttpClientInterface;

#[Route('/payments')]
final class PaymentController extends AbstractController
{
    #[Route(name: 'app_payment_index', methods: ['GET', 'POST'])]
    public function index(
        EntityManagerInterface $entityManager,
        PaymentRepository $paymentRepository,
        Request $request,
        CurrentUserService $currentUserService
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
            return $this->redirectToRoute('app_payment_index', [], Response::HTTP_SEE_OTHER);
        }

        $payments = [];

        if ($startDate && $endDate) {
            // ✅ Utiliser QueryBuilder pour un intervalle de dates
            $payments = $paymentRepository->createQueryBuilder('p')
                ->join('p.registration', 'r')
                ->join('r.student', 's')
                ->join('s.classe', 'c')
                ->join('c.school', 'sc')
                ->join('r.schoolYear', 'sy')
                ->where('sc.id = :schoolId')
                ->andWhere('sy.id = :schoolYearId')
                ->andWhere('p.date BETWEEN :start AND :end')
                ->setParameter('schoolId', $schoolId)
                ->setParameter('schoolYearId', $schoolYearId)
                ->setParameter('start', new \DateTime($startDate))
                ->setParameter('end', new \DateTime($endDate))
                ->orderBy('p.date', 'DESC')
                ->getQuery()
                ->getResult();
        } else {
            $payments = $paymentRepository->getpaymentsForSchoolAndYear($schoolId, $schoolYearId);
        }

        return $this->render('payment/index.html.twig', [
            'payments' => $payments,
            'classes' => $entityManager->getRepository(Classe::class)->findAll(),
            'start_date' => $startDate,  // ✅ Pour conserver la valeur dans le formulaire
            'end_date' => $endDate,
            'currentSchoolYearLabel' => $currentSchoolYearLabel ?? 'N/A',
            'current_school' => $currentSchool,
        ]);
    }

    #[Route('/new', name: 'app_payment_new', methods: ['GET', 'POST'])]
    public function new(
        Request $request,
        EntityManagerInterface $entityManager,
        RegistrationRepository $registrationRepository,
        CurrentUserService $currentUserService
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
        $payment = new Payment();
        $form = $this->createForm(PaymentForm::class, $payment);
        $form->handleRequest($request);

        $registration = $request->request->get('registration');
        if ($registration) {
            $registrationEntity = $entityManager->getRepository(Registration::class)->find($registration);
            if ($registrationEntity) {
                $payment->addRegistration($registrationEntity);
            }
        }

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($payment);
            $entityManager->flush();

            return $this->redirectToRoute('app_payment_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('payment/new.html.twig', [
            'payment' => $payment,
            'form' => $form,
            'registrations' => $registrationRepository->findRegistrationsForSchoolAndYear($schoolId, $schoolYearId),
            'currentSchoolYearLabel' => $currentSchoolYearLabel ?? 'N/A',
            'current_school' => $currentSchool,
        ]);
    }

    #[Route('/{id}', name: 'app_payment_show', methods: ['GET'])]
    public function show(
        Payment $payment,
        Request $request,
        EntityManagerInterface $entityManager,
    ): Response
    {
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
        return $this->render('payment/show.html.twig', [
            'payment' => $payment,
            'currentSchoolYearLabel' => $currentSchoolYearLabel ?? 'N/A',
            'current_school' => $currentSchool,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_payment_edit', methods: ['GET', 'POST'])]
    public function edit(
        Request $request,
        Payment $payment,
        EntityManagerInterface $entityManager,
        RegistrationRepository $registrationRepository,
        CurrentUserService $currentUserService
    ): Response
    {
        if (!$currentUserService->hasAccountantAccess()) {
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
        $form = $this->createForm(PaymentForm::class, $payment);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_payment_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('payment/edit.html.twig', [
            'payment' => $payment,
            'form' => $form,
            'registrations' => $registrationRepository->findRegistrationsForSchoolAndYear($schoolId, $schoolYearId),
            'currentSchoolYearLabel' => $currentSchoolYearLabel ?? 'N/A',
            'current_school' => $currentSchool,
        ]);
    }

    #[Route('/{id}', name: 'app_payment_delete', methods: ['POST'])]
    public function delete(
        Request $request,
        Payment $payment,
        EntityManagerInterface $entityManager,
        CurrentUserService $currentUserService
    ): Response
    {
        if (!$currentUserService->hasAccountantAccess() && !$currentUserService->hasAdminAccess()) {
            $this->addFlash('error', 'Accès non autorisé.');
            return $this->redirectToRoute('app_dashboard');
        }
        if ($this->isCsrfTokenValid('delete'.$payment->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($payment);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_payment_index', [], Response::HTTP_SEE_OTHER);
    }
    #[Route('/view/{id}', name: 'app_payment_view', methods: ['GET'])]
    public function view(
        $id,
        EntityManagerInterface $entityManager,
        Request $request,
        InstallmentRepository $installmentRepository,
        SpecialityClasseRepository $specialityClasseRepository,
        CurrentUserService $currentUserService,
    ): Response
    {
        $registration = $entityManager->getRepository(Registration::class)->find($id);

        if (!$registration) {
            throw $this->createNotFoundException('Registration not found');
        }

        $registrationId = $registration->getId();
        $session = $request->getSession();
        $schoolYearId = $session->get('school_year_id');
        $schoolId = $session->get('current_school_id');

        $school = $entityManager->getRepository(School::class)->find($schoolId);
        $schoolYear = $entityManager->getRepository(SchoolYear::class)->find($schoolYearId);

        // All payments for this registration
        $payments = $entityManager->createQuery('
            SELECT p FROM App\Entity\Payment p 
            JOIN p.registration r 
            JOIN r.student st
            JOIN st.classe c
            JOIN r.schoolYear sy
            JOIN c.school sc
            WHERE r.id = :regId
            AND sc.id = :school
            AND sy.id = :schoolYear
        ')
            ->setParameter('regId', $registrationId)
            ->setParameter('school', $school)
            ->setParameter('schoolYear', $schoolYear)
            ->getResult();


        // All deductions for this registration
        $deductions = $entityManager->createQuery('
            SELECT d FROM App\Entity\Deduction d 
            JOIN d.registration r 
            JOIN r.student st
            JOIN st.classe c
            JOIN r.schoolYear sy
            JOIN c.school sc
            WHERE r.id = :regId
            AND sc.id = :school
            AND sy.id = :schoolYear
        ')
            ->setParameter('regId', $registrationId)
            ->setParameter('school', $school)
            ->setParameter('schoolYear', $schoolYear)
            ->getResult();

        // Total paid for this registration
        $totalPaid = (float) $entityManager->createQuery('
            SELECT SUM(p.amount) 
            FROM App\Entity\Payment p 
            JOIN p.registration r 
            JOIN r.student st
            JOIN st.classe c
            JOIN r.schoolYear sy
            JOIN c.school sc
            WHERE r.id = :regId
            AND sc.id = :school
            AND sy.id = :schoolYear
        ')
            ->setParameter('regId', $registrationId)
            ->setParameter('school', $school)
            ->setParameter('schoolYear', $schoolYear)
            ->getSingleScalarResult();

        $student = $registration->getStudent();
        $classe = $student->getClasse();
        $speciality = $student->getSpeciality();
        $level = $speciality->getLevel();
        $specialityId = $speciality->getId();
        $levelId = $level->getId();


        $fees = $specialityClasseRepository->getStudentSpecialityFees($specialityId,$levelId,$school->getId(),$schoolYear->getId());

        // Find the specific fee record for this student's speciality and level
        $specialityClasse = $entityManager->getRepository(SpecialityClasse::class)->findOneBy([
            'level' => $levelId,
            'speciality' => $specialityId
        ]);
        if (!$specialityClasse) {
            // Aucune combinaison trouvée
            $installments = [];
        } else {
            $installments = $installmentRepository->getInstallments($specialityClasse->getId(), $school->getId(), $schoolYear->getId());
        }


        // Financial calculations
        $totalDeductions = array_reduce($deductions, fn($carry, $item) => $carry + ($item->getAmount() ?? 0), 0);
        $payable = $fees - $totalDeductions;
        $balance = $payable - $totalPaid;

        return $this->render('payment/view.html.twig', [
            'payments' => $payments,
            'totalPaid' => $totalPaid,
            'totalDeductions' => $totalDeductions,
            'registration' => $registration,
            'fees' => $fees,
            'specialityClass' => $specialityClasse,
            'balance' => $balance,
            'installments' => $installments,
            'deductions' => $deductions,
            'student' => $student
        ]);
    }
    #[Route('/new/{id}', name: 'app_payment_newPayment', methods: ['GET', 'POST'])]
    public function newPayment(
        $id,
        Request $request,
        EntityManagerInterface $entityManager,
        CurrentUserService $currentUserService,
        MailerInterface $mailer,
//        MailService $mailService
    ): Response
    {
        if (!$currentUserService->hasAdminAccess() && !$currentUserService->hasAccountantAccess()) {
            $this->addFlash('error', 'Accès non autorisé.');
            return $this->redirectToRoute('app_dashboard');
        }

        $session = $request->getSession();
        $schoolYearId = $session->get('school_year_id');
        $schoolId = $session->get('current_school_id');

        $school = $entityManager->getRepository(School::class)->find($schoolId);
        $schoolYear = $entityManager->getRepository(SchoolYear::class)->find($schoolYearId);

        $schoolName = $school->getName();
        $schoolCode = $school->getCode();
        $schoolYearLabel = $schoolYear->getSchoolYearLabel();
        $schoolEmail = $school->getEmail();

        $registration = $entityManager->getRepository(Registration::class)->find($id);

        if (!$registration) {
            throw $this->createNotFoundException('Registration not found');
        }

        $studentId = $registration->getStudent();

        $studentInfo = $entityManager->getRepository(Student::class)->find($studentId);

        $studentName = $studentInfo->getStudentName() .' '. $studentInfo->getStudentLastName();
        $studentMatricule = $studentInfo->getMatricule();

        $payment = new Payment();
        $form = $this->createForm(PaymentForm::class, $payment);
        $form->handleRequest($request);

        // dd($_ENV['MAILER_DSN'], $_ENV['MAILER_FROM_EMAIL'], $_ENV['MAILER_FROM_NAME'],);
        

        if ($form->isSubmitted() && $form->isValid()) {
            $recipient = $request->request->get('email');
            $payment->addRegistration($registration);
            $entityManager->persist($payment);
            $entityManager->flush();

            try {
                $amount = number_format($payment->getAmount(), 2, ',', ' '); // adjust getter name to match your entity
                $paymentDate = $payment->getDate() ? $payment->getDate()->format('d/m/Y') : 'Non définie';

                $htmlBody = <<<HTML
                    <!DOCTYPE html>
                    <html lang="fr">
                    <head>
                        <meta charset="UTF-8">
                        <meta name="viewport" content="width=device-width, initial-scale=1.0">
                    </head>
                    <body style="margin:0; padding:0; background-color:#f4f5f7; font-family: Arial, Helvetica, sans-serif;">
                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#f4f5f7; padding: 30px 0;">
                            <tr>
                                <td align="center">
                                    <table role="presentation" width="600" cellpadding="0" cellspacing="0" style="background-color:#ffffff; border-radius:8px; overflow:hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.06);">
                    
                                        <!-- Header -->
                                        <tr>
                                            <td style="background-color:#1e3a8a; padding:28px 40px;">
                                                <table role="presentation" width="100%">
                                                    <tr>
                                                        <td style="color:#ffffff; font-size:20px; font-weight:bold;">
                                                            {$schoolName}
                                                        </td>
                                                        <td style="color:#c7d2fe; font-size:13px; font-weight: bold">
                                                            Année scolaire {$schoolYearLabel}
                                                        </td>
                                                        <td align="right" style="color:#c7d2fe; font-size:13px;">
                                                            Confirmation de paiement
                                                        </td>
                                                    </tr>
                                                </table>
                                            </td>
                                        </tr>
                    
                                        <!-- Success banner -->
                                        <tr>
                                            <td style="padding:32px 40px 0 40px;">
                                                <table role="presentation" width="100%" style="background-color:#ecfdf5; border-left:4px solid #10b981; border-radius:4px;">
                                                    <tr>
                                                        <td style="padding:16px 20px; color:#065f46; font-size:14px;">
                                                            ✅ &nbsp;Votre paiement a été enregistré avec succès.
                                                        </td>
                                                    </tr>
                                                </table>
                                            </td>
                                        </tr>
                    
                                        <!-- Amount block -->
                                        <tr>
                                            <td style="padding:32px 40px 8px 40px; text-align:center;">
                                                <p style="margin:0; color:#6b7280; font-size:13px; text-transform:uppercase; letter-spacing:0.5px;">
                                                    Montant payé
                                                </p>
                                                <p style="margin:8px 0 0 0; color:#111827; font-size:36px; font-weight:bold;">
                                                    {$amount} FCFA
                                                </p>
                                            </td>
                                        </tr>
                    
                                        <!-- Details table -->
                                        <tr>
                                            <td style="padding:24px 40px 8px 40px;">
                                                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;">
                                                    <tr>
                                                        <td style="padding:12px 0; border-bottom:1px solid #e5e7eb; color:#6b7280; font-size:14px;">Inscription</td>
                                                        <td style="padding:12px 0; border-bottom:1px solid #e5e7eb; color:#111827; font-size:14px; text-align:right; font-weight:600;">
                                                            {$studentName} <br> <span style="font-size: 11px">{$studentMatricule}</span>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td style="padding:12px 0; border-bottom:1px solid #e5e7eb; color:#6b7280; font-size:14px;">Date du paiement</td>
                                                        <td style="padding:12px 0; border-bottom:1px solid #e5e7eb; color:#111827; font-size:14px; text-align:right; font-weight:600;">{$paymentDate}</td>
                                                    </tr>
                                                    <tr>
                                                        <td style="padding:12px 0; color:#6b7280; font-size:14px;">Statut</td>
                                                        <td style="padding:12px 0; text-align:right;">
                                                            <span style="background-color:#d1fae5; color:#065f46; padding:4px 12px; border-radius:12px; font-size:12px; font-weight:bold;">CONFIRMÉ</span>
                                                        </td>
                                                    </tr>
                                                </table>
                                            </td>
                                        </tr>
                    
                                        <!-- Footer -->
                                        <tr>
                                            <td style="padding:32px 40px 40px 40px;">
                                                <p style="margin:0; color:#9ca3af; font-size:12px; line-height:1.6;">
                                                    Ceci est un message automatique, merci de ne pas y répondre directement.
                                                    Pour toute question, contactez notre équipe support.
                                                </p>
                                            </td>
                                        </tr>
                    
                                    </table>
                    
                                    <p style="margin:20px 0 0 0; color:#9ca3af; font-size:12px;">
                                        © {$paymentDate} LogixSP — Tous droits réservés.
                                    </p>
                                </td>
                            </tr>
                        </table>
                    </body>
                    </html>
                HTML;
                $email = (new Email())
                    ->from(new Address($schoolEmail, $schoolCode))
                    ->to($recipient)
                    ->subject($schoolCode.' Payment')
                    ->html($htmlBody);

                $mailer->send($email);

                $this->addFlash('success', 'Paiement enregistré avec succès et envoyé au parent par mail');
            } catch (TransportExceptionInterface $e) {
                $this->addFlash('error', 'Erreur SMTP : ' . $e->getMessage());
            } catch (\Throwable $e) {
                $this->addFlash('error', 'Erreur : ' . $e->getMessage());
            }

            return $this->redirectToRoute('app_payment_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('payment/newPayment.html.twig', [
            'payment' => $payment,
            'form' => $form,
            'registration' => $registration,
        ]);

    }
    #[Route('/viewbyclass/{specialityCode}/{levelId}', name: 'app_payment_by_class', methods: ['POST', 'GET'])]
    public function viewByClass(
        Request $request,
        EntityManagerInterface $entityManager,
        $specialityCode,
        $levelId,
        CurrentUserService $currentUserService
    ): Response
    {
        if (!$currentUserService->hasAccountantAccess() && !$currentUserService->hasAdminAccess()) {
            $this->addFlash('error', 'Accès non autorisé.');
            return $this->redirectToRoute('app_dashboard');
        }
        $context = $currentUserService->getContext();
        $school = $context['school'];
        $schoolYear = $context['schoolYear'];
        $specialityId = $entityManager->getRepository(Speciality::class)->findOneBy(['specialityCode' => $specialityCode]);
        $level = $entityManager->getRepository(Level::class)->find($levelId);
        if (!$specialityId && !$level) {
            throw $this->createNotFoundException('Erreur de paramètres');
        }

        $payments = $entityManager->createQuery('
            SELECT 
                s.id as studentId,
                CONCAT(s.studentName, \' \', s.studentLastName) as studentName,
                s.status as status,
                s.matricule as matricule,
                sp.specialityCode as specialityCode,
                COALESCE(SUM(p.amount), 0) as totalPaid,
                scf.fees as totalFees
            FROM App\Entity\Student s
            JOIN s.classe c
            JOIN c.school sch              -- ✅ sch pour School
            LEFT JOIN s.speciality sp
            LEFT JOIN sp.level l
            LEFT JOIN s.registrations r
            LEFT JOIN r.schoolYear sy
            LEFT JOIN r.payments p
            LEFT JOIN App\Entity\SpecialityClasse scf WITH scf.classe = c AND scf.speciality = sp
            WHERE sp.id = :specialityId
            AND l.id = :level
            AND sch.id = :school
            AND sy.id = :schoolYear
            GROUP BY s.id, s.studentName, s.matricule, sp.specialityCode, scf.fees
            ORDER BY sp.specialityCode ASC, s.studentName ASC
        ')
            ->setParameter('specialityId', $specialityId)
            ->setParameter('level', $level)
            ->setParameter('school', $school)
            ->setParameter('schoolYear', $schoolYear)
            ->getResult();


        // Calculer les totaux
        $totalFees = 0;
        $totalPaid = 0;
        foreach ($payments as $payment) {
            $totalFees += $payment['totalFees'];
            $totalPaid += $payment['totalPaid'];
        }

        return $this->render('payment/view_by_class.html.twig', [
            'payments' => $payments,
            'totalFees' => $totalFees,
            'totalPaid' => $totalPaid,
            'speciality' => $specialityId,
            'balance' => $totalFees - $totalPaid,
        ]);
    }
    #[Route('/printPayment/{id}/{registrationId}', name: 'app_print_payment', methods: ['GET', 'POST'])]
    public function printPayment(
        Request $request,
        EntityManagerInterface $entityManager,
        int $id,
        int $registrationId,
        CurrentUserService $currentUserService
    ): Response
    {
        if (!$currentUserService->hasAccountantAccess() && !$currentUserService->hasAdminAccess()) {
            $this->addFlash('error', 'Accès non autorisé.');
            return $this->redirectToRoute('app_dashboard');
        }
        $payment = $entityManager->getRepository(Payment::class)->find($id);

        if (!$payment) {
            throw $this->createNotFoundException('Paiement non trouvé avec l\'ID: ' . $id);
        }

        $registration = $entityManager->getRepository(Registration::class)->find($registrationId);

        if (!$registration) {
            throw $this->createNotFoundException('Registration non trouvée avec l\'ID: ' . $registrationId);
        }

        $student = $registration->getStudent();

        return $this->render('payment/print_payment.html.twig', [
            'payment' => $payment,
            'registration' => $registration,
            'student' => $student
        ]);
    }

    #[Route('/newMomoPay', name: 'app_payment_momo_pay', methods: ['GET', 'POST'])]
    public function momoPay(
        Request $request,
        EntityManagerInterface $entityManager,
        int $id,
        int $registrationId,
        CurrentUserService $currentUserService
    ):Response
    {}

    // ================= ÉTAPE 3 : Initier le paiement MoMo =================
    #[Route('/newMomoPay/{registrationId}/initier', name: 'app_student_payment_initiate', methods: ['POST'])]
    public function initiate(
        int $registrationId,
        Request $request,
        EntityManagerInterface $entityManager,
        HttpClientInterface $httpClient
    ): Response {
        $matricule = $request->getSession()->get('student_matricule');

        if (!$matricule) {
            return $this->redirectToRoute('app_student_login');
        }

        $registration = $entityManager->getRepository(Registration::class)->find($registrationId);

        if (!$registration || $registration->getStudent()->getMatricule() !== $matricule) {
            throw $this->createAccessDeniedException('Accès non autorisé à cette inscription.');
        }

        $totalPaid = array_sum(array_map(
            fn(Payment $p) => $p->getAmount(),
            $registration->getPayments()->toArray()
        ));
        $amountDue = $registration->getTotalAmount() - $totalPaid;

        if ($amountDue <= 0) {
            $this->addFlash('info', 'Cette inscription est déjà entièrement payée.');
            return $this->redirectToRoute('app_student_dashboard');
        }

        $phone = trim((string) $request->request->get('phone'));

        if (empty($phone) || !preg_match('/^237[6-9]\d{8}$/', $phone)) {
            $this->addFlash('error', 'Veuillez saisir un numéro Mobile Money valide (format : 237XXXXXXXXX).');
            return $this->redirectToRoute('app_student_dashboard');
        }

        try {
            $subscriptionKey = $_ENV['MOMO_SUBSCRIPTION_KEY'];
            $userId = $_ENV['MOMO_USER_ID'];
            $apiKey = $_ENV['MOMO_API_KEY'];
            $baseUrl = $_ENV['MOMO_BASE_URL'];
            $environment = $_ENV['MOMO_ENVIRONMENT'];
            $currency = $_ENV['MOMO_CURRENCY'];

            // --- Token ---
            $tokenResponse = $httpClient->request('POST', "https://{$baseUrl}/collection/token/", [
                'headers' => [
                    'Ocp-Apim-Subscription-Key' => $subscriptionKey,
                    'Content-Type' => 'application/json',
                ],
                'auth_basic' => [$userId, $apiKey],
                'body' => '{}',
            ]);

            $accessToken = $tokenResponse->toArray()['access_token'];

            // --- RequestToPay ---
            $referenceId = Uuid::v4()->toRfc4122();

            $httpClient->request('POST', "https://{$baseUrl}/collection/v1_0/requesttopay", [
                'headers' => [
                    'Authorization' => "Bearer {$accessToken}",
                    'X-Reference-Id' => $referenceId,
                    'X-Target-Environment' => $environment,
                    'Ocp-Apim-Subscription-Key' => $subscriptionKey,
                    'Content-Type' => 'application/json',
                ],
                'json' => [
                    'amount' => (string) $amountDue,
                    'currency' => $currency,
                    'externalId' => (string) $registration->getId(),
                    'payer' => [
                        'partyIdType' => 'MSISDN',
                        'partyId' => $phone,
                    ],
                    'payerMessage' => 'Paiement scolarité LogixSP',
                    'payeeNote' => 'Matricule ' . $matricule,
                ],
            ]);

            // On garde les infos en session le temps de la confirmation asynchrone
            $request->getSession()->set('momo_pending_' . $referenceId, [
                'registrationId' => $registration->getId(),
                'amount' => $amountDue,
            ]);

            return $this->redirectToRoute('app_student_payment_waiting', ['referenceId' => $referenceId]);

        } catch (\Throwable $e) {
            $this->addFlash('error', "Erreur lors de l'initiation du paiement : " . $e->getMessage());
            return $this->redirectToRoute('app_student_dashboard');
        }
    }

}
