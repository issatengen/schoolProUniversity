<?php

namespace App\Form;

use App\Entity\Speciality;
use App\Entity\Classe;
use App\Entity\School;
use App\Entity\Level;
use Doctrine\ORM\EntityRepository;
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
            ->add('courseLink')
            ->add('agenda')
            ->add('class', EntityType::class, [
                'class' => Classe::class,
                'choice_label' => 'classCode',
                'multiple' => true,
                'expanded' => true,
            ])
            ->add('level', EntityType::class, [
                'class' => Level::class,
                'choice_label' => 'label',
                // 'query_builder' => function (EntityRepository $er) use ($options) {
                //     $qb = $er->createQueryBuilder('l');
                    
                //     if (isset($options['school_id']) && $options['school_id']) {
                //         // Filtrer les niveaux qui appartiennent aux classes de cette école
                //         $qb->join('l.specialities', 's')
                //            ->join('s.class', 'c')
                //            ->join('c.school', 'sch')
                //            ->where('sch.id = :schoolId')
                //            ->setParameter('schoolId', $options['school_id'])
                //            ->distinct();
                //     }
                    
                //     return $qb->orderBy('l.code', 'ASC');
                // },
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