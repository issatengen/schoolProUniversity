<?php

namespace App\Entity;

use App\Repository\SchoolYearRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: SchoolYearRepository::class)]
class SchoolYear
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 10)]
    private ?string $schoolYearLabel = null;

    /**
     * @var Collection<int, Sequence>
     */
    #[ORM\OneToMany(targetEntity: Sequence::class, mappedBy: 'schoolYear')]
    private Collection $sequences;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTime $curentYear = null;

    /**
     * @var Collection<int, Classe>
     */
    #[ORM\OneToMany(
        targetEntity: Classe::class, 
        mappedBy: 'shoolYear',
        orphanRemoval: true,
        cascade: ['remove']
    )]
    private Collection $classes;

    /**
     * @var Collection<int, Term>
     */
    #[ORM\OneToMany(targetEntity: Term::class, mappedBy: 'schoolYear')]
    private Collection $terms;

    /**
     * @var Collection<int, Registration>
     */
    #[ORM\OneToMany(targetEntity: Registration::class, mappedBy: 'schoolYear')]
    private Collection $registrations;

    /**
     * @var Collection<int, SchoolLevel>
     */
    #[ORM\OneToMany(targetEntity: SchoolLevel::class, mappedBy: 'schoolYear')]
    private Collection $schoolLevels;

    #[ORM\Column(length: 10, nullable: true)]
    private ?string $status = null;

    /**
     * @var Collection<int, Expense>
     */
    #[ORM\OneToMany(targetEntity: Expense::class, mappedBy: 'schoolYear')]
    private Collection $expenses;

    public function __construct()
    {
        $this->sequences = new ArrayCollection();
        $this->classes = new ArrayCollection();
        $this->terms = new ArrayCollection();
        $this->registrations = new ArrayCollection();
        $this->schoolLevels = new ArrayCollection();
        $this->expenses = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getSchoolYearLabel(): ?string
    {
        return $this->schoolYearLabel;
    }

    public function setSchoolYearLabel(string $schoolYearLabel): static
    {
        $this->schoolYearLabel = $schoolYearLabel;

        return $this;
    }

    /**
     * @return Collection<int, Sequence>
     */
    public function getSequences(): Collection
    {
        return $this->sequences;
    }

    public function addSequence(Sequence $sequence): static
    {
        if (!$this->sequences->contains($sequence)) {
            $this->sequences->add($sequence);
            $sequence->setSchoolYear($this);
        }

        return $this;
    }

    public function removeSequence(Sequence $sequence): static
    {
        if ($this->sequences->removeElement($sequence)) {
            // set the owning side to null (unless already changed)
            if ($sequence->getSchoolYear() === $this) {
                $sequence->setSchoolYear(null);
            }
        }

        return $this;
    }

    public function getCurentYear(): ?\DateTime
    {
        return $this->curentYear;
    }

    public function setCurentYear(?\DateTime $curentYear): static
    {
        $this->curentYear = $curentYear;

        return $this;
    }

    /**
     * @return Collection<int, Classe>
     */
    public function getClasses(): Collection
    {
        return $this->classes;
    }

    public function addClass(Classe $class): static
    {
        if (!$this->classes->contains($class)) {
            $this->classes->add($class);
            $class->setShoolYear($this);
        }

        return $this;
    }

    public function removeClass(Classe $class): static
    {
        if ($this->classes->removeElement($class)) {
            // set the owning side to null (unless already changed)
            if ($class->getShoolYear() === $this) {
                $class->setShoolYear(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Term>
     */
    public function getTerms(): Collection
    {
        return $this->terms;
    }

    public function addTerm(Term $term): static
    {
        if (!$this->terms->contains($term)) {
            $this->terms->add($term);
            $term->setSchoolYear($this);
        }

        return $this;
    }

    public function removeTerm(Term $term): static
    {
        if ($this->terms->removeElement($term)) {
            // set the owning side to null (unless already changed)
            if ($term->getSchoolYear() === $this) {
                $term->setSchoolYear(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Registration>
     */
    public function getRegistrations(): Collection
    {
        return $this->registrations;
    }

    public function addRegistration(Registration $registration): static
    {
        if (!$this->registrations->contains($registration)) {
            $this->registrations->add($registration);
            $registration->setSchoolYear($this);
        }

        return $this;
    }

    public function removeRegistration(Registration $registration): static
    {
        if ($this->registrations->removeElement($registration)) {
            // set the owning side to null (unless already changed)
            if ($registration->getSchoolYear() === $this) {
                $registration->setSchoolYear(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, SchoolLevel>
     */
    public function getSchoolLevels(): Collection
    {
        return $this->schoolLevels;
    }

    public function addSchoolLevel(SchoolLevel $schoolLevel): static
    {
        if (!$this->schoolLevels->contains($schoolLevel)) {
            $this->schoolLevels->add($schoolLevel);
            $schoolLevel->setSchoolYear($this);
        }

        return $this;
    }

    public function removeSchoolLevel(SchoolLevel $schoolLevel): static
    {
        if ($this->schoolLevels->removeElement($schoolLevel)) {
            // set the owning side to null (unless already changed)
            if ($schoolLevel->getSchoolYear() === $this) {
                $schoolLevel->setSchoolYear(null);
            }
        }

        return $this;
    }

    public function getStatus(): ?string
    {
        return $this->status;
    }

    public function setStatus(?string $status): static
    {
        $this->status = $status;

        return $this;
    }

    /**
     * @return Collection<int, Expense>
     */
    public function getExpenses(): Collection
    {
        return $this->expenses;
    }

    public function addExpense(Expense $expense): static
    {
        if (!$this->expenses->contains($expense)) {
            $this->expenses->add($expense);
            $expense->setSchoolYear($this);
        }

        return $this;
    }

    public function removeExpense(Expense $expense): static
    {
        if ($this->expenses->removeElement($expense)) {
            // set the owning side to null (unless already changed)
            if ($expense->getSchoolYear() === $this) {
                $expense->setSchoolYear(null);
            }
        }

        return $this;
    }
}
