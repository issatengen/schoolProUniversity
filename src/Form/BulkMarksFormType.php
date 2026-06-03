<?php

namespace App\Form;

use App\Entity\Sequence;
use App\Entity\Subject;
use App\Entity\User;
use App\Entity\EvaluatedCompetence;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use App\Repository\SubjectRepository;
use App\Repository\SequenceRepository;

class BulkMarksFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $user = $options['user'] ?? null;
        $showAll = $options['show_all_subjects'] ?? false;
        $builder
            ->add('sequence', EntityType::class, [
                'class' => Sequence::class,
                'choice_label' => 'sequenceLabel',
                'required' => true,
                'query_builder' => function (SequenceRepository $er) {
                    return $er->createQueryBuilder('seq')
                        ->where('seq.status = :status')
                        ->setParameter('status', '1')
                        ->orderBy('seq.sequenceLabel', 'ASC');
                }
            ])
            ->add('subject', EntityType::class, [
                'class' => Subject::class,
                'choice_label' => 'subjectLabel',
                'required' => true,
                'query_builder' => function (SubjectRepository $er) use ($user, $showAll) {
                    $qb = $er->createQueryBuilder('s');
                    if ($showAll || $user === null) {
                        return $qb->orderBy('s.subjectLabel', 'ASC');
                    }
                    return $qb->join('s.user', 'u')
                        ->andWhere('u.id = :uid')
                        ->setParameter('uid', $user->getId())
                        ->orderBy('s.subjectLabel', 'ASC');
                }
            ]);

        // $builder->add('evaluated_competence', EntityType::class, [
        //     'class' => EvaluatedCompetence::class,
        //     'choice_label' => 'code',
        //     'required' => false,
        // ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            // No data class since this is a custom form
            'user' => null,
            'show_all_subjects' => false,
        ]);
        $resolver->setAllowedTypes('user', ['null', '\\App\\Entity\\User']);
        $resolver->setAllowedTypes('show_all_subjects', 'bool');
    }
}