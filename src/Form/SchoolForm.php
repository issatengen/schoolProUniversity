<?php

namespace App\Form;

use App\Entity\School;
use App\Entity\User;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\FileType;

class SchoolForm extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name')
            ->add('code')
            ->add('address')
            ->add('autorizationNumber')
            ->add('city')
            ->add('website')
            ->add('email')
            ->add('phone')
            ->add('ministry')
            ->add('type', ChoiceType::class, [
                'choices' => [
                    'PRIMARY' => 'PRIMARY',
                    'SECONDARY' => 'SECONDARY',
                    'HIGHER' => 'HIGHER',
                    'PROFESSIONAL' => 'PROFESSIONAL',
                ],
                'expanded' => true,
                'multiple' => false,
                'required' => true,
            ])
            ->add('logo', FileType::class, [
                'constraints' => [
                    new \Symfony\Component\Validator\Constraints\File([
                        'maxSize' => '2M',
                        'mimeTypes' => [
                            'image/jpeg',
                            'image/png',
                            'image/gif',
                        ],
                        'mimeTypesMessage' => 'Please upload a valid image file (JPEG, PNG, GIF)',
                    ])
                ],
                'required' => false,
                'mapped' => false,
            ])
            ->add('stamp', FileType::class, [
                'constraints' => [
                    new \Symfony\Component\Validator\Constraints\File([
                        'maxSize' => '4M',
                        'mimeTypes' => [
                            'image/jpeg',
                            'image/png',
                            'image/gif',
                        ],
                        'mimeTypesMessage' => 'Please upload a valid image file (JPEG, PNG, GIF)',
                    ])
                ],
                'required' => false,
                'mapped' => false,
            ])
            ->add('users', EntityType::class, [
                'class' => User::class,
                'choice_label' => 'userName',
                'expanded' => true,
                'multiple' => true,
            ])
            ->add('status', ChoiceType::class, [
                'choices' => [
                    'Active' => 'A',
                    'Inactive' => 'I',
                ],
                'expanded' => true,
                'multiple' => false,
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => School::class,
        ]);
    }
}
