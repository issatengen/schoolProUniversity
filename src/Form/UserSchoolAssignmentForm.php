<?php

namespace App\Form;

use App\Entity\Role;
use App\Entity\School;
use App\Entity\User;
use App\Entity\UserSchoolAssignment;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class UserSchoolAssignmentForm extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('school', EntityType::class, [
                'class' => School::class,
                'choice_label' => 'code', 
            ])
            ->add('role', EntityType::class, [
                'class' => Role::class,
                'choice_label' => 'roleLabel',
                'expanded'=> true,
                'multiple' => true,
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => UserSchoolAssignment::class,
        ]);
    }
}
