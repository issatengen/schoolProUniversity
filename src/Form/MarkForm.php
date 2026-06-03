<?php

namespace App\Form;

use App\Entity\Mark;
use App\Entity\Sequence;
use App\Entity\Student;
use App\Entity\Subject;
use App\Entity\User;
use App\Entity\EvaluatedCompetence;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Doctrine\Persistence\ManagerRegistry;
use App\Repository\SubjectRepository;

class MarkForm extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $user = $options['user'] ?? null;
        $showAll = $options['show_all_subjects'] ?? false;
        $builder
            ->add('value')
//            ->add('evaluated_competence', EntityType::class, [
//                'class' => EvaluatedCompetence::class,
//                'choice_label' => 'code',
//            ])
            ->add('subject', EntityType::class, [
                'class' => Subject::class,
                'choice_label' => 'subjectLabel',
                'query_builder' => function (SubjectRepository $er) use ($user, $showAll) {
                    $qb = $er->createQueryBuilder('s');
                    if ($showAll || $user === null) {
                        return $qb->orderBy('s.subjectLabel', 'ASC');
                    }
                    // subjects linked to the user via ManyToMany 'subjct'
                    return $qb->join('s.user', 'u')
                        ->andWhere('u.id = :uid')
                        ->setParameter('uid', $user->getId())
                        ->orderBy('s.subjectLabel', 'ASC');
                }
            ])
            ->add('sequence', EntityType::class, [
                'class' => Sequence::class,
                'choice_label' => 'sequenceLabel',
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Mark::class,
            'user' => null,
            'show_all_subjects' => false,
        ]);
        $resolver->setAllowedTypes('user', ['null', '\\App\\Entity\\User']);
        $resolver->setAllowedTypes('show_all_subjects', 'bool');
    }
}

