<?php

namespace App\Form;

use App\Entity\Role;
use App\Entity\Subject;
use App\Entity\User;
use App\Entity\Language;
use App\Entity\School;
use App\Entity\AccessLevel;
use App\Entity\Classe;
use Doctrine\ORM\EntityRepository;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Validator\Constraints\File;

class UserForm extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('email')
            ->add('userName')
            ->add('userLastName')
            ->add('phone')
            ->add('language', EntityType::class, [
                'class' => Language::class,
                'choice_label' => 'label',
                'required' => True,
            ])
            ->add('subjct', EntityType::class, [
                'class' => Subject::class,
                'choice_label' => 'subjectLabel',
                'expanded' => true,
                'multiple' => true,
                'required' => false,
                'query_builder' => function (EntityRepository $entityRepository) {
                    return $entityRepository->createQueryBuilder('s')
                        ->orderBy('s.subjectLabel', 'ASC');
                },
            ])
            ->add('roll', EntityType::class, [
                'class' => Role::class,
                'choice_label' => 'roleLabel',
                'expanded' => true,
                'multiple' => true,
                'required' => false,
            ])
            // ->add('accessLevel', EntityType::class, [
            //     'class' => AccessLevel::class,
            //     'choice_label' => 'value',
            //     'expanded' => true,
            //     'multiple' => true,
            // ])
            ->add('status', ChoiceType::class, [
                'choices' => [
                    'Active' => 'A',
                    'Not active' => 'NA',
                    'Suspended' => 'S',
                ],
                'expanded' => true,
                'multiple' => false,
                'label' => 'Status',
            ])
            ->add('picture', FileType::class, [
                'label' => 'User Picture',
                'mapped' => false,
                'required' => false,
                'constraints' => [
                    new File([
                        'maxSize' => '3M',
                        'mimeTypes' => [
                            'image/jpeg',
                            'image/png',
                            'image/gif',
                        ],
                        'mimeTypesMessage' => 'Please upload a valid image file (JPEG, PNG, GIF)',
                    ])
                ],
            ])
            ->add('classes', EntityType::class,[
                'class'=>Classe::class,
                'choice_label' => 'classLabel',
                'expanded' => true,
                'multiple' => true,
            ])
            ->add('school', EntityType::class, [
                'class' => School::class,
                'choice_label' => 'name',
                'expanded' => true,
                'multiple' => true,
            ]);
        if (!$options['is_edit']) {
            $builder
                ->add('password', [ 
                    'mapped' => false,
                    'required' => true,
                ]);
        }
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => User::class,
            'is_edit' => false
        ]);
    }
}
