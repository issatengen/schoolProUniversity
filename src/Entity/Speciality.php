<?php

namespace App\Entity;

use App\Repository\SpecialityRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: SpecialityRepository::class)]
class Speciality
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 10)]
    private ?string $specialityCode = null;

    #[ORM\Column(length: 30)]
    private ?string $specialityLabel = null;

    /**
     * @var Collection<int, Classe>
     */
    #[ORM\ManyToMany(targetEntity: Classe::class, inversedBy: 'specialities')]
    private Collection $class;

    /**
     * @var Collection<int, Student>
     */
    #[ORM\OneToMany(targetEntity: Student::class, mappedBy: 'speciality')]
    private Collection $students;

    /**
     * @var Collection<int, Coefficient>
     */
    #[ORM\OneToMany(targetEntity: Coefficient::class, mappedBy: 'speciality')]
    private Collection $coefficients;

    /**
     * @var Collection<int, SubjectGroup>
     */
    #[ORM\ManyToMany(targetEntity: SubjectGroup::class, mappedBy: 'speciality')]
    private Collection $subjectGroups;

    #[ORM\ManyToOne(inversedBy: 'speciality')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Level $level = null;

    /**
     * @var Collection<int, SpecialityClasse>
     */
    #[ORM\OneToMany(targetEntity: SpecialityClasse::class, mappedBy: 'speciality')]
    private Collection $specialityClasses;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $courseLink = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $agenda = null;

    public function __construct()
    {
        $this->class = new ArrayCollection();
        $this->students = new ArrayCollection();
        $this->coefficients = new ArrayCollection();
        $this->subjectGroups = new ArrayCollection();
        $this->specialityClasses = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getSpecialityCode(): ?string
    {
        return $this->specialityCode;
    }

    public function setSpecialityCode(string $specialityCode): static
    {
        $this->specialityCode = $specialityCode;

        return $this;
    }

    public function getSpecialityLabel(): ?string
    {
        return $this->specialityLabel;
    }

    public function setSpecialityLabel(string $specialityLabel): static
    {
        $this->specialityLabel = $specialityLabel;

        return $this;
    }

    /**
     * @return Collection<int, Classe>
     */
    public function getClass(): Collection
    {
        return $this->class;
    }

    public function addClass(Classe $class): static
    {
        if (!$this->class->contains($class)) {
            $this->class->add($class);
        }

        return $this;
    }

    public function removeClass(classe $class): static
    {
        $this->class->removeElement($class);

        return $this;
    }

    /**
     * @return Collection<int, Student>
     */
    public function getStudents(): Collection
    {
        return $this->students;
    }

    public function addStudent(Student $student): static
    {
        if (!$this->students->contains($student)) {
            $this->students->add($student);
            $student->setSpeciality($this);
        }

        return $this;
    }

    public function removeStudent(Student $student): static
    {
        if ($this->students->removeElement($student)) {
            // set the owning side to null (unless already changed)
            if ($student->getSpeciality() === $this) {
                $student->setSpeciality(null);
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
            $coefficient->setSpeciality($this);
        }

        return $this;
    }

    public function removeCoefficient(Coefficient $coefficient): static
    {
        if ($this->coefficients->removeElement($coefficient)) {
            // set the owning side to null (unless already changed)
            if ($coefficient->getSpeciality() === $this) {
                $coefficient->setSpeciality(null);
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
            $subjectGroup->addSpeciality($this);
        }

        return $this;
    }

    public function removeSubjectGroup(SubjectGroup $subjectGroup): static
    {
        if ($this->subjectGroups->removeElement($subjectGroup)) {
            $subjectGroup->removeSpeciality($this);
        }

        return $this;
    }

    public function getLevel(): ?Level
    {
        return $this->level;
    }

    public function setLevel(?Level $level): static
    {
        $this->level = $level;

        return $this;
    }

    /**
     * @return Collection<int, SpecialityClasse>
     */
    public function getSpecialityClasses(): Collection
    {
        return $this->specialityClasses;
    }

    public function addSpecialityClass(SpecialityClasse $specialityClass): static
    {
        if (!$this->specialityClasses->contains($specialityClass)) {
            $this->specialityClasses->add($specialityClass);
            $specialityClass->setSpeciality($this);
        }

        return $this;
    }

    public function removeSpecialityClass(SpecialityClasse $specialityClass): static
    {
        if ($this->specialityClasses->removeElement($specialityClass)) {
            // set the owning side to null (unless already changed)
            if ($specialityClass->getSpeciality() === $this) {
                $specialityClass->setSpeciality(null);
            }
        }

        return $this;
    }

    public function getCourseLink(): ?string
    {
        return $this->courseLink;
    }

    public function setCourseLink(?string $courseLink): static
    {
        $this->courseLink = $courseLink;

        return $this;
    }

    public function getAgenda(): ?string
    {
        return $this->agenda;
    }

    public function setAgenda(?string $agenda): static
    {
        $this->agenda = $agenda;

        return $this;
    }
}
