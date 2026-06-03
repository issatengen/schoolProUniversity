<?php

namespace App\Form;

use App\Entity\Installment;
use App\Entity\SpecialityClasse;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class InstallmentForm extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('code')
            ->add('label')
            ->add('startDate')
            ->add('endDate')
            ->add('amount')
            ->add('specialityClasse', EntityType::class, [
                'class' => SpecialityClasse::class,
                'choice_label' => 'code',
                'multiple' => true, 
                'expanded' => true,
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Installment::class,
        ]);
    }
}
