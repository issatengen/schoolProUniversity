<?php

namespace App\Form;

use App\Entity\Classe;
use App\Entity\School;
use App\Entity\SchoolLevel;
 
use App\Entity\SchoolYear;
 
 
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ClasseForm extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('classCode')
            ->add('classLabel')
            ->add('schoolLevel', EntityType::class, [
                'class' => SchoolLevel::class,
                'choice_label' => 'label',
            ])
            ->add('school', EntityType::class, [
                'class' => School::class,
                'choice_label' => 'name',
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Classe::class,
        ]);
    }
}
