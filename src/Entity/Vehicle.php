<?php

namespace App\Entity;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity]
#[ORM\Table(name: 'vehicle')]
class Vehicle
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 80)]
    #[Assert\NotBlank]
    private string $make = '';

    #[ORM\Column(length: 80)]
    #[Assert\NotBlank]
    private string $model = '';

    #[ORM\Column(length: 20, unique: true)]
    #[Assert\NotBlank]
    private string $registration = '';

    #[ORM\Column]
    #[Assert\Range(min: 1900, max: 2100)]
    private int $year = 2000;

    #[ORM\Column]
    #[Assert\PositiveOrZero]
    private int $mileage = 0;

    #[ORM\Column(length: 20, enumType: VehicleStatus::class)]
    private VehicleStatus $status = VehicleStatus::DISPONIBLE;

    /** @var Collection<int, Assignment> */
    #[ORM\OneToMany(mappedBy: 'vehicle', targetEntity: Assignment::class)]
    private Collection $assignments;

    /** @var Collection<int, Maintenance> */
    #[ORM\OneToMany(mappedBy: 'vehicle', targetEntity: Maintenance::class)]
    private Collection $maintenances;

    public function __construct()
    {
        $this->assignments = new ArrayCollection();
        $this->maintenances = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getMake(): string
    {
        return $this->make;
    }

    public function setMake(string $make): self
    {
        $this->make = trim($make);

        return $this;
    }

    public function getModel(): string
    {
        return $this->model;
    }

    public function setModel(string $model): self
    {
        $this->model = trim($model);

        return $this;
    }

    public function getRegistration(): string
    {
        return $this->registration;
    }

    public function setRegistration(string $registration): self
    {
        $this->registration = strtoupper(trim($registration));

        return $this;
    }

    public function getYear(): int
    {
        return $this->year;
    }

    public function setYear(int $year): self
    {
        $this->year = $year;

        return $this;
    }

    public function getMileage(): int
    {
        return $this->mileage;
    }

    public function setMileage(int $mileage): self
    {
        $this->mileage = $mileage;

        return $this;
    }

    public function getStatus(): VehicleStatus
    {
        return $this->status;
    }

    public function setStatus(VehicleStatus $status): self
    {
        $this->status = $status;

        return $this;
    }

    /** @return Collection<int, Assignment> */
    public function getAssignments(): Collection
    {
        return $this->assignments;
    }

    public function addAssignment(Assignment $assignment): self
    {
        if (!$this->assignments->contains($assignment)) {
            $this->assignments->add($assignment);
            $assignment->setVehicle($this);
        }

        return $this;
    }

    /** @return Collection<int, Maintenance> */
    public function getMaintenances(): Collection
    {
        return $this->maintenances;
    }

    public function addMaintenance(Maintenance $maintenance): self
    {
        if (!$this->maintenances->contains($maintenance)) {
            $this->maintenances->add($maintenance);
            $maintenance->setVehicle($this);
        }

        return $this;
    }

}
