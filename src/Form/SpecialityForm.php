<?php

namespace App\Form;

use App\Entity\Speciality;
use App\Entity\Classe;
use App\Entity\School;
use App\Entity\Level;
use Doctrine\ORM\EntityRepository;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\File;

class SpecialityForm extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('specialityCode')
            ->add('specialityLabel')
            ->add('courseLink')
            ->add('class', EntityType::class, [
                'class' => Classe::class,
                'choice_label' => 'classCode',
                'multiple' => true,
                'expanded' => true,
            ])
            ->add('level', EntityType::class, [
                'class' => Level::class,
                'choice_label' => 'label',
            ])
            ->add('agenda', FileType::class, [
                'label' => 'Emploi du temps',
                'mapped' => false,
                'required' => false,
                'constraints' => [
                    new File([
                        'maxSize' => '3M',
                        'mimeTypes' => [
                            'image/jpeg',
                            'image/png',
                            'image/gif',
                            'application/pdf',

                        ],
                        'mimeTypesMessage' => 'Please upload a valid image or PDF file (JPEG, PNG, GIF, PDF)',
                    ])
                ],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Speciality::class,
            'school_id' => null, // Option personnalisée
        ]);
    }
}