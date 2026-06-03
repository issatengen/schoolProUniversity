<?php

namespace App\Entity;

use App\Repository\RegistrationRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: RegistrationRepository::class)]
class Registration
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 20)]
    private ?string $code = null;

    #[ORM\Column]
    private ?\DateTime $date = null;

    #[ORM\Column(length: 10, nullable: true)]
    private ?string $status = null;

    #[ORM\ManyToOne(inversedBy: 'registrations')]
    private ?Student $student = null;

    /**
     * @var Collection<int, Mark>
     */
    #[ORM\OneToMany(targetEntity: Mark::class, mappedBy: 'registration')]
    private Collection $marks;

    #[ORM\ManyToOne(inversedBy: 'registrations')]
    private ?SchoolYear $schoolYear = null;

    /**
     * @var Collection<int, StudentAttendance>
     */
    #[ORM\ManyToMany(targetEntity: StudentAttendance::class, mappedBy: 'registration')]
    private Collection $studentAttendances;

    /**
     * @var Collection<int, Payment>
     */
    #[ORM\ManyToMany(targetEntity: Payment::class, mappedBy: 'registration')]
    private Collection $payments;

    /**
     * @var Collection<int, Deduction>
     */
    #[ORM\ManyToMany(targetEntity: Deduction::class, mappedBy: 'registration')]
    private Collection $deductions;

    public function __construct()
    {
        $this->marks = new ArrayCollection();
        $this->studentAttendances = new ArrayCollection();
        $this->payments = new ArrayCollection();
        $this->deductions = new ArrayCollection();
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

    public function getDate(): ?\DateTime
    {
        return $this->date;
    }

    public function setDate(\DateTime $date): static
    {
        $this->date = $date;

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

    public function getStudent(): ?Student
    {
        return $this->student;
    }

    public function setStudent(?Student $student): static
    {
        $this->student = $student;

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
            $mark->setRegistration($this);
        }

        return $this;
    }

    public function removeMark(Mark $mark): static
    {
        if ($this->marks->removeElement($mark)) {
            // set the owning side to null (unless already changed)
            if ($mark->getRegistration() === $this) {
                $mark->setRegistration(null);
            }
        }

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
            $studentAttendance->addRegistration($this);
        }

        return $this;
    }

    public function removeStudentAttendance(StudentAttendance $studentAttendance): static
    {
        if ($this->studentAttendances->removeElement($studentAttendance)) {
            $studentAttendance->removeRegistration($this);
        }

        return $this;
    }

    /**
     * @return Collection<int, Payment>
     */
    public function getPayments(): Collection
    {
        return $this->payments;
    }

    public function addPayment(Payment $payment): static
    {
        if (!$this->payments->contains($payment)) {
            $this->payments->add($payment);
            $payment->addRegistration($this);
        }

        return $this;
    }

    public function removePayment(Payment $payment): static
    {
        if ($this->payments->removeElement($payment)) {
            $payment->removeRegistration($this);
        }

        return $this;
    }

    /**
     * @return Collection<int, Deduction>
     */
    public function getDeductions(): Collection
    {
        return $this->deductions;
    }

    public function addDeduction(Deduction $deduction): static
    {
        if (!$this->deductions->contains($deduction)) {
            $this->deductions->add($deduction);
            $deduction->addRegistration($this);
        }

        return $this;
    }

    public function removeDeduction(Deduction $deduction): static
    {
        if ($this->deductions->removeElement($deduction)) {
            $deduction->removeRegistration($this);
        }

        return $this;
    }
}
