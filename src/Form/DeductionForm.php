<?php

namespace App\Form;

use App\Entity\Deduction;
use App\Entity\Registration;
use App\Entity\Student;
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
                'query_builder' => function (EntityRepository $er) {
                    return $er->createQueryBuilder('r')
                        ->join('r.student', 'student')
                        ->join('student.classe', 'classe')
                        ->join('student.speciality', 'speciality')
                        ->orderBy('classe.classCode', 'ASC')
                        ->addOrderBy('speciality.specialityCode', 'ASC')
                        ->orderBy('student.studentName', 'ASC')
                        ->addOrderBy('student.studentLastName', 'ASC');
                },
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Deduction::class,
        ]);
    }
}
