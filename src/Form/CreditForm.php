<?php

namespace App\Form;

use App\Entity\Credit;
use App\Entity\Subject;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class CreditForm extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('value')
            ->add('subjects', EntityType::class, [
                'class' => Subject::class,
                'choice_label' => 'subjectLabel',
                'multiple' => true,
                'expanded' => true, // ou true pour des checkboxes
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Credit::class,
            'csrf_protection' => true, // S'assurer que c'est activé
            'csrf_field_name' => '_token',
            'csrf_token_id' => 'credit_form',
        ]);
    }
}