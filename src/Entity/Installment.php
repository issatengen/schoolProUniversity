<?php

namespace App\Entity;

use App\Repository\InstallmentRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: InstallmentRepository::class)]
class Installment
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 10)]
    private ?string $code = null;

    #[ORM\Column(length: 70, nullable: true)]
    private ?string $label = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTime $startDate = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTime $endDate = null;

    /**
     * @var Collection<int, SpecialityClasse>
     */
    #[ORM\ManyToMany(targetEntity: SpecialityClasse::class, inversedBy: 'installments')]
    private Collection $specialityClasse;

    #[ORM\Column]
    private ?int $amount = null;

    public function __construct()
    {
        $this->specialityClasse = new ArrayCollection();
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

    public function setEndDate(\DateTime $endDate): static
    {
        $this->endDate = $endDate;

        return $this;
    }

    /**
     * @return Collection<int, SpecialityClasse>
     */
    public function getSpecialityClasse(): Collection
    {
        return $this->specialityClasse;
    }

    public function addSpecialityClasse(SpecialityClasse $specialityClasse): static
    {
        if (!$this->specialityClasse->contains($specialityClasse)) {
            $this->specialityClasse->add($specialityClasse);
            $specialityClasse->addInstallment($this);
        }

        return $this;
    }

    public function removeSpecialityClasse(SpecialityClasse $specialityClasse): static
    {
        if ($this->specialityClasse->removeElement($specialityClasse)) {
            $specialityClasse->removeInstallment($this);
        }

        return $this;
    }

    public function getAmount(): ?int
    {
        return $this->amount;
    }

    public function setAmount(int $amount): static
    {
        $this->amount = $amount;

        return $this;
    }
}
