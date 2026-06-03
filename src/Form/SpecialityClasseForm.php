<?php

namespace App\Form;

use App\Entity\Classe;
use App\Entity\Installment;
use App\Entity\Speciality;
use App\Entity\Level;
use App\Entity\SpecialityClasse;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class SpecialityClasseForm extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('fees')
            ->add('code')
            ->add('level', EntityType::class, [
                'class' => Speciality::class,
                'choice_label' => 'level.label',
            ])
            ->add('speciality', EntityType::class, [
                'class' => Speciality::class,
                'choice_label' => 'specialityCode',
            ])
            ->add('classe', EntityType::class, [
                'class' => Classe::class,
                'choice_label' => 'classLabel',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => SpecialityClasse::class,
        ]);
    }
}
