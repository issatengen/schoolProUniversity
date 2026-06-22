<?php

namespace App\Form;

use App\Entity\ExpenseCategory;
use App\Entity\School;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ExpenseCategoryForm extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('code')
            ->add('label')
            ->add('text')
            ->add('budget') 
            ->add('status', ChoiceType::class, [
                'choices' => [
                    'En attente' => '0',
                    'Validée' => '1',
                    'Annulée' => '0',
                ],
                'expanded' => true,
                'multiple' => false,
                'label' => 'Status',
            ])
            ->add('school', EntityType::class, [
                'class' => School::class,
                'choice_label' => 'code',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => ExpenseCategory::class,
        ]);
    }
}
