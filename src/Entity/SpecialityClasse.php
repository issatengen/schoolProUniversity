<?php

namespace App\Entity;

use App\Repository\SpecialityClasseRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
#[ORM\Table(name: 'schoolFees')]  // Ajoutez cette ligne


#[ORM\Entity(repositoryClass: SpecialityClasseRepository::class)]
class SpecialityClasse
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(nullable: true)]
    private ?int $fees = null;

    #[ORM\ManyToOne(inversedBy: 'specialityClasses')]
    private ?Speciality $speciality = null;

    #[ORM\ManyToOne(inversedBy: 'specialityClasses')]
    private ?Classe $classe = null;

    /**
     * @var Collection<int, Installment>
     */
    #[ORM\ManyToMany(targetEntity: Installment::class, mappedBy: 'specialityClasse')]
    private Collection $installments;

    #[ORM\Column(length: 20, nullable: true)]
    private ?string $code = null;

    #[ORM\ManyToOne(inversedBy: 'specialityClasses')]
    private ?Level $level = null;

    public function __construct()
    {
        $this->installments = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getFees(): ?int
    {
        return $this->fees;
    }

    public function setFees(?int $fees): static
    {
        $this->fees = $fees;

        return $this;
    }

    public function getSpeciality(): ?Speciality
    {
        return $this->speciality;
    }

    public function setSpeciality(?Speciality $speciality): static
    {
        $this->speciality = $speciality;

        return $this;
    }

    public function getClasse(): ?Classe
    {
        return $this->classe;
    }

    public function setClasse(?Classe $classe): static
    {
        $this->classe = $classe;

        return $this;
    }

    /**
     * @return Collection<int, Installment>
     */
    public function getInstallments(): Collection
    {
        return $this->installments;
    }

    public function addInstallment(Installment $installment): static
    {
        if (!$this->installments->contains($installment)) {
            $this->installments->add($installment);
            $installment->addSpecialityClasse($this);
        }

        return $this;
    }

    public function removeInstallment(Installment $installment): static
    {
        if ($this->installments->removeElement($installment)) {
            $installment->removeSpecialityClasse($this);
        }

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

    public function getLevel(): ?Level
    {
        return $this->level;
    }

    public function setLevel(?Level $level): static
    {
        $this->level = $level;

        return $this;
    }
}
