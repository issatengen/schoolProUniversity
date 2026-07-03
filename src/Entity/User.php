<?php

namespace App\Entity;

use App\Repository\UserRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;

#[ORM\Entity(repositoryClass: UserRepository::class)]
#[ORM\UniqueConstraint(name: 'UNIQ_IDENTIFIER_EMAIL', fields: ['email'])]
class User implements UserInterface, PasswordAuthenticatedUserInterface
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 180)]
    private ?string $email = null;

    #[ORM\Column]
    private ?string $password = null;

    #[ORM\Column(length: 70)]
    private ?string $userName = null;

    #[ORM\Column(length: 70)]
    private ?string $userLastName = null;

    #[ORM\Column]
    private ?int $phone = null;

    #[ORM\OneToMany(targetEntity: Student::class, mappedBy: 'user')]
    private Collection $students;

    #[ORM\OneToMany(targetEntity: Mark::class, mappedBy: 'User')]
    private Collection $marks;

    /**
     * ✅ Relation ManyToMany avec Subject (faute subjct conservée)
     * inversedBy = 'user' correspond à Subject::$user
     */
    #[ORM\ManyToMany(targetEntity: Subject::class, inversedBy: 'user')]
    private Collection $subjct;

    #[ORM\ManyToMany(targetEntity: Role::class, inversedBy: 'users')]
    private Collection $roll;

    #[ORM\Column(length: 100, nullable: true)]
    private ?string $picture = null;

    #[ORM\Column(length: 10)]
    private ?string $status = null;

    #[ORM\Column(length: 150, nullable: true)]
    private ?string $address = null;

    #[ORM\ManyToOne(inversedBy: 'users')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Language $language = null;

    #[ORM\ManyToMany(targetEntity: School::class, inversedBy: 'users')]
    private Collection $school;

    #[ORM\OneToMany(targetEntity: StudentAttendance::class, mappedBy: 'user')]
    private Collection $studentAttendances;

    /**
     * @var Collection<int, UserSchoolAssignment>
     */
    #[ORM\OneToMany(targetEntity: UserSchoolAssignment::class, mappedBy: 'user', orphanRemoval: true)]
    private Collection $userSchoolAssignments;

    #[ORM\OneToOne(mappedBy: 'userAccount', cascade: ['persist', 'remove'])]
    private ?Student $student = null;

    /**
     * @var Collection<int, Expense>
     */
    #[ORM\OneToMany(targetEntity: Expense::class, mappedBy: 'createdBy')]
    private Collection $expenses;

    /**
     * @var Collection<int, Classe>
     */
    #[ORM\ManyToMany(targetEntity: Classe::class, inversedBy: 'users')]
    private Collection $classes;

    public function __construct()
    {
        $this->students = new ArrayCollection();
        $this->marks = new ArrayCollection();
        $this->subjct = new ArrayCollection();
        $this->roll = new ArrayCollection();
        $this->school = new ArrayCollection();
        $this->studentAttendances = new ArrayCollection();
        $this->userSchoolAssignments = new ArrayCollection();
        $this->expenses = new ArrayCollection();
        $this->classes = new ArrayCollection();
    }

    public function getId(): ?int { return $this->id; }
    public function getEmail(): ?string { return $this->email; }
    public function setEmail(string $email): static { $this->email = $email; return $this; }

    public function getUserIdentifier(): string { return (string)$this->email; }

    public function getRoles(): array
    {
        $roles = $this->roll->map(fn($role) => $role->getRoleCode())->toArray();
        $roles[] = 'ROLE_USER';
        return array_unique($roles);
    }

    public function getPassword(): ?string { return $this->password; }
    public function setPassword(string $password): static { $this->password = $password; return $this; }
    public function eraseCredentials(): void {}

    public function getUserName(): ?string { return $this->userName; }
    public function setUserName(string $userName): static { $this->userName = $userName; return $this; }

    public function getUserLastName(): ?string { return $this->userLastName; }
    public function setUserLastName(string $userLastName): static { $this->userLastName = $userLastName; return $this; }

    public function getPhone(): ?int { return $this->phone; }
    public function setPhone(int $phone): static { $this->phone = $phone; return $this; }

    public function getStudents(): Collection { return $this->students; }
    public function addStudent(Student $student): static { if (!$this->students->contains($student)) { $this->students->add($student); $student->setUser($this); } return $this; }
    public function removeStudent(Student $student): static { if ($this->students->removeElement($student)) { if ($student->getUser() === $this) $student->setUser(null); } return $this; }

    public function getMarks(): Collection { return $this->marks; }
    public function addMark(Mark $mark): static { if (!$this->marks->contains($mark)) { $this->marks->add($mark); $mark->setUser($this); } return $this; }
    public function removeMark(Mark $mark): static { if ($this->marks->removeElement($mark)) { if ($mark->getUser() === $this) $mark->setUser(null); } return $this; }

    /**
     * ✅ getter / setter pour $subjct (faute conservée)
     */
    public function getSubjct(): Collection { return $this->subjct; }
    public function addSubjct(Subject $subjct): static { if (!$this->subjct->contains($subjct)) $this->subjct->add($subjct); return $this; }
    public function removeSubjct(Subject $subjct): static { $this->subjct->removeElement($subjct); return $this; }

    public function getRoll(): Collection { return $this->roll; }
    public function addRoll(Role $roll): static { if (!$this->roll->contains($roll)) $this->roll->add($roll); return $this; }
    public function removeRoll(Role $roll): static { $this->roll->removeElement($roll); return $this; }

    public function getPicture(): ?string { return $this->picture; }
    public function setPicture(?string $picture): static { $this->picture = $picture; return $this; }

    public function getStatus(): ?string { return $this->status; }
    public function setStatus(string $status): static { $this->status = $status; return $this; }

    public function getAddress(): ?string { return $this->address; }
    public function setAddress(?string $address): static { $this->address = $address; return $this; }

    public function getLanguage(): ?Language { return $this->language; }
    public function setLanguage(?Language $language): static { $this->language = $language; return $this; }

    public function getSchool(): Collection { return $this->school; } 
    public function addSchool(School $school): static { if (!$this->school->contains($school)) $this->school->add($school); return $this; }
    public function removeSchool(School $school): static { $this->school->removeElement($school); return $this; }

    public function getStudentAttendances(): Collection { return $this->studentAttendances; }
    public function addStudentAttendance(StudentAttendance $attendance): static { if (!$this->studentAttendances->contains($attendance)) { $this->studentAttendances->add($attendance); $attendance->setUser($this); } return $this; }
    public function removeStudentAttendance(StudentAttendance $attendance): static { if ($this->studentAttendances->removeElement($attendance)) { if ($attendance->getUser() === $this) $attendance->setUser(null); } return $this; }

    /**
     * @return Collection<int, UserSchoolAssignment>
     */
    public function getUserSchoolAssignments(): Collection
    {
        return $this->userSchoolAssignments;
    }

    public function addUserSchoolAssignment(UserSchoolAssignment $userSchoolAssignment): static
    {
        if (!$this->userSchoolAssignments->contains($userSchoolAssignment)) {
            $this->userSchoolAssignments->add($userSchoolAssignment);
            $userSchoolAssignment->setUser($this);
        }

        return $this;
    }

    public function removeUserSchoolAssignment(UserSchoolAssignment $userSchoolAssignment): static
    {
        if ($this->userSchoolAssignments->removeElement($userSchoolAssignment)) {
            // set the owning side to null (unless already changed)
            if ($userSchoolAssignment->getUser() === $this) {
                $userSchoolAssignment->setUser(null);
            }
        }

        return $this;
    }

    public function getStudent(): ?Student
    {
        return $this->student;
    }

    public function setStudent(?Student $student): static
    {
        // unset the owning side of the relation if necessary
        if ($student === null && $this->student !== null) {
            $this->student->setUserAccount(null);
        }

        // set the owning side of the relation if necessary
        if ($student !== null && $student->getUserAccount() !== $this) {
            $student->setUserAccount($this);
        }

        $this->student = $student;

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
            $expense->setCreatedBy($this);
        }

        return $this;
    }

    public function removeExpense(Expense $expense): static
    {
        if ($this->expenses->removeElement($expense)) {
            // set the owning side to null (unless already changed)
            if ($expense->getCreatedBy() === $this) {
                $expense->setCreatedBy(null);
            }
        }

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
        }

        return $this;
    }

    public function removeClass(Classe $class): static
    {
        $this->classes->removeElement($class);

        return $this;
    }
}