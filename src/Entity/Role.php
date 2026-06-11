<?php

namespace App\Entity;

use App\Repository\RoleRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: RoleRepository::class)]
class Role
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 10)]
    private ?string $roleCode = null;

    #[ORM\Column(length: 30, nullable: true)]
    private ?string $roleLabel = null;

    #[ORM\Column(length: 100, nullable: true)]
    private ?string $roleDescription = null;

    /**
     * @var Collection<int, User>
     */
    #[ORM\OneToMany(targetEntity: User::class, mappedBy: 'role')]
    private Collection $users;

    /**
     * @var Collection<int, User>
     */
    #[ORM\ManyToMany(targetEntity: User::class, mappedBy: 'roll')]
    private Collection $user;

    /**
     * @var Collection<int, Permission>
     */
    #[ORM\ManyToMany(targetEntity: Permission::class, mappedBy: 'role')]
    private Collection $permissions;

    /**
     * @var Collection<int, UserSchoolAssignment>
     */
    #[ORM\ManyToMany(targetEntity: UserSchoolAssignment::class, mappedBy: 'role')]
    private Collection $userSchoolAssignments;

    public function __construct()
    {
        $this->users = new ArrayCollection();
        $this->user = new ArrayCollection();
        $this->permissions = new ArrayCollection();
        $this->userSchoolAssignments = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getRoleCode(): ?string
    {
        return $this->roleCode;
    }

    public function setRoleCode(string $roleCode): static
    {
        $this->roleCode = $roleCode;

        return $this;
    }

    public function getRoleLabel(): ?string
    {
        return $this->roleLabel;
    }

    public function setRoleLabel(?string $roleLabel): static
    {
        $this->roleLabel = $roleLabel;

        return $this;
    }

    public function getRoleDescription(): ?string
    {
        return $this->roleDescription;
    }

    public function setRoleDescription(?string $roleDescription): static
    {
        $this->roleDescription = $roleDescription;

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
            $user->setRole($this);
        }

        return $this;
    }

    public function removeUser(User $user): static
    {
        if ($this->users->removeElement($user)) {
            // set the owning side to null (unless already changed)
            if ($user->getRole() === $this) {
                $user->setRole(null);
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
     * @return Collection<int, Permission>
     */
    public function getPermissions(): Collection
    {
        return $this->permissions;
    }

    public function addPermission(Permission $permission): static
    {
        if (!$this->permissions->contains($permission)) {
            $this->permissions->add($permission);
            $permission->addRole($this);
        }

        return $this;
    }

    public function removePermission(Permission $permission): static
    {
        if ($this->permissions->removeElement($permission)) {
            $permission->removeRole($this);
        }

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
            $userSchoolAssignment->addRole($this);
        }

        return $this;
    }

    public function removeUserSchoolAssignment(UserSchoolAssignment $userSchoolAssignment): static
    {
        if ($this->userSchoolAssignments->removeElement($userSchoolAssignment)) {
            $userSchoolAssignment->removeRole($this);
        }

        return $this;
    }
}
