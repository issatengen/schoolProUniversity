<?php

namespace App\Entity;

use App\Repository\MarkRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: MarkRepository::class)]
class Mark
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    private ?float $value = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTime $date = null;

    #[ORM\ManyToOne(inversedBy: 'marks')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Subject $subject = null;

    // #[ORM\ManyToOne(inversedBy: 'evaluated_competence')]
    // #[ORM\JoinColumn(nullable: false)]
    // private ?EvaluatedCompetence $evaluated_competence = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?Sequence $sequence = null;

    #[ORM\ManyToOne(inversedBy: 'marks')]
    #[ORM\JoinColumn(nullable: false)]
    private ?User $User = null;

//    #[ORM\ManyToOne(inversedBy: 'marks')]
//    #[ORM\JoinColumn(nullable: false)]
//    private ?Student $student = null;

    #[ORM\ManyToOne(inversedBy: 'marks')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Registration $registration = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $comment = null;

    // #[ORM\Column(type: Types::TEXT, nullable: true)]
    // private ?string $competence = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getValue(): ?float
    {
        return $this->value;
    }

    public function setValue(float $value): static
    {
        $this->value = $value;

        return $this;
    }

    public function getDate(): ?\DateTime
    {
        return $this->date;
    }

    public function setDate(\DateTime $date): static
    {
        $this->date = $date;

        return $this;
    }

    public function getSubject(): ?Subject
    {
        return $this->subject;
    }

    public function setSubject(?Subject $subject): static
    {
        $this->subject = $subject;

        return $this;
    }

    // public function getEvaluatedCompetence(): ?EvaluatedCompetence
    // {
    //     return $this->evaluated_competence;
    // }

    // public function setEvaluatedCompetence(?EvaluatedCompetence $evaluated_competence): static
    // {
    //     $this->evaluated_competence = $evaluated_competence;

    //     return $this;
    // }

    public function getSequence(): ?Sequence
    {
        return $this->sequence;
    }

    public function setSequence(?Sequence $sequence): static
    {
        $this->sequence = $sequence;

        return $this;
    }

    public function getUser(): ?User
    {
        return $this->User;
    }

    public function setUser(?User $User): static
    {
        $this->User = $User;

        return $this;
    }

//    public function getStudent(): ?Student
//    {
//        return $this->student;
//    }
//
//    public function setStudent(?Student $student): static
//    {
//        $this->student = $student;
//
//        return $this;
//    }


    // public function getCompetence(): ?string
    // {
    //     return $this->competence;
    // }

    // public function setCompetence(?string $competence): static
    // {
    //     $this->competence = $competence;

    //     return $this;
    // }

    public function getRegistration(): ?Registration
    {
        return $this->registration;
    }

    public function setRegistration(?Registration $registration): static
    {
        $this->registration = $registration;

        return $this;
    }

    public function getComment(): ?string
    {
        return $this->comment;
    }

    public function setComment(?string $comment): static
    {
        $this->comment = $comment;

        return $this;
    }
}
