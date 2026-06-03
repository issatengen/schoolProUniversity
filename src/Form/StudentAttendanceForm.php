<?php

namespace App\Form;

use App\Entity\Registration;
use App\Entity\StudentAttendance;
use App\Entity\User;
use App\Entity\Student;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class StudentAttendanceForm extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            // ->add('date')
            // ->add('time')
            // ->add('user', EntityType::class, [
            //     'class' => User::class,
            //     'choice_label' => 'id',
            // ])
            // ->add('registration', EntityType::class, [
            //     'class' => Registration::class,
            //     'expanded' => true,
            //     'multiple' => true,
            //     'choice_label' => function (Registration $registration) {
            //         $student = $registration->getStudent();
            //         return $student ? $student->getStudentName() . ' ' . $student->getStudentLastName() : 'Unknown Student';
            //     },

            // ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => StudentAttendance::class,
        ]);
    }
}
