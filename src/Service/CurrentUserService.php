<?php

namespace App\Service;

use App\Entity\School;
use App\Entity\SchoolYear;
use App\Entity\User;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\SecurityBundle\Security; // ✅ Changer ici
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\HttpFoundation\Session\SessionInterface;

class CurrentUserService
{
    private Security $security;
    private RequestStack $requestStack;
    private EntityManagerInterface $entityManager;
    private UserRepository $userRepository;

    public function __construct(
        Security $security,
        RequestStack $requestStack,
        EntityManagerInterface $entityManager,
        UserRepository $userRepository
    ) {
        $this->security = $security;
        $this->requestStack = $requestStack;
        $this->entityManager = $entityManager;
        $this->userRepository = $userRepository;
    }

    private function getSession(): SessionInterface
    {
        return $this->requestStack->getSession();
    }

    public function getCurrentUser(): ?User
    {
        return $this->security->getUser();
    }

    public function getCurrentUserId(): ?int
    {
        $user = $this->getCurrentUser();
        return $user ? $user->getId() : null;
    }

    public function getSchoolIdFromSession(): ?int
    {
        return $this->getSession()->get('current_school_id');
    }

    public function getSchoolYearIdFromSession(): ?int
    {
        return $this->getSession()->get('school_year_id');
    }

    public function getCurrentSchool(): ?School
    {
        $schoolId = $this->getSchoolIdFromSession();
        if (!$schoolId) {
            return null;
        }

        return $this->entityManager->getRepository(School::class)->find($schoolId);
    }

    public function getCurrentSchoolYear(): ?SchoolYear
    {
        $schoolYearId = $this->getSchoolYearIdFromSession();
        if (!$schoolYearId) {
            return null;
        }

        return $this->entityManager->getRepository(SchoolYear::class)->find($schoolYearId);
    }

    public function getContext(): array
    {
        $schoolId = $this->getSchoolIdFromSession();
        $schoolYearId = $this->getSchoolYearIdFromSession();

        $school = null;
        $schoolYear = null;

        if ($schoolId) {
            $school = $this->entityManager->getRepository(School::class)->find($schoolId);
        }

        if ($schoolYearId) {
            $schoolYear = $this->entityManager->getRepository(SchoolYear::class)->find($schoolYearId);
        }

        return [
            'schoolId' => $schoolId,
            'school' => $school,
            'schoolYearId' => $schoolYearId,
            'schoolYear' => $schoolYear,
        ];
    }

    public function getCurrentUserRoles(): array
    {
        $userId = $this->getCurrentUserId();
        $schoolId = $this->getSchoolIdFromSession();

        if (!$userId || !$schoolId) {
            return [];
        }

        return $this->userRepository->getRolesForSchool($userId, $schoolId); 
    }

    public function hasRole(array|string $roles): bool
    {
        $userRoles = $this->getCurrentUserRoles();

        if (is_string($roles)) {
            return in_array($roles, $userRoles);
        }

        return !empty(array_intersect($userRoles, $roles));
    }

    public function isAdmin(): bool
    {
        $allowedRoles = ['ADMIN', 'SUPERADMIN', 'ROLE_ADMIN', 'ROLE_SUPERADMIN', 'PROMO','PROMOTEUR', 'ROLE_PROMO'];
        return $this->hasRole($allowedRoles);
    }

    public function isDean(): bool
    {
        return $this->hasRole(['DEAN', 'CORDO', 'COORDO', 'CORDONATEUR', 'COORDONATEUR']);
    }

    public function isTeacher(): bool
    {
        return $this->hasRole(['TEACHER', 'ROLE_TEACHER', 'ENSEIGNANT','ROLE_ENSEIGNANT']);
    }

    public function isStudent(): bool
    {
        return $this->hasRole(['STUDENT', 'ROLE_STUDENT']);
    }
    public function isAccountant(): bool
    {
        return $this->hasRole(['ACCOUNTANT', 'ROLE_ACOUNTANT', 'COMPTABLE', 'BURSAR', 'INTENDANT']);
    }

    public function hasValidRole(): bool
    {
        return !empty($this->getCurrentUserRoles());
    }

    public function hasAdminAccess(): bool
    {
        if (!$this->getCurrentUser()) {
            return false;
        }

        $context = $this->getContext();
        if (!$context['schoolId']) {
            return false;
        }

        return $this->isAdmin();
    }

    public function hasDeanAccess(): bool
    {
        if (!$this->getCurrentUser()) {
            return false;
        }

        $context = $this->getContext();
        if (!$context['schoolId']) {
            return false;
        }

        return $this->isDean();
    }

    public function hasAccountantAccess(): bool
    {
        if (!$this->getCurrentUser()) {
            return false;
        }

        $context = $this->getContext();
        if (!$context['schoolId']) {
            return false;
        }

        return $this->isAccountant();
    }

    public function hasStudentAccess(): bool
    {
        if (!$this->getCurrentUser()) {
            return false;
        }

        $context = $this->getContext();
        if (!$context['schoolId']) {
            return false;
        }

        return $this->isStudent();
    }

    public function hasTeacherAccess(): bool
    {
        if (!$this->getCurrentUser()) {
            return false;
        }

        $context = $this->getContext();
        if (!$context['schoolId']) {
            return false;
        }

        return $this->isTeacher();
    }

    public function getCurrentStudent(): ?\App\Entity\Student
    {
        $user = $this->getCurrentUser();
        if (!$user) {
            return null;
        }

        return $user->getStudent();
    }

    public function getContextWithRoles(): array
    {
        $context = $this->getContext();
        $roles = $this->getCurrentUserRoles();

        return array_merge($context, [
            'roles' => $roles,
            'isAdmin' => $this->isAdmin(),
            'isAccountant' => $this->isAccountant(),
            'isDean' => $this->isDean(),
            'isTeacher' => $this->isTeacher(),
            'isStudent' => $this->isStudent(),
            'hasRoles' => !empty($roles),
        ]);
    }
}