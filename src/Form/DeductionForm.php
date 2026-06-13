<?php

namespace App\Form;

use App\Entity\Deduction;
use App\Entity\Registration;
use App\Entity\Student;
use App\Entity\School;
use App\Entity\SchoolYear;
use Doctrine\ORM\EntityRepository;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class DeductionForm extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('date')
            ->add('amount')
            ->add('description')
            ->add('registration', EntityType::class, [
                'class' => Registration::class,
                'choice_label' => function (Registration $registration) {
                    $student = $registration->getStudent();
                    if (!$student) {
                        return 'Unknown student';
                    }
                    return $student->getStudentName() . ' ' . $student->getStudentLastName();
                },
                'multiple' => true,
                'expanded' => true,
                'query_builder' => function (EntityRepository $er) use ($options) {
                    $qb = $er->createQueryBuilder('r')
                        ->join('r.student', 's')
                        ->join('s.classe', 'c')
                        ->join('c.school', 'sc')
                        ->join('r.schoolYear', 'sy');
                    
                    if (isset($options['school_id']) && $options['school_id']) {
                        $qb->andWhere('sc.id = :schoolId')
                           ->setParameter('schoolId', $options['school_id']);
                    }
                    
                    if (isset($options['school_year_id']) && $options['school_year_id']) {
                        $qb->andWhere('sy.id = :schoolYearId')
                           ->setParameter('schoolYearId', $options['school_year_id']);
                    }
                    
                    return $qb->orderBy('c.classCode', 'ASC')
                              ->addOrderBy('s.studentName', 'ASC')
                              ->addOrderBy('s.studentLastName', 'ASC');
                },
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Deduction::class,
            'school_id' => null,
            'school_year_id' => null,
        ]);
    }
}