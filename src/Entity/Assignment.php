<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity]
#[ORM\Table(name: 'vehicle_assignment')]
class Assignment
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: 'date_immutable')]
    #[Assert\NotNull]
    private ?\DateTimeImmutable $startDate = null;

    #[ORM\Column(type: 'date_immutable')]
    #[Assert\NotNull]
    #[Assert\GreaterThanOrEqual(propertyPath: 'startDate')]
    private ?\DateTimeImmutable $endDate = null;

    #[ORM\ManyToOne(inversedBy: 'assignments', targetEntity: Visitor::class)]
    #[ORM\JoinColumn(nullable: false, onDelete: 'RESTRICT')]
    private ?Visitor $visitor = null;

    #[ORM\ManyToOne(inversedBy: 'assignments', targetEntity: Vehicle::class)]
    #[ORM\JoinColumn(nullable: false, onDelete: 'RESTRICT')]
    private ?Vehicle $vehicle = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getStartDate(): ?\DateTimeImmutable
    {
        return $this->startDate;
    }

    public function setStartDate(\DateTimeImmutable $startDate): self
    {
        $this->startDate = $startDate;

        return $this;
    }

    public function getEndDate(): ?\DateTimeImmutable
    {
        return $this->endDate;
    }

    public function setEndDate(\DateTimeImmutable $endDate): self
    {
        $this->endDate = $endDate;

        return $this;
    }

    public function getVisitor(): ?Visitor
    {
        return $this->visitor;
    }

    public function setVisitor(Visitor $visitor): self
    {
        if ($this->visitor === $visitor) {
            return $this;
        }

        $previousVisitor = $this->visitor;
        $this->visitor = $visitor;
        if ($previousVisitor !== null) {
            $previousVisitor->getAssignments()->removeElement($this);
        }
        if (!$visitor->getAssignments()->contains($this)) {
            $visitor->getAssignments()->add($this);
        }

        return $this;
    }

    public function getVehicle(): ?Vehicle
    {
        return $this->vehicle;
    }

    public function setVehicle(Vehicle $vehicle): self
    {
        if ($this->vehicle === $vehicle) {
            return $this;
        }

        $previousVehicle = $this->vehicle;
        $this->vehicle = $vehicle;
        if ($previousVehicle !== null) {
            $previousVehicle->getAssignments()->removeElement($this);
        }
        if (!$vehicle->getAssignments()->contains($this)) {
            $vehicle->getAssignments()->add($this);
        }

        return $this;
    }

    public function isCurrentOn(\DateTimeImmutable $date): bool
    {
        return $this->startDate !== null
            && $this->endDate !== null
            && $this->startDate <= $date
            && $this->endDate >= $date;
    }
}
