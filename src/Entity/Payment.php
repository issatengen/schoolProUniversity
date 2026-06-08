<?php

namespace App\Entity;

use App\Repository\PaymentRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PaymentRepository::class)]
class Payment
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTime $date = null;

    #[ORM\Column]
    private ?int $amount = null;

    /**
     * @var Collection<int, Registration>
     */
    #[ORM\ManyToMany(targetEntity: Registration::class, inversedBy: 'payments')]
    private Collection $registration;

    #[ORM\ManyToOne(inversedBy: 'payments')]
    private ?PaymentReason $paymentReason = null;

    #[ORM\Column(length: 100, nullable: true)]
    private ?string $author = null;

    public function __construct()
    {
        $this->registration = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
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

    public function getAmount(): ?int
    {
        return $this->amount;
    }

    public function setAmount(int $amount): static
    {
        $this->amount = $amount;

        return $this;
    }

    /**
     * @return Collection<int, Registration>
     */
    public function getRegistration(): Collection
    {
        return $this->registration;
    }

    public function setRegistration(Collection $registration): static
    {
        $this->registration = $registration;

        return $this;
    }


    public function addRegistration(Registration $registration): static
    {
        if (!$this->registration->contains($registration)) {
            $this->registration->add($registration);
        }

        return $this;
    }

    public function removeRegistration(Registration $registration): static
    {
        $this->registration->removeElement($registration);

        return $this;
    }

    public function getPaymentReason(): ?PaymentReason
    {
        return $this->paymentReason;
    }

    public function setPaymentReason(?PaymentReason $paymentReason): static
    {
        $this->paymentReason = $paymentReason;

        return $this;
    }

    public function getAuthor(): ?string
    {
        return $this->author;
    }

    public function setAuthor(?string $author): static
    {
        $this->author = $author;

        return $this;
    }
}
