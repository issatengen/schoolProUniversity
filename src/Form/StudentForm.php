<?php

namespace App\Form;

use App\Entity\Classe;
use App\Entity\Student;
use App\Entity\User;
use App\Entity\Speciality;
use App\Entity\Language;
use App\Entity\Registration;
use Symfony\Component\Form\Extension\Core\Type\CollectionType;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\TelType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Validator\Constraints\File;

class StudentForm extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('studentName')
            ->add('matricule')
            ->add('studentLastName')
            ->add('dateOfBirth')
            ->add('placeOfBirth')
            ->add('sex', ChoiceType::class, [
                'choices' => ['Male' => 'M', 'Female' => 'F'],
                'expanded' => true,
                'multiple' => false,
            ])
            ->add('status', ChoiceType::class, [
                'choices' => ['Active' => 'A', 'Not Active' => 'NA'],
                'expanded' => true,
                'multiple' => false,
            ])
            ->add('address')
            ->add('parentPhone', TelType::class, [
                'required' => true,
            ])
            ->add('parentEmail')
            // ->add('speciality', EntityType::class, [
            //     'class' => Speciality::class,
            //     'choice_label' => 'specialityLabel',
            //     'required' => True,
            //     'attr' => [
            //         'list' => 'specialities',
            //     ],
            // ])
            ->add('language', EntityType::class, [
                'class' => Language::class,
                'choice_label' => 'label',
                'required' => True,
            ])
            ->add('stdentPicture', FileType::class, [
                'label' => 'Student Picture',
                'mapped' => false,
                'required' => false,
                'attr' => ['id' => 'input'],
                'constraints' => [
                    new File([
                        'maxSize' => '6M',
                        'mimeTypes' => [
                            'image/jpeg',
                            'image/png',
                            'image/gif',
                        ],
                        'mimeTypesMessage' => 'Please upload a valid image file (JPEG, PNG, GIF)',
                    ])
                ],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Student::class,
        ]);
    }
}
