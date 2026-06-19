<?php

namespace App\Form;

use App\Entity\Registration;
use App\Entity\StudentAttendance;
use App\Entity\User;
use App\Entity\Student;
use App\Entity\Subject;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use App\Repository\SubjectRepository;

class StudentAttendanceForm extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $user = $options['user'] ?? null;
        $showAll = $options['show_all_subjects'] ?? false;
        $builder
            ->add('subject', EntityType::class, [
                'class' => Subject::class,
                'choice_label' => 'subjectLabel',
                'query_builder' => function (SubjectRepository $er) use ($user, $showAll) {
                    $qb = $er->createQueryBuilder('s');
                    if ($showAll || $user === null) {
                        return $qb->orderBy('s.subjectLabel', 'ASC');
                    }
                    // subjects linked to the user via ManyToMany 'subjct'
                    return $qb->join('s.user', 'u')
                        ->andWhere('u.id = :uid')
                        ->setParameter('uid', $user->getId())
                        ->orderBy('s.subjectLabel', 'ASC');
                }
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => StudentAttendance::class,
        ]);
    }
}
