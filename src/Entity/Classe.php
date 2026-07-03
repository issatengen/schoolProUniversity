<?php

namespace App\Entity;

use App\Repository\ClasseRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ClasseRepository::class)]
class Classe
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 10)]
    private ?string $classCode = null;

    #[ORM\Column(length: 50, nullable: true)]
    private ?string $classLabel = null;

    /**
     * @var Collection<int, Student>
     */
    #[ORM\OneToMany(targetEntity: Student::class, mappedBy: 'classe')]
    private Collection $students;

    /**
     * @var Collection<int, Subject>
     */
    #[ORM\ManyToMany(targetEntity: Subject::class, mappedBy: 'classe')]
    private Collection $subjects;

    /**
     * @var Collection<int, Speciality>
     */
    #[ORM\ManyToMany(targetEntity: Speciality::class, mappedBy: 'class')]
    private Collection $specialities;

    /**
     * @var Collection<int, EvaluatedCompetence>
     */
    #[ORM\OneToMany(targetEntity: EvaluatedCompetence::class, mappedBy: 'classe')]
    private Collection $evaluatedCompetences;

    #[ORM\ManyToOne(inversedBy: 'schoolYear')]
    #[ORM\JoinColumn(nullable: false)]
    private ?School $school = null;

    #[ORM\ManyToOne(inversedBy: 'classes')]
    #[ORM\JoinColumn(nullable: false)]
    private ?SchoolYear $shoolYear = null;

    /**
     * @var Collection<int, SpecialityClasse>
     */
    #[ORM\OneToMany(targetEntity: SpecialityClasse::class, mappedBy: 'classe')]
    private Collection $specialityClasses;

    #[ORM\ManyToOne(inversedBy: 'classes')]
    private ?SchoolLevel $schoolLevel = null;

    /**
     * @var Collection<int, User>
     */
    #[ORM\ManyToMany(targetEntity: User::class, mappedBy: 'classes')]
    private Collection $users;

    public function __construct()
    {
        $this->students = new ArrayCollection();
        $this->subjects = new ArrayCollection();
        $this->specialities = new ArrayCollection();
        $this->evaluatedCompetences = new ArrayCollection();
        $this->specialityClasses = new ArrayCollection();
        $this->users = new ArrayCollection();
    }
    public function __clone()
    {
        // Si l'ID est généré automatiquement, 
        // le mettre à null force Doctrine à créer une nouvelle entrée.
        if ($this->id) {
            $this->id = null;
        }
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getClassCode(): ?string
    {
        return $this->classCode;
    }

    public function setClassCode(string $classCode): static
    {
        $this->classCode = $classCode;

        return $this;
    }

    public function getClassLabel(): ?string
    {
        return $this->classLabel;
    }

    public function setClassLabel(?string $classLabel): static
    {
        $this->classLabel = $classLabel;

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
            $student->setClasse($this);
        }

        return $this;
    }

    public function removeStudent(Student $student): static
    {
        if ($this->students->removeElement($student)) {
            // set the owning side to null (unless already changed)
            if ($student->getClasse() === $this) {
                $student->setClasse(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Subject>
     */
    public function getSubjects(): Collection
    {
        return $this->subjects;
    }

    public function addSubject(Subject $subject): static
    {
        if (!$this->subjects->contains($subject)) {
            $this->subjects->add($subject);
            $subject->addClasse($this);
        }

        return $this;
    }

    public function removeSubject(Subject $subject): static
    {
        if ($this->subjects->removeElement($subject)) {
            $subject->removeClasse($this);
        }

        return $this;
    }

    /**
     * @return Collection<int, Speciality>
     */
    public function getSpecialities(): Collection
    {
        return $this->specialities;
    }

    public function addSpeciality(Speciality $speciality): static
    {
        if (!$this->specialities->contains($speciality)) {
            $this->specialities->add($speciality);
            $speciality->addClass($this);
        }

        return $this;
    }

    public function removeSpeciality(Speciality $speciality): static
    {
        if ($this->specialities->removeElement($speciality)) {
            $speciality->removeClass($this);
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
            $evaluatedCompetence->setClasse($this);
        }

        return $this;
    }

    public function removeEvaluatedCompetence(EvaluatedCompetence $evaluatedCompetence): static
    {
        if ($this->evaluatedCompetences->removeElement($evaluatedCompetence)) {
            // set the owning side to null (unless already changed)
            if ($evaluatedCompetence->getClasse() === $this) {
                $evaluatedCompetence->setClasse(null);
            }
        }

        return $this;
    }

    public function getSchool(): ?School
    {
        return $this->school;
    }

    public function setSchool(?School $school): static
    {
        $this->school = $school;

        return $this;
    }

    public function getShoolYear(): ?SchoolYear
    {
        return $this->shoolYear;
    }

    public function setShoolYear(?SchoolYear $shoolYear): static
    {
        $this->shoolYear = $shoolYear;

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
            $specialityClass->setClasse($this);
        }

        return $this;
    }

    public function removeSpecialityClass(SpecialityClasse $specialityClass): static
    {
        if ($this->specialityClasses->removeElement($specialityClass)) {
            // set the owning side to null (unless already changed)
            if ($specialityClass->getClasse() === $this) {
                $specialityClass->setClasse(null);
            }
        }

        return $this;
    }

    public function getSchoolLevel(): ?SchoolLevel
    {
        return $this->schoolLevel;
    }

    public function setSchoolLevel(?SchoolLevel $schoolLevel): static
    {
        $this->schoolLevel = $schoolLevel;

        return $this;
    }

    /**
     * @return Collection<int, User>
     */
    public function getUsers(): Collection
    {
        return $this->users;
    }

    public function addUser(User $user): static
    {
        if (!$this->users->contains($user)) {
            $this->users->add($user);
            $user->addClass($this);
        }

        return $this;
    }

    public function removeUser(User $user): static
    {
        if ($this->users->removeElement($user)) {
            $user->removeClass($this);
        }

        return $this;
    }
}
