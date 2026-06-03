<?php

namespace App\Form;

use App\Entity\Speciality;
use App\Entity\Classe;
use App\Entity\Level;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class SpecialityForm extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('specialityCode')
            ->add('specialityLabel')
            ->add('class', EntityType::class, [
                'class' => Classe::class,
                'choice_label' => 'classCode',
                'multiple' => true,
                'expanded' => true,
            ])
            ->add('level', EntityType::class, [
                'class' => Level::class,
                'choice_label' => 'label',
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Speciality::class,
        ]);
    }
}
