<?php

namespace App\Entity;

use App\Repository\LevelRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: LevelRepository::class)]
class Level
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 10)]
    private ?string $code = null;

    #[ORM\Column(length: 70, nullable: true)]
    private ?string $label = null;

    #[ORM\Column(length: 10, nullable: true)]
    private ?string $status = null;

    /**
     * @var Collection<int, SpecialityClasse>
     */
    #[ORM\OneToMany(targetEntity: SpecialityClasse::class, mappedBy: 'level')]
    private Collection $specialityClasses;

    /**
     * @var Collection<int, Speciality>
     */
    #[ORM\OneToMany(mappedBy: 'level', targetEntity: Speciality::class)]
    private Collection $specialities;

    public function __construct()
    {
        $this->specialityClasses = new ArrayCollection();
        $this->specialities = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCode(): ?string
    {
        return $this->code;
    }

    public function setCode(string $code): static
    {
        $this->code = $code;

        return $this;
    }

    public function getLabel(): ?string
    {
        return $this->label;
    }

    public function setLabel(?string $label): static
    {
        $this->label = $label;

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
            $specialityClass->setLevel($this);
        }

        return $this;
    }

    public function removeSpecialityClass(SpecialityClasse $specialityClass): static
    {
        if ($this->specialityClasses->removeElement($specialityClass)) {
            // set the owning side to null (unless already changed)
            if ($specialityClass->getLevel() === $this) {
                $specialityClass->setLevel(null);
            }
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
            $speciality->setLevel($this);
        }
        return $this;
    }

    public function removeSpeciality(Speciality $speciality): static
    {
        if ($this->specialities->removeElement($speciality)) {
            if ($speciality->getLevel() === $this) {
                $speciality->setLevel(null);
            }
        }
        return $this;
    }
}
