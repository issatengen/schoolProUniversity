<?php

namespace App\Form;

use App\Entity\Subject;
use App\Entity\Classe;
use App\Entity\Speciality;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class SubjectForm extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('subjectCode')
            ->add('subjectLabel')
            ->add('hours')
            ->add('startDate')
            ->add('endDate')
            ->add('hourlyRate')
            ->add('hoursPerWeek')
            ->add('subjectDescription', TextareaType::class)
            ->add('coefficient')
            ->add('classe', EntityType::class, [
                'class' => Classe::class,
                'choice_label' => 'classLabel',
                'placeholder' => 'Select a class',
                'required' => false,
                'multiple' => True,
                'expanded' => True,
            ])
            // ->add('speciality', EntityType::class, [
            //     'class' => Speciality::class,
            //     'choice_label' => 'specialityLabel',
            //     'placeholder' => 'Select a specialty class',
            //     'required' => false,
            //     'multiple' => false,
            //     'expanded' => True,
            // ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Subject::class,
        ]);
    }
}
