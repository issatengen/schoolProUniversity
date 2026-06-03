<?php

namespace App\Twig;

use App\Entity\Subject;
use App\Entity\Speciality;
use Doctrine\ORM\EntityManagerInterface;
use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;

class AppExtension extends AbstractExtension
{
    private $entityManager;

    public function __construct(EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
    }

    public function getFunctions(): array
    {
        return [
            new TwigFunction('getRelevantSubjectGroup', [$this, 'getRelevantSubjectGroup']),
        ];
    }

    public function getRelevantSubjectGroup(Subject $subject, ?Speciality $studentSpeciality): ?array
    {
        $groups = $subject->getSubjectGroups();

        if (!$groups || $groups->isEmpty()) {
            return null;
        }

        // 1. Chercher un groupe qui contient la spécialité de l'étudiant
        foreach ($groups as $group) {
            $groupSpecialities = $group->getSpeciality();
            if ($groupSpecialities && $studentSpeciality && $groupSpecialities->contains($studentSpeciality)) {
                return [
                    'id' => $group->getId(),
                    'label' => $group->getLabel(),
                ];
            }
        }

        // 2. Chercher un groupe sans spécialités spécifiques
        foreach ($groups as $group) {
            $groupSpecialities = $group->getSpeciality();
            if (!$groupSpecialities || $groupSpecialities->isEmpty()) {
                return [
                    'id' => $group->getId(),
                    'label' => $group->getLabel(),
                ];
            }
        }

        // 3. Retourner le premier groupe
        $firstGroup = $groups->first();
        return [
            'id' => $firstGroup->getId(),
            'label' => $firstGroup->getLabel(),
        ];
    }
}