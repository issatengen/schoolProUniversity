<?php

namespace App\Entity;

use App\Repository\SequenceRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: SequenceRepository::class)]
class Sequence
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 10)]
    private ?string $sequenceCode = null;

    #[ORM\Column(length: 30)]
    private ?string $sequenceLabel = null;

    #[ORM\ManyToOne(inversedBy: 'sequences')]
    private ?Term $term = null;

    #[ORM\ManyToOne(inversedBy: 'sequences')]
    private ?SchoolYear $schoolYear = null;

    #[ORM\Column(length: 10, nullable: true)]
    private ?string $status = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getSequenceCode(): ?string
    {
        return $this->sequenceCode;
    }

    public function setSequenceCode(string $sequenceCode): static
    {
        $this->sequenceCode = $sequenceCode;

        return $this;
    }

    public function getSequenceLabel(): ?string
    {
        return $this->sequenceLabel;
    }

    public function setSequenceLabel(string $sequenceLabel): static
    {
        $this->sequenceLabel = $sequenceLabel;

        return $this;
    }

    public function getTerm(): ?Term
    {
        return $this->term;
    }

    public function setTerm(?Term $term): static
    {
        $this->term = $term;

        return $this;
    }

    public function getSchoolYear(): ?SchoolYear
    {
        return $this->schoolYear;
    }

    public function setSchoolYear(?SchoolYear $schoolYear): static
    {
        $this->schoolYear = $schoolYear;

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
}
