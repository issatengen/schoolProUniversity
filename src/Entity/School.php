<?php

namespace App\Entity;

use App\Repository\SchoolRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: SchoolRepository::class)]
class School
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 200)]
    private ?string $name = null;

    #[ORM\Column(length: 30, nullable: true)]
    private ?string $code = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $address = null;

    #[ORM\Column(length: 50)]
    private ?string $city = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $logo = null;

    /**
     * @var Collection<int, Classe>
     */
    #[ORM\OneToMany(targetEntity: Classe::class, mappedBy: 'school')]
    private Collection $schoolYear;

    /**
     * @var Collection<int, User>
     */
    #[ORM\ManyToMany(targetEntity: User::class, mappedBy: 'school')]
    private Collection $users;

    #[ORM\Column(length: 10, nullable: true)]
    private ?string $status = null;

    #[ORM\Column(length: 100, nullable: true)]
    private ?string $stamp = null;

    #[ORM\Column(length: 120, nullable: true)]
    private ?string $autorizationNumber = null;

    #[ORM\Column(length: 100, nullable: true)]
    private ?string $website = null;

    #[ORM\Column(length: 150, nullable: true)]
    private ?string $email = null;

    #[ORM\Column(length: 30, nullable: true)]
    private ?string $phone = null;

    /**
     * @var Collection<int, UserSchoolAssignment>
     */
    #[ORM\OneToMany(targetEntity: UserSchoolAssignment::class, mappedBy: 'school', orphanRemoval: true)]
    private Collection $userSchoolAssignments;

    #[ORM\Column(length: 120, nullable: true)]
    private ?string $ministry = null;

    #[ORM\Column(length: 100, nullable: true)]
    private ?string $type = null;

    /**
     * @var Collection<int, ExpenseCategory>
     */
    #[ORM\OneToMany(targetEntity: ExpenseCategory::class, mappedBy: 'school')]
    private Collection $expenseCategories;

    /**
     * @var Collection<int, Expense>
     */
    #[ORM\OneToMany(targetEntity: Expense::class, mappedBy: 'school')]
    private Collection $expenses;

    public function __construct()
    {
        $this->schoolYear = new ArrayCollection();
        $this->users = new ArrayCollection();
        $this->userSchoolAssignments = new ArrayCollection();
        $this->expenseCategories = new ArrayCollection();
        $this->expenses = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;

        return $this;
    }

    public function getCode(): ?string
    {
        return $this->code;
    }

    public function setCode(?string $code): static
    {
        $this->code = $code;

        return $this;
    }

    public function getAddress(): ?string
    {
        return $this->address;
    }

    public function setAddress(?string $address): static
    {
        $this->address = $address;

        return $this;
    }

    public function getCity(): ?string
    {
        return $this->city;
    }

    public function setCity(string $city): static
    {
        $this->city = $city;

        return $this;
    }

    public function getLogo(): ?string
    {
        return $this->logo;
    }

    public function setLogo(?string $logo): static
    {
        $this->logo = $logo;

        return $this;
    }

    /**
     * @return Collection<int, Classe>
     */
    public function getSchoolYear(): Collection
    {
        return $this->schoolYear;
    }

    public function addSchoolYear(Classe $schoolYear): static
    {
        if (!$this->schoolYear->contains($schoolYear)) {
            $this->schoolYear->add($schoolYear);
            $schoolYear->setSchool($this);
        }

        return $this;
    }

    public function removeSchoolYear(Classe $schoolYear): static
    {
        if ($this->schoolYear->removeElement($schoolYear)) {
            // set the owning side to null (unless already changed)
            if ($schoolYear->getSchool() === $this) {
                $schoolYear->setSchool(null);
            }
        }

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
            $user->addSchool($this);
        }

        return $this;
    }

    public function removeUser(User $user): static
    {
        if ($this->users->removeElement($user)) {
            $user->removeSchool($this);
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

    public function getStamp(): ?string
    {
        return $this->stamp;
    }

    public function setStamp(?string $stamp): static
    {
        $this->stamp = $stamp;

        return $this;
    }

    public function getAutorizationNumber(): ?string
    {
        return $this->autorizationNumber;
    }

    public function setAutorizationNumber(?string $autorizationNumber): static
    {
        $this->autorizationNumber = $autorizationNumber;

        return $this;
    }

    public function getWebsite(): ?string
    {
        return $this->website;
    }

    public function setWebsite(?string $website): static
    {
        $this->website = $website;

        return $this;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(?string $email): static
    {
        $this->email = $email;

        return $this;
    }

    public function getPhone(): ?string
    {
        return $this->phone;
    }

    public function setPhone(?string $phone): static
    {
        $this->phone = $phone;

        return $this;
    }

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
            $userSchoolAssignment->setSchool($this);
        }

        return $this;
    }

    public function removeUserSchoolAssignment(UserSchoolAssignment $userSchoolAssignment): static
    {
        if ($this->userSchoolAssignments->removeElement($userSchoolAssignment)) {
            // set the owning side to null (unless already changed)
            if ($userSchoolAssignment->getSchool() === $this) {
                $userSchoolAssignment->setSchool(null);
            }
        }

        return $this;
    }

    public function getMinistry(): ?string
    {
        return $this->ministry;
    }

    public function setMinistry(?string $ministry): static
    {
        $this->ministry = $ministry;

        return $this;
    }

    public function getType(): ?string
    {
        return $this->type;
    }

    public function setType(?string $type): static
    {
        $this->type = $type;

        return $this;
    }

    /**
     * @return Collection<int, ExpenseCategory>
     */
    public function getExpenseCategories(): Collection
    {
        return $this->expenseCategories;
    }

    public function addExpenseCategory(ExpenseCategory $expenseCategory): static
    {
        if (!$this->expenseCategories->contains($expenseCategory)) {
            $this->expenseCategories->add($expenseCategory);
            $expenseCategory->setSchool($this);
        }

        return $this;
    }

    public function removeExpenseCategory(ExpenseCategory $expenseCategory): static
    {
        if ($this->expenseCategories->removeElement($expenseCategory)) {
            // set the owning side to null (unless already changed)
            if ($expenseCategory->getSchool() === $this) {
                $expenseCategory->setSchool(null);
            }
        }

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
            $expense->setSchool($this);
        }

        return $this;
    }

    public function removeExpense(Expense $expense): static
    {
        if ($this->expenses->removeElement($expense)) {
            // set the owning side to null (unless already changed)
            if ($expense->getSchool() === $this) {
                $expense->setSchool(null);
            }
        }

        return $this;
    }
}
