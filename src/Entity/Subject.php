<?php

namespace App\Entity;

use App\Repository\SubjectRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: SubjectRepository::class)]
class Subject
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 10)]
    private ?string $subjectCode = null;

    #[ORM\Column(length: 30)]
    private ?string $subjectLabel = null;

    #[ORM\Column(length: 70, nullable: true)]
    private ?string $subjectDescription = null;

    #[ORM\Column]
    private ?int $coefficient = null;

    /**
     * @var Collection<int, Mark>
     */
    #[ORM\OneToMany(targetEntity: Mark::class, mappedBy: 'subject')]
    private Collection $marks;

    /**
     * @var Collection<int, User>
     */
    #[ORM\ManyToMany(targetEntity: User::class, mappedBy: 'subjct')]
    private Collection $user;

    /**
     * @var Collection<int, Classe>
     */
    #[ORM\ManyToMany(targetEntity: Classe::class, inversedBy: 'subjects')]
    private Collection $classe;

    /**
     * @var Collection<int, Credit>
     */
    #[ORM\ManyToMany(targetEntity: Credit::class, mappedBy: 'subjects')]
    private Collection $credits;

    /**
     * @var Collection<int, EvaluatedCompetence>
     */
    #[ORM\OneToMany(targetEntity: EvaluatedCompetence::class, mappedBy: 'subject')]
    private Collection $evaluatedCompetences;

    /**
     * @var Collection<int, Coefficient>
     */
    #[ORM\OneToMany(targetEntity: Coefficient::class, mappedBy: 'subject')]
    private Collection $coefficients;

    /**
     * @var Collection<int, SubjectGroup>
     */
    #[ORM\ManyToMany(targetEntity: SubjectGroup::class, mappedBy: 'subject')]
    private Collection $subjectGroups;

    #[ORM\Column(nullable: true)]
    private ?int $hours = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTime $startDate = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTime $endDate = null;

    #[ORM\Column(nullable: true)]
    private ?int $hoursPerWeek = null;

    #[ORM\Column(nullable: true)]
    private ?int $hourlyRate = null;

    /**
     * @var Collection<int, StudentAttendance>
     */
    #[ORM\OneToMany(targetEntity: StudentAttendance::class, mappedBy: 'subject')]
    private Collection $studentAttendances;

    public function __construct()
    {
        $this->marks = new ArrayCollection();
        $this->user = new ArrayCollection();
        $this->classe = new ArrayCollection();
        $this->credits = new ArrayCollection();
        $this->evaluatedCompetences = new ArrayCollection();
        $this->coefficients = new ArrayCollection();
        $this->subjectGroups = new ArrayCollection();
        $this->studentAttendances = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getSubjectCode(): ?string
    {
        return $this->subjectCode;
    }

    public function setSubjectCode(string $subjectCode): static
    {
        $this->subjectCode = $subjectCode;

        return $this;
    }

    public function getSubjectLabel(): ?string
    {
        return $this->subjectLabel;
    }

    public function setSubjectLabel(string $subjectLabel): static
    {
        $this->subjectLabel = $subjectLabel;

        return $this;
    }

    public function getSubjectDescription(): ?string
    {
        return $this->subjectDescription;
    }

    public function setSubjectDescription(?string $subjectDescription): static
    {
        $this->subjectDescription = $subjectDescription;

        return $this;
    }

    public function getCoefficient(): ?int
    {
        return $this->coefficient;
    }

    public function setCoefficient(int $coefficient): static
    {
        $this->coefficient = $coefficient;

        return $this;
    }

    /**
     * @return Collection<int, Mark>
     */
    public function getMarks(): Collection
    {
        return $this->marks;
    }

    public function addMark(Mark $mark): static
    {
        if (!$this->marks->contains($mark)) {
            $this->marks->add($mark);
            $mark->setSubject($this);
        }

        return $this;
    }

    public function removeMark(Mark $mark): static
    {
        if ($this->marks->removeElement($mark)) {
            // set the owning side to null (unless already changed)
            if ($mark->getSubject() === $this) {
                $mark->setSubject(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, User>
     */
    public function getUser(): Collection
    {
        return $this->user;
    }

    /**
     * @return Collection<int, Classe>
     */
    public function getClasse(): Collection
    {
        return $this->classe;
    }

    public function addClasse(Classe $classe): static
    {
        if (!$this->classe->contains($classe)) {
            $this->classe->add($classe);
        }

        return $this;
    }

    public function removeClasse(Classe $classe): static
    {
        $this->classe->removeElement($classe);

        return $this;
    }

    /**
     * @return Collection<int, Credit>
     */
    public function getCredits(): Collection
    {
        return $this->credits;
    }

    public function addCredit(Credit $credit): static
    {
        if (!$this->credits->contains($credit)) {
            $this->credits->add($credit);
            $credit->addSubject($this);
        }

        return $this;
    }

    public function removeCredit(Credit $credit): static
    {
        if ($this->credits->removeElement($credit)) {
            $credit->removeSubject($this);
        }

        return $this;
    }

    /**
     * @return Collection<int, EvaluatedCompetence>
     */
    public function getEvaluatedCompetences(): Collection
    {
        return $this->evaluatedCompetences;
    }

    public function addEvaluatedCompetence(EvaluatedCompetence $evaluatedCompetence): static
    {
        if (!$this->evaluatedCompetences->contains($evaluatedCompetence)) {
            $this->evaluatedCompetences->add($evaluatedCompetence);
            $evaluatedCompetence->setSubject($this);
        }

        return $this;
    }

    public function removeEvaluatedCompetence(EvaluatedCompetence $evaluatedCompetence): static
    {
        if ($this->evaluatedCompetences->removeElement($evaluatedCompetence)) {
            // set the owning side to null (unless already changed)
            if ($evaluatedCompetence->getSubject() === $this) {
                $evaluatedCompetence->setSubject(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Coefficient>
     */
    public function getCoefficients(): Collection
    {
        return $this->coefficients;
    }

    public function addCoefficient(Coefficient $coefficient): static
    {
        if (!$this->coefficients->contains($coefficient)) {
            $this->coefficients->add($coefficient);
            $coefficient->setSubject($this);
        }

        return $this;
    }

    public function removeCoefficient(Coefficient $coefficient): static
    {
        if ($this->coefficients->removeElement($coefficient)) {
            // set the owning side to null (unless already changed)
            if ($coefficient->getSubject() === $this) {
                $coefficient->setSubject(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, SubjectGroup>
     */
    public function getSubjectGroups(): Collection
    {
        return $this->subjectGroups;
    }

    public function addSubjectGroup(SubjectGroup $subjectGroup): static
    {
        if (!$this->subjectGroups->contains($subjectGroup)) {
            $this->subjectGroups->add($subjectGroup);
            $subjectGroup->addSubject($this);
        }

        return $this;
    }

    public function removeSubjectGroup(SubjectGroup $subjectGroup): static
    {
        if ($this->subjectGroups->removeElement($subjectGroup)) {
            $subjectGroup->removeSubject($this);
        }

        return $this;
    }

    public function getHours(): ?int
    {
        return $this->hours;
    }

    public function setHours(?int $hours): static
    {
        $this->hours = $hours;

        return $this;
    }

    public function getStartDate(): ?\DateTime
    {
        return $this->startDate;
    }

    public function setStartDate(?\DateTime $startDate): static
    {
        $this->startDate = $startDate;

        return $this;
    }

    public function getEndDate(): ?\DateTime
    {
        return $this->endDate;
    }

    public function setEndDate(?\DateTime $endDate): static
    {
        $this->endDate = $endDate;

        return $this;
    }

    public function getHoursPerWeek(): ?int
    {
        return $this->hoursPerWeek;
    }

    public function setHoursPerWeek(?int $hoursPerWeek): static
    {
        $this->hoursPerWeek = $hoursPerWeek;

        return $this;
    }

    public function getHourlyRate(): ?int
    {
        return $this->hourlyRate;
    }

    public function setHourlyRate(?int $hourlyRate): static
    {
        $this->hourlyRate = $hourlyRate;

        return $this;
    }

    /**
     * @return Collection<int, StudentAttendance>
     */
    public function getStudentAttendances(): Collection
    {
        return $this->studentAttendances;
    }

    public function addStudentAttendance(StudentAttendance $studentAttendance): static
    {
        if (!$this->studentAttendances->contains($studentAttendance)) {
            $this->studentAttendances->add($studentAttendance);
            $studentAttendance->setSubject($this);
        }

        return $this;
    }

    public function removeStudentAttendance(StudentAttendance $studentAttendance): static
    {
        if ($this->studentAttendances->removeElement($studentAttendance)) {
            // set the owning side to null (unless already changed)
            if ($studentAttendance->getSubject() === $this) {
                $studentAttendance->setSubject(null);
            }
        }

        return $this;
    }
}
